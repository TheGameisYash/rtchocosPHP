<?php
// includes/core/markdown.php - Article markdown parser & inline sanitizer

// Custom markdown parsing function
if (!function_exists('clean_span_styles')) {
function clean_span_styles($text) {
    $text = preg_replace_callback('/<span\b([^>]*)>/i', function($m) {
        $attrs = preg_replace('/font-size\s*:\s*[^;"]+;?/i', '', $m[1]);
        $attrs = preg_replace('/font-family\s*:\s*[^;"]+;?/i', '', $attrs);
        $attrs = preg_replace('/line-height\s*:\s*[^;"]+;?/i', '', $attrs);
        $attrs = preg_replace('/mso-[^;"]+;?/i', '', $attrs);
        $attrs = preg_replace('/style\s*=\s*["\']\s*["\']/i', '', $attrs);
        $attrs = trim($attrs);
        return !empty($attrs) ? "<span {$attrs}>" : "<span>";
    }, $text);
    return preg_replace('/<span>([\s\S]*?)<\/span>/i', '$1', $text);
}
}

if (!function_exists('parse_markdown')) {
function parse_markdown($markdown) {
    global $pathPrefix, $headings_list;
    if (!isset($headings_list)) {
        $headings_list = [];
    }
    $markdown = str_replace(array("\r\n", "\r"), "\n", $markdown);
    
    // PRE-PROCESS: Intelligently group lines into blocks
    $lines = explode("\n", $markdown);
    $mergedBlocks = array();
    $currentBlock = '';
    $inCodeBlock = false;
    
    foreach ($lines as $line) {
        // Track code fences
        if (strpos(trim($line), '```') === 0) {
            $inCodeBlock = !$inCodeBlock;
            $currentBlock .= ($currentBlock !== '' ? "\n" : '') . $line;
            if (!$inCodeBlock) {
                $mergedBlocks[] = $currentBlock;
                $currentBlock = '';
            }
            continue;
        }
        if ($inCodeBlock) {
            $currentBlock .= ($currentBlock !== '' ? "\n" : '') . $line;
            continue;
        }
        
        $trimmed = trim($line);
        
        if ($trimmed === '') {
            if (trim($currentBlock) !== '') {
                $mergedBlocks[] = $currentBlock;
            }
            $currentBlock = '';
            continue;
        }
        
        // Line type checkers
        $isHeading = preg_match('/^#{1,6}\s+/', $trimmed);
        $isDivider = preg_match('/^(?:---|\*\*\*|___)$/', $trimmed);
        $isBullet = preg_match('/^[\*\-](\s|$)/', $trimmed);
        $isOrdered = preg_match('/^\d+\.(\s|$)/', $trimmed);
        $isQuote = strpos($trimmed, '>') === 0;
        $isTable = strpos($trimmed, '|') === 0;
        $isImg = preg_match('/^!\[(.*?)\]\((.*?)\)/', $trimmed);
        $isYt = preg_match('/^(?:\{\{youtube:|\[youtube\]\()/', $trimmed);
        $isBlockHtml = preg_match('/^<(div|table|thead|tbody|tr|th|td|pre|blockquote|hr|iframe|figure|section|article|p|h[1-6]|ul|ol|li)\b/i', $trimmed);
        
        $isSpecial = $isHeading || $isDivider || $isBullet || $isOrdered || $isQuote || $isTable || $isImg || $isYt || $isBlockHtml;
        
        if ($currentBlock === '') {
            $currentBlock = $line;
            continue;
        }
        
        $currentTrimmed = trim($currentBlock);
        $curIsBullet = preg_match('/^[\*\-](\s|$)/', $currentTrimmed);
        $curIsOrdered = preg_match('/^\d+\.(\s|$)/', $currentTrimmed);
        $curIsQuote = strpos($currentTrimmed, '>') === 0;
        $curIsTable = strpos($currentTrimmed, '|') === 0;
        $curIsSpecial = preg_match('/^#{1,6}\s+/', $currentTrimmed) || 
                        preg_match('/^(?:---|\*\*\*|___)$/', $currentTrimmed) || 
                        $curIsBullet || $curIsOrdered || $curIsQuote || $curIsTable ||
                        preg_match('/^!\[(.*?)\]\((.*?)\)/', $currentTrimmed) ||
                        preg_match('/^(?:\{\{youtube:|\[youtube\]\()/', $currentTrimmed) ||
                        preg_match('/^<(div|table|thead|tbody|tr|th|td|pre|blockquote|hr|iframe|figure|section|article|p|h[1-6]|ul|ol|li)\b/i', $currentTrimmed);

        if ($isBullet && $curIsBullet) {
            $currentBlock .= "\n" . $line;
        } else if ($isOrdered && $curIsOrdered) {
            $currentBlock .= "\n" . $line;
        } else if ($isQuote && $curIsQuote) {
            $currentBlock .= "\n" . $line;
        } else if ($isTable && $curIsTable) {
            $currentBlock .= "\n" . $line;
        } else if (!$isSpecial && !$curIsSpecial) {
            // Both are regular text lines within the same paragraph — merge!
            $currentBlock .= "\n" . $line;
        } else {
            // Boundary between different block types
            if (trim($currentBlock) !== '') {
                $mergedBlocks[] = $currentBlock;
            }
            $currentBlock = $line;
        }
    }
    if (trim($currentBlock) !== '') {
        $mergedBlocks[] = $currentBlock;
    }
    
    $html = '';
    
    foreach ($mergedBlocks as $block) {
        $block = trim($block);
        if (empty($block)) continue;
        
        // Divider
        if ($block === '---' || $block === '***' || $block === '___') {
            $html .= "<hr class=\"block-divider\">\n";
            continue;
        }

        // Image block: ![caption](url){position}
        if (preg_match('/^!\[(.*?)\]\((.*?)\)(?:\{(left|right|center|end)\})?$/', $block, $matches)) {
            $caption = parse_inline($matches[1]);
            $url = $matches[2];
            $pos = !empty($matches[3]) ? $matches[3] : 'center';
            $resolvedSrc = (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0 || strpos($url, '/') === 0 || strpos($url, '../') === 0) 
                ? $url 
                : $pathPrefix . $url;
            $html .= "<figure class=\"blog-figure blog-figure-center\"><img src=\"" . htmlspecialchars($resolvedSrc) . "\" alt=\"" . htmlspecialchars(strip_tags($caption)) . "\" loading=\"lazy\">" . (!empty($caption) ? "<figcaption>{$caption}</figcaption>" : "") . "</figure>\n";
            continue;
        }

        // YouTube embed: [youtube](url)
        if (preg_match('/^\[youtube\]\((.*?)\)$/', $block, $matches)) {
            $url = $matches[1];
            $ytId = '';
            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $url, $ytMatches)) {
                $ytId = $ytMatches[1];
            }
            if ($ytId) {
                $html .= "<div class=\"blog-yt-embed\"><iframe src=\"https://www.youtube.com/embed/{$ytId}\" frameborder=\"0\" allowfullscreen allow=";
                $html .= '"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"';
                $html .= "></iframe></div>\n";
            }
            continue;
        }

        // YouTube embed: {{youtube:VIDEO_ID}}
        if (preg_match('/^\{\{youtube:([a-zA-Z0-9_\-]+)\}\}$/', $block, $matches)) {
            $ytId = $matches[1];
            $html .= "<div class=\"blog-yt-embed\"><iframe src=\"https://www.youtube.com/embed/{$ytId}\" frameborder=\"0\" allowfullscreen allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\"></iframe></div>\n";
            continue;
        }
        
        // Fenced Code Block
        if (strpos($block, '```') === 0) {
            $codeLines = explode("\n", $block);
            $firstLine = array_shift($codeLines);
            $lastLine = array_pop($codeLines);
            $lang = trim(str_replace('```', '', $firstLine));
            $code = implode("\n", $codeLines);
            $classAttr = !empty($lang) ? " class=\"language-" . htmlspecialchars($lang) . "\"" : "";
            $html .= "<pre><code{$classAttr}>" . htmlspecialchars($code) . "</code></pre>\n";
            continue;
        }

        // Tables support
        if (strpos($block, '|') === 0) {
            $lines = explode("\n", $block);
            if (count($lines) >= 2) {
                $tableHtml = "<div class=\"table-responsive-wrapper\"><table class=\"blog-custom-table blog-table-artisan\">\n";
                $hasHeader = false;
                foreach ($tableLines as $line) {
                    $trimmedLine = trim($line, "| ");
                    if (empty($trimmedLine) || preg_match('/^[:\-\s|]+$/', $trimmedLine)) {
                        continue;
                    }
                    $cols = explode('|', $trimmedLine);
                    $rowHtml = "  <tr>\n";
                    foreach ($cols as $col) {
                        $colVal = parse_inline(trim($col));
                        $cellTag = !$hasHeader ? 'th' : 'td';
                        $rowHtml .= "    <{$cellTag}>{$colVal}</{$cellTag}>\n";
                    }
                    $rowHtml .= "  </tr>\n";
                    if (!$hasHeader) {
                        $tableHtml .= "<thead>\n" . $rowHtml . "</thead>\n<tbody>\n";
                        $hasHeader = true;
                    } else {
                        $tableHtml .= $rowHtml;
                    }
                }
                if ($hasHeader) {
                    $tableHtml .= "</tbody>\n";
                }
                $tableHtml .= "</table></div>\n";
                $html .= $tableHtml;
                continue;
            }
        }
        
        // Headers
        if (preg_match('/^(#{1,6})\s+(.+)$/', $block, $matches)) {
            $level = strlen($matches[1]);
            if ($level === 1) $level = 2; // Demote H1 to H2 so article has only 1 H1 (post title)
            $content = parse_inline($matches[2]);
            $cleanText = strip_tags($content);
            $cleanText = html_entity_decode($cleanText, ENT_QUOTES, 'UTF-8');
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $cleanText), '-'));
            
            if ($level === 2 || $level === 3) {
                global $headings_list;
                $headings_list[] = [
                    'level' => $level,
                    'text' => $cleanText,
                    'slug' => $slug
                ];
                $html .= "<h{$level} id=\"{$slug}\">{$content}</h{$level}>\n";
            } else {
                $html .= "<h{$level}>{$content}</h{$level}>\n";
            }
            continue;
        }
        
        // Blockquotes & Callouts
        if (strpos($block, '>') === 0) {
            $quoteLines = explode("\n", $block);
            $quoteContent = '';
            foreach ($quoteLines as $line) {
                $lineTrimmed = trim($line);
                if (strpos($lineTrimmed, '> ') === 0) {
                    $quoteContent .= substr($lineTrimmed, 2) . "\n";
                } else if ($lineTrimmed === '>') {
                    $quoteContent .= "\n";
                } else {
                    $quoteContent .= $lineTrimmed . "\n";
                }
            }
            
            $content = trim($quoteContent);
            if (strpos($content, '[!NOTE]') === 0 || strpos($content, '[!TIP]') === 0 || strpos($content, '[!WARNING]') === 0) {
                $clean = preg_replace('/\[!(NOTE|TIP|WARNING)\]/i', '', $content);
                $html .= "<div class='article-callout'>" . parse_inline(trim($clean)) . "</div>\n";
            } else {
                $html .= "<blockquote><p>" . parse_inline($content) . "</p></blockquote>\n";
            }
            continue;
        }
        
        // Bullet Lists
        if (preg_match('/^[\*\-](\s|$)/m', $block)) {
            $listLines = explode("\n", $block);
            $listHtml = "<ul>\n";
            foreach ($listLines as $line) {
                if (preg_match('/^[\*\-](\s*(.*))$/', trim($line), $matches)) {
                    $content = parse_inline(isset($matches[2]) ? $matches[2] : '');
                    $listHtml .= "  <li>{$content}</li>\n";
                }
            }
            $listHtml .= "</ul>\n";
            $html .= $listHtml;
            continue;
        }

        // Ordered Lists
        if (preg_match('/^\d+\.(\s|$)/m', $block)) {
            $listLines = explode("\n", $block);
            $listHtml = "<ol>\n";
            foreach ($listLines as $line) {
                if (preg_match('/^\d+\.(\s*(.*))$/', trim($line), $matches)) {
                    $content = parse_inline(isset($matches[2]) ? $matches[2] : '');
                    $listHtml .= "  <li>{$content}</li>\n";
                }
            }
            $listHtml .= "</ol>\n";
            $html .= $listHtml;
            continue;
        }

        // Paragraph blocks containing markdown heading like <p># Title</p> or <p>## Heading</p> or <p>### Heading</p>
        if (preg_match('/^<p>\s*(#{1,6})\s+(.*?)\s*<\/p>$/is', $block, $pHeadingMatch)) {
            $level = strlen($pHeadingMatch[1]);
            if ($level === 1) $level = 2; // Demote H1 to H2
            $level = min(4, max(2, $level));
            $content = parse_inline($pHeadingMatch[2]);
            $cleanText = strip_tags($content);
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $cleanText), '-'));

            if ($level === 2 || $level === 3) {
                global $headings_list;
                $headings_list[] = [
                    'level' => $level,
                    'text' => $cleanText,
                    'slug' => $slug
                ];
                $html .= "<h{$level} id=\"{$slug}\">{$content}</h{$level}>\n";
            } else {
                $html .= "<h{$level}>{$content}</h{$level}>\n";
            }
            continue;
        }

        // Paragraph blocks containing markdown bullet list like <p>* item<br>* item</p>
        if (preg_match('/^<p>\s*([*•\-]\s+.*?)\s*<\/p>$/is', $block, $pListMatch)) {
            $rawList = preg_replace('/<br\s*\/?>/i', "\n", $pListMatch[1]);
            $lines = explode("\n", $rawList);
            if (count($lines) > 0 && preg_match('/^[*•\-]\s+/', trim($lines[0]))) {
                $listHtml = "<ul>\n";
                foreach ($lines as $line) {
                    $trimmedLine = trim($line);
                    if (preg_match('/^[*•\-]\s+(.+)$/', $trimmedLine, $lMatches)) {
                        $listHtml .= "  <li>" . parse_inline($lMatches[1]) . "</li>\n";
                    } elseif (!empty($trimmedLine)) {
                        $listHtml .= "  <li>" . parse_inline($trimmedLine) . "</li>\n";
                    }
                }
                $listHtml .= "</ul>\n";
                $html .= $listHtml;
                continue;
            }
        }
        
        // HTML blocks (like div, img, hr, p, section, a, span, h\d, table, tr, td, th, iframe, blockquote, ul, ol, pre, figure)
        if (preg_match('/^<h([1-4])(?:\s+id="([^"]+)")?[^>]*>(.*?)<\/h\1>/i', $block, $hMatches)) {
            $hLevel = (int)$hMatches[1];
            if ($hLevel === 1) $hLevel = 2; // Demote H1 to H2 so article has only 1 H1 (post title)
            $hClean = strip_tags($hMatches[3]);
            $hSlug = !empty($hMatches[2]) ? $hMatches[2] : strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $hClean), '-'));
            global $headings_list;
            $headings_list[] = [
                'level' => $hLevel,
                'text' => $hClean,
                'slug' => $hSlug
            ];
            $html .= "<h{$hLevel} id=\"{$hSlug}\">{$hMatches[3]}</h{$hLevel}>\n";
            continue;
        }

        if (preg_match('/^<(div|img|hr|p|section|a|span|h\d|table|thead|tbody|tr|td|th|iframe|blockquote|ul|ol|pre|figure)/i', $block)) {
            $html .= $block . "\n";
            continue;
        }
        
        // Standalone bold line check acting as section heading
        $cleanBlock = trim($block);
        if (preg_match('/^(?:\*\*|<strong>|<b>)([\s\S]+?)(?:\*\*|<\/strong>|<\/b>)$/u', $cleanBlock, $bMatches)) {
            $inner = trim($bMatches[1]);
            if (mb_strlen($inner) <= 120 && !preg_match('/\.\s+[A-Z]/', $inner) && substr($inner, -1) !== '.') {
                $content = parse_inline($inner);
                $cleanText = strip_tags($content);
                $cleanText = html_entity_decode($cleanText, ENT_QUOTES, 'UTF-8');
                $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $cleanText), '-'));
                
                global $headings_list;
                $headings_list[] = [
                    'level' => 2,
                    'text' => $cleanText,
                    'slug' => $slug
                ];
                $html .= "<h2 id=\"{$slug}\">{$content}</h2>\n";
                continue;
            }
        }
        
        // Default to paragraph
        $content = parse_inline($block);
        $content = preg_replace('/(?<!\s\s)\n(?!\n)/', ' ', $content);
        $content = preg_replace('/\s\s\n/', '<br>', $content);
        $html .= "<p>{$content}</p>\n";
    }
    
    return $html;
}
}

if (!function_exists('parse_inline')) {
function parse_inline($text) {
    global $pathPrefix;
    
    $text = preg_replace('/<script\b[^>]*>.*?<\/script>/si', '', $text);
    $text = preg_replace('/<iframe\b[^>]*>.*?<\/iframe>/si', '', $text);
    
    if (function_exists('clean_span_styles')) {
        $text = clean_span_styles($text);
    }
    
    $text = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $text);
    $text = preg_replace('/(?<!\*)\*([^\*\s][^\*]*?[^\*\s]|[^\*\s])\*(?!\*)/s', '<em>$1</em>', $text);
    $text = preg_replace('/(?<=\s|^)_([^_\s][^_]*?[^_\s]|[^_\s])_(?=\s|$|[.,;:!?])/s', '<em>$1</em>', $text);
    $text = preg_replace('/`([^`]+)`/', '<code>$1</code>', $text);
    $text = preg_replace_callback('/!\[(.*?)\]\((.*?)\)(?:\{(left|right|center|end)\})?/', function($matches) use ($pathPrefix) {
        $caption = $matches[1];
        $url = $matches[2];
        $pos = !empty($matches[3]) ? $matches[3] : 'center';
        $resolvedSrc = (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0 || strpos($url, '/') === 0 || strpos($url, '../') === 0)
            ? $url 
            : $pathPrefix . $url;
        return "<span class=\"blog-img-container blog-img-{$pos}\"><img src=\"" . htmlspecialchars($resolvedSrc) . "\" alt=\"" . htmlspecialchars($caption) . "\" class=\"blog-img-{$pos}\" loading=\"lazy\" decoding=\"async\"></span>";
    }, $text);
    $text = preg_replace('/\[(.*?)\]\((.*?)\)/', '<a href="$2">$1</a>', $text);
    return $text;
}
}
