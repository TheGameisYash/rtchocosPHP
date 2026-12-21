<?php
// includes/ingredient_spotlight.php - Curated Content Library & AI Ingredient Spotlight Service
require_once dirname(__DIR__) . '/core/env_loader.php';
require_once dirname(__DIR__) . '/core/db.php';
require_once dirname(__DIR__) . '/core/ai-client.php';
require_once dirname(__DIR__) . '/data/ingredient-library.php';

/**
 * Fetch the currently active ingredient spotlight.
 * By default ($allowRemoteAi = false), page loads never block on external AI calls
 * and fall back immediately to the curated library when the 6-hour cache is stale.
 *
 * @param bool $forceRefresh  Force an immediate refresh/generation
 * @param bool $allowRemoteAi Allow outbound AI HTTP requests (only for explicit triggers)
 * @return array Spotlight data array
 */
function get_current_ingredient_spotlight($forceRefresh = false, $allowRemoteAi = false) {
    $cacheHours = 6;
    $cacheSeconds = $cacheHours * 3600;
    $cacheFile = dirname(__DIR__, 2) . '/data/cache/ingredient_spotlight.json';
    $library = get_ingredient_spotlight_library();

    // 1. Fast file cache check
    if (!$forceRefresh && file_exists($cacheFile) && (time() - filemtime($cacheFile) < $cacheSeconds)) {
        $cachedRaw = @file_get_contents($cacheFile);
        if ($cachedRaw !== false) {
            $cached = json_decode($cachedRaw, true);
            if (is_array($cached) && !empty($cached['ingredient_name']) && !empty($cached['triplet'])) {
                return $cached;
            }
        }
    }

    $pdo = null;
    try {
        $pdo = get_db();
    } catch (Exception $e) {
        // Continue with library fallback
    }

    // 2. If force refresh requested, try AI generation (only if remote AI is enabled)
    if ($forceRefresh && $allowRemoteAi && $pdo) {
        $generated = generate_spotlight_from_ai();
        if ($generated && !empty($generated['ingredient_name']) && !empty($generated['short_desc'])) {
            try {
                $ins = $pdo->prepare("INSERT INTO ai_ingredient_spotlights 
                    (ingredient_name, tag, short_desc, detailed_notes, flavor_notes, origin_region, modal_key, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
                $ins->execute([
                    $generated['ingredient_name'],
                    $generated['tag'] ?? '🌱 INGREDIENT SPOTLIGHT',
                    $generated['short_desc'],
                    $generated['detailed_notes'] ?? '',
                    $generated['flavor_notes'] ?? '',
                    $generated['origin_region'] ?? ($generated['level'] ?? 'Level 1 — Chocolate Fundamentals'),
                    $generated['modal_key'] ?? 'ingredient-spotlight'
                ]);

                // Retain only latest 25 spotlights
                $pdo->exec("DELETE FROM ai_ingredient_spotlights WHERE id NOT IN (
                    SELECT id FROM (
                        SELECT id FROM ai_ingredient_spotlights ORDER BY id DESC LIMIT 25
                    ) as temp
                )");

                $output = format_spotlight_output($generated, $cacheSeconds, false);
                save_spotlight_cache($cacheFile, $output);
                return $output;
            } catch (Exception $e) {
                $output = format_spotlight_output($generated, $cacheSeconds, false);
                save_spotlight_cache($cacheFile, $output);
                return $output;
            }
        }
    }

    // 3. Check latest spotlight from database (ONLY if within 6 hours!)
    if ($pdo && !$forceRefresh) {
        try {
            $stmt = $pdo->query("SELECT * FROM ai_ingredient_spotlights ORDER BY id DESC LIMIT 1");
            $latest = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($latest && !empty($latest['ingredient_name'])) {
                $age = !empty($latest['created_at']) ? (time() - strtotime($latest['created_at'])) : 0;
                // CRITICAL FIX: Only return the DB record if it was generated less than 6 hours ago!
                if ($age < $cacheSeconds) {
                    $curatedMatch = find_in_curated_library($latest['ingredient_name']);
                    $merged = array_merge($curatedMatch ?: [], $latest);
                    $output = format_spotlight_output($merged, $cacheSeconds - $age, true);
                    save_spotlight_cache($cacheFile, $output);
                    return $output;
                }
            }
        } catch (Exception $e) {
            // DB query fallback
        }
    }

    // 4. Record is expired (> 6h old) or cache was missed:
    // Only call external AI when explicitly permitted; otherwise serve curated fallback immediately.
    $generated = null;
    if ($allowRemoteAi) {
        try {
            $generated = generate_spotlight_from_ai();
        } catch (Throwable $e) {
            $generated = null;
        }
    }

    if (!$generated || empty($generated['ingredient_name']) || empty($generated['short_desc'])) {
        $generated = get_curated_spotlight_fallback();
    }

    if ($pdo && !empty($generated['ingredient_name'])) {
        try {
            $ins = $pdo->prepare("INSERT INTO ai_ingredient_spotlights 
                (ingredient_name, tag, short_desc, detailed_notes, flavor_notes, origin_region, modal_key, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $ins->execute([
                $generated['ingredient_name'],
                $generated['tag'] ?? '🌱 INGREDIENT SPOTLIGHT',
                $generated['short_desc'],
                $generated['detailed_notes'] ?? '',
                $generated['flavor_notes'] ?? '',
                $generated['origin_region'] ?? ($generated['level'] ?? 'Level 1 — Chocolate Fundamentals'),
                $generated['modal_key'] ?? 'ingredient-spotlight'
            ]);

            $pdo->exec("DELETE FROM ai_ingredient_spotlights WHERE id NOT IN (
                SELECT id FROM (
                    SELECT id FROM ai_ingredient_spotlights ORDER BY id DESC LIMIT 25
                ) as temp
            )");
        } catch (Exception $e) {
            // DB error non-fatal
        }
    }

    $output = format_spotlight_output($generated, $cacheSeconds, false);
    save_spotlight_cache($cacheFile, $output);
    return $output;
}

/**
 * Rotate to the next ingredient in the curated library on-demand
 */
function rotate_to_next_ingredient_spotlight(): array {
    $library = get_ingredient_spotlight_library();
    $cacheFile = dirname(__DIR__, 2) . '/data/cache/ingredient_spotlight.json';
    $cacheSeconds = 6 * 3600;

    $currentName = '';
    if (file_exists($cacheFile)) {
        $cachedRaw = @file_get_contents($cacheFile);
        if ($cachedRaw !== false) {
            $cached = json_decode($cachedRaw, true);
            $currentName = $cached['ingredient_name'] ?? '';
        }
    }

    $currentIndex = 0;
    foreach ($library as $idx => $item) {
        if (strcasecmp($item['ingredient_name'], $currentName) === 0) {
            $currentIndex = $idx;
            break;
        }
    }

    $nextIndex = ($currentIndex + 1) % count($library);
    $nextItem = $library[$nextIndex];

    $pdo = null;
    try {
        $pdo = get_db();
    } catch (Exception $e) {}

    if ($pdo) {
        try {
            $ins = $pdo->prepare("INSERT INTO ai_ingredient_spotlights 
                (ingredient_name, tag, short_desc, detailed_notes, flavor_notes, origin_region, modal_key, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $ins->execute([
                $nextItem['ingredient_name'],
                $nextItem['tag'] ?? '🌱 INGREDIENT SPOTLIGHT',
                $nextItem['short_desc'],
                $nextItem['detailed_notes'] ?? '',
                $nextItem['flavor_notes'] ?? '',
                $nextItem['origin_region'] ?? ($nextItem['level'] ?? 'Level 1 — Chocolate Fundamentals'),
                $nextItem['modal_key'] ?? 'ingredient-spotlight'
            ]);

            $pdo->exec("DELETE FROM ai_ingredient_spotlights WHERE id NOT IN (
                SELECT id FROM (
                    SELECT id FROM ai_ingredient_spotlights ORDER BY id DESC LIMIT 25
                ) as temp
            )");
        } catch (Exception $e) {}
    }

    $output = format_spotlight_output($nextItem, $cacheSeconds, false);
    save_spotlight_cache($cacheFile, $output);
    return $output;
}

/**
 * Save output to cache file atomically with exclusive lock
 */
function save_spotlight_cache(string $cacheFile, array $output): void {
    $cacheDir = dirname($cacheFile);
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0755, true);
    }
    $encoded = json_encode($output, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($encoded === false) {
        return;
    }
    $tmpFile = $cacheFile . '.tmp.' . getmypid() . '.' . mt_rand(1000, 9999);
    if (@file_put_contents($tmpFile, $encoded, LOCK_EX) !== false) {
        if (!@rename($tmpFile, $cacheFile)) {
            @unlink($tmpFile);
            @file_put_contents($cacheFile, $encoded, LOCK_EX);
        }
    }
}

/**
 * Lookup an ingredient name in the curated library
 */
function find_in_curated_library(string $name): ?array {
    $library = get_ingredient_spotlight_library();
    $lower = strtolower(trim($name));
    foreach ($library as $item) {
        if (strtolower($item['ingredient_name']) === $lower || strtolower($item['id']) === $lower) {
            return $item;
        }
    }
    return null;
}

/**
 * Normalizes spotlight entry for consistent frontend consumption
 */
function format_spotlight_output(array $item, int $expiresIn = 21600, bool $isCached = true): array {
    $library = get_ingredient_spotlight_library();
    
    // Attempt to match with verified library for complete canonical data
    $matched = find_in_curated_library($item['ingredient_name'] ?? '');
    if ($matched) {
        // Prefer curated definitions for scientific accuracy and beginner-friendly tone
        $item = array_merge($matched, array_filter($item, fn($v) => !empty($v)));
    }

    $tag = trim($item['tag'] ?? 'INGREDIENT SPOTLIGHT');
    $cleanTag = preg_replace('/^[🌱\s\-_]+/u', '', $tag);
    if (empty($cleanTag)) {
        $cleanTag = 'INGREDIENT SPOTLIGHT';
    }

    // Determine Level
    $level = $item['level'] ?? ($item['origin_region'] ?? 'Level 1 — Chocolate Fundamentals');
    if (strpos($level, 'Level') === false) {
        $level = 'Level 1 — Chocolate Fundamentals';
    }

    // Determine triplet [what it is] • [what it does] • [where it matters]
    $whatItIs = $item['what_it_is'] ?? '';
    $whatItDoes = $item['what_it_does'] ?? '';
    $whereItMatters = $item['where_it_matters'] ?? '';

    // If triplet not explicitly set, derive from flavor_notes
    if (empty($whatItIs) || empty($whatItDoes) || empty($whereItMatters)) {
        $rawNotes = $item['flavor_notes'] ?? '';
        $parts = [];
        if (is_string($rawNotes)) {
            if (strpos($rawNotes, '•') !== false) {
                $parts = array_map('trim', explode('•', $rawNotes));
            } else {
                $parts = array_map('trim', explode(',', $rawNotes));
            }
        } elseif (is_array($rawNotes)) {
            $parts = $rawNotes;
        }

        $parts = array_values(array_filter($parts));
        $whatItIs = $parts[0] ?? 'cacao ingredient';
        $whatItDoes = $parts[1] ?? 'flavour';
        $whereItMatters = $parts[2] ?? 'formulation';
    }

    $triplet = trim("{$whatItIs} • {$whatItDoes} • {$whereItMatters}");
    $flavorList = [$whatItIs, $whatItDoes, $whereItMatters];

    // Construct highlights for modal
    $highlights = [
        'What It Is: ' . ucfirst($whatItIs),
        'What It Does: ' . ucfirst($whatItDoes),
        'Where It Matters: ' . ucfirst($whereItMatters)
    ];

    if (!empty($item['detailed_notes'])) {
        $highlights[] = 'Established Science: ' . $item['detailed_notes'];
    }

    $item['tag'] = '🌱 ' . $cleanTag;
    $item['clean_tag'] = $cleanTag;
    $item['level'] = $level;
    $item['what_it_is'] = $whatItIs;
    $item['what_it_does'] = $whatItDoes;
    $item['where_it_matters'] = $whereItMatters;
    $item['triplet'] = $triplet;
    $item['flavor_notes_list'] = $flavorList;
    $item['modal_highlights'] = $highlights;
    $item['is_cached'] = $isCached;
    $item['expires_in'] = $expiresIn;

    return $item;
}

/**
 * Generate a new ingredient spotlight using OpenRouter AI or Gemini fallback,
 * strictly abiding by the 9 Recommended AI Content Rules from RT CHOCOS.
 */
function generate_spotlight_from_ai() {
    $orApiKey = getenv('OPENROUTER_API_KEY') ?: ($_ENV['OPENROUTER_API_KEY'] ?? '');
    $geminiApiKey = getenv('GEMINI_API_KEY') ?: ($_ENV['GEMINI_API_KEY'] ?? '');

    $systemInstruction = "You are CocoaGenius AI, the artisan chocolate educator and food scientist for RT Chocos.\n"
        . "Generate an entry for our rotating Ingredient Spotlight section. Each card teaches one useful chocolate fact in a few seconds.\n\n"
        . "STRICT RECOMMENDED AI CONTENT RULES:\n"
        . "1. Write for a curious beginner, not a chocolate expert.\n"
        . "2. Explain one ingredient accurately in simple language.\n"
        . "3. Start with what the ingredient is, then explain one important role it plays in chocolate.\n"
        . "4. Avoid exaggerated sensory claims, unsupported health claims, poetic descriptions, obscure terminology and invented facts.\n"
        . "5. Do not use technical terminology unless it is immediately explained.\n"
        . "6. Keep the card copy to approximately 25–35 words.\n"
        . "7. Every statement should be technically defensible from established chocolate science.\n"
        . "8. If an ingredient has multiple functions, mention only the most important beginner-friendly function.\n"
        . "9. Select ONLY from this controlled, verified ingredient database:\n"
        . "   - Level 1 — Chocolate Fundamentals: Cocoa bean, Cocoa nibs, Cocoa mass, Cocoa butter, Cocoa solids, Cocoa powder, Sugar, Milk powder, Lecithin, Vanilla\n"
        . "   - Level 2 — Processing & Supporting Ingredients: Cocoa shell, Cocoa pulp, Milk fat, Jaggery, Invert sugar, Glucose syrup, Coconut oil, Hazelnut, Almond, Salt\n"
        . "   - Level 3 — More Technical Ingredients: Anhydrous milk fat, Whey powder, Skimmed milk powder, PGPR, Maltodextrin, Sorbitol, Freeze-dried fruit, Cocoa butter equivalents, Cocoa butter substitutes\n\n"
        . "SUGGESTED CARD STRUCTURE:\n"
        . "tag: \"INGREDIENT SPOTLIGHT\"\n"
        . "ingredient_name: [Exact Name from database]\n"
        . "level: [e.g. \"Level 1 — Chocolate Fundamentals\"]\n"
        . "short_desc: [25–35 word scientifically accurate explanation]\n"
        . "what_it_is: [1-3 words: what it is]\n"
        . "what_it_does: [1-3 words: what it does]\n"
        . "where_it_matters: [1-3 words: where it matters]\n"
        . "detailed_notes: [1-2 sentences of beginner-friendly established chocolate science]\n\n"
        . "You MUST output ONLY a valid, raw JSON object (without markdown code blocks or backticks) with this exact schema:\n"
        . "{\n"
        . "  \"ingredient_name\": \"Cocoa Butter\",\n"
        . "  \"tag\": \"🌱 INGREDIENT SPOTLIGHT\",\n"
        . "  \"level\": \"Level 1 — Chocolate Fundamentals\",\n"
        . "  \"short_desc\": \"The natural fat extracted from cocoa beans. It gives chocolate its smooth texture, clean melt and characteristic snap.\",\n"
        . "  \"what_it_is\": \"natural fat\",\n"
        . "  \"what_it_does\": \"texture\",\n"
        . "  \"where_it_matters\": \"tempering\",\n"
        . "  \"detailed_notes\": \"Cocoa butter melts sharply at human body temperature and crystallizes into stable Beta-V crystals during tempering.\"\n"
        . "}";

    // Strict wall-clock budget (max 8s total across all providers) so PHP never times out
    $deadline = microtime(true) + 8.0;

    // 1. Try OpenRouter Free Models
    if (!empty($orApiKey)) {
        $orUrl = 'https://openrouter.ai/api/v1/chat/completions';
        $orHeaders = [
            "Content-Type: application/json",
            "Authorization: Bearer " . $orApiKey,
            "HTTP-Referer: https://www.rtchocos.com",
            "X-Title: RT Chocos Ingredient Spotlight"
        ];

        $models = [
            'openrouter/free',
            'google/gemma-2-9b-it:free',
            'meta-llama/llama-3.3-70b-instruct:free'
        ];

        foreach ($models as $model) {
            $rem = (int)floor($deadline - microtime(true));
            if ($rem < 2) {
                break;
            }
            $payload = [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemInstruction],
                    ['role' => 'user', 'content' => 'Pick one ingredient from the controlled database and generate a fresh ingredient spotlight card in valid JSON format adhering strictly to the 25-35 word and beginner-friendly rules.']
                ],
                'temperature' => 0.7
            ];

            $res = makePostRequest($orUrl, $orHeaders, $payload, min(4, $rem));
            if ($res['code'] === 200 && !empty($res['body'])) {
                $data = json_decode($res['body'], true);
                $rawContent = $data['choices'][0]['message']['content'] ?? '';
                $parsed = parseJsonFromAiResponse($rawContent);
                if ($parsed && !empty($parsed['ingredient_name']) && !empty($parsed['short_desc'])) {
                    return sanitizeSpotlightData($parsed);
                }
            }
        }
    }

    // 2. Failover to direct Gemini API
    $remGemini = (int)floor($deadline - microtime(true));
    if (!empty($geminiApiKey) && $remGemini >= 2) {
        $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . rawurlencode($geminiApiKey);
        $payload = [
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => 'Pick one ingredient from the controlled database and generate a fresh ingredient spotlight card in valid JSON format adhering strictly to the 25-35 word and beginner-friendly rules.']]]
            ],
            'systemInstruction' => ['parts' => [['text' => $systemInstruction]]],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.75
            ]
        ];

        $res = makePostRequest($apiUrl, ["Content-Type: application/json"], $payload, min(4, $remGemini));
        if ($res['code'] === 200 && !empty($res['body'])) {
            $data = json_decode($res['body'], true);
            $rawContent = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
            $parsed = parseJsonFromAiResponse($rawContent);
            if ($parsed && !empty($parsed['ingredient_name']) && !empty($parsed['short_desc'])) {
                return sanitizeSpotlightData($parsed);
            }
        }
    }

    // 3. Fallback: Return next item from Curated Content Library
    return get_curated_spotlight_fallback();
}

/**
 * Sanitize and validate AI spotlight response against verified rules
 */
function sanitizeSpotlightData(array $data): array {
    $name = trim($data['ingredient_name'] ?? 'Cocoa Butter');
    
    // Check if the AI returned a known ingredient from our curated library
    $matched = find_in_curated_library($name);
    if ($matched) {
        // If matched, use authoritative technical foundation
        return [
            'ingredient_name' => $matched['ingredient_name'],
            'tag'             => '🌱 INGREDIENT SPOTLIGHT',
            'level'           => $matched['level'],
            'short_desc'      => !empty($data['short_desc']) && strlen($data['short_desc']) > 20 ? trim($data['short_desc']) : $matched['short_desc'],
            'what_it_is'      => trim($data['what_it_is'] ?? $matched['what_it_is']),
            'what_it_does'    => trim($data['what_it_does'] ?? $matched['what_it_does']),
            'where_it_matters' => trim($data['where_it_matters'] ?? $matched['where_it_matters']),
            'flavor_notes'    => trim($data['what_it_is'] ?? $matched['what_it_is']) . ', ' . trim($data['what_it_does'] ?? $matched['what_it_does']) . ', ' . trim($data['where_it_matters'] ?? $matched['where_it_matters']),
            'detailed_notes'  => !empty($data['detailed_notes']) ? trim($data['detailed_notes']) : $matched['detailed_notes'],
            'origin_region'   => $matched['level'],
            'modal_key'       => 'ingredient-spotlight'
        ];
    }

    $whatItIs = trim($data['what_it_is'] ?? 'cacao ingredient');
    $whatItDoes = trim($data['what_it_does'] ?? 'texture');
    $whereItMatters = trim($data['where_it_matters'] ?? 'formulation');

    return [
        'ingredient_name' => htmlspecialchars_decode($name),
        'tag'             => '🌱 INGREDIENT SPOTLIGHT',
        'level'           => htmlspecialchars_decode(trim($data['level'] ?? 'Level 1 — Chocolate Fundamentals')),
        'short_desc'      => htmlspecialchars_decode(trim($data['short_desc'] ?? 'The foundation ingredient giving craft chocolate its distinctive character.')),
        'what_it_is'      => htmlspecialchars_decode($whatItIs),
        'what_it_does'    => htmlspecialchars_decode($whatItDoes),
        'where_it_matters' => htmlspecialchars_decode($whereItMatters),
        'flavor_notes'    => "{$whatItIs}, {$whatItDoes}, {$whereItMatters}",
        'detailed_notes'  => htmlspecialchars_decode(trim($data['detailed_notes'] ?? '')),
        'origin_region'   => htmlspecialchars_decode(trim($data['level'] ?? 'Level 1 — Chocolate Fundamentals')),
        'modal_key'       => 'ingredient-spotlight'
    ];
}

/**
 * Extract clean JSON array from raw AI output string
 */
function parseJsonFromAiResponse($content) {
    if (empty($content)) return null;
    $trimmed = trim($content);

    // Remove markdown code blocks ```json ... ```
    if (preg_match('/```(?:json)?\s*(\{.*?\})\s*```/s', $trimmed, $matches)) {
        $trimmed = $matches[1];
    } elseif (preg_match('/(\{.*\})/s', $trimmed, $matches)) {
        $trimmed = $matches[1];
    }

    $decoded = json_decode($trimmed, true);
    return is_array($decoded) ? $decoded : null;
}

/**
 * Curated fallback when API or DB is unavailable, rotating through the 18 library items
 */
function get_curated_spotlight_fallback(?int $index = null): array {
    $library = get_ingredient_spotlight_library();
    if ($index === null) {
        // Rotate every 6 hours across the library
        $index = (int)(floor(time() / (6 * 3600)) % count($library));
    }
    $index = $index % count($library);
    if ($index < 0) $index += count($library);
    return $library[$index];
}
