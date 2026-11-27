<?php
// includes/core/lab-markdown.php - Shared Markdown & Rich HTML parser for Innovation Lab articles

if (!function_exists('parse_lab_inline')) {
    function parse_lab_inline($text) {
        global $pathPrefix;
        if (!$text) return '';
        $text = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
        $text = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $text);
        $text = preg_replace('/_(.*?)_/', '<em>$1</em>', $text);
        $text = preg_replace('/`([^`]+)`/', '<code>$1</code>', $text);
        $text = preg_replace_callback('/!\[(.*?)\]\((.*?)\)(?:\{(left|right|center|wide)\})?/', function ($matches) use ($pathPrefix) {
            $caption = $matches[1];
            $url = $matches[2];
            $pos = !empty($matches[3]) ? $matches[3] : 'center';
            $resolvedSrc = (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0 || strpos($url, '/') === 0 || strpos($url, '../') === 0)
                ? $url
                : $pathPrefix . $url;
            return "<figure class=\"blog-figure blog-figure-{$pos}\"><img src=\"" . htmlspecialchars($resolvedSrc) . "\" alt=\"" . htmlspecialchars($caption) . "\" loading=\"lazy\" decoding=\"async\" onclick=\"openLightbox(this.src)\" style=\"cursor:zoom-in;\">" . ($caption ? "<figcaption>" . htmlspecialchars($caption) . "</figcaption>" : "") . "</figure>";
        }, $text);
        $text = preg_replace('/\[(.*?)\]\((.*?)\)/', '<a href="$2">$1</a>', $text);
        return $text;
    }
}

if (!function_exists('parse_lab_markdown')) {
    function parse_lab_markdown($markdown) {
        global $headings_list;
        $headings_list = [];
        if (!trim((string)$markdown)) return '';

        $html = str_replace(["\r\n", "\r"], "\n", $markdown);

        // 1. YouTube embeds
        $html = preg_replace('/\{\{youtube:([a-zA-Z0-9_\-]+)\}\}/i', '<div class="blog-yt-embed" style="margin:36px 0; border-radius:12px; overflow:hidden; position:relative; padding-bottom:56.25%; height:0; box-shadow:0 10px 30px rgba(0,0,0,0.08);"><iframe src="https://www.youtube.com/embed/$1" frameborder="0" allowfullscreen style="position:absolute; top:0; left:0; width:100%; height:100%; border:none;"></iframe></div>', $html);
        $html = preg_replace_callback('/\[youtube\]\((.*?)\)/i', function ($m) {
            $url = $m[1];
            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $url, $yt)) {
                return '<div class="blog-yt-embed" style="margin:36px 0; border-radius:12px; overflow:hidden; position:relative; padding-bottom:56.25%; height:0; box-shadow:0 10px 30px rgba(0,0,0,0.08);"><iframe src="https://www.youtube.com/embed/' . $yt[1] . '" frameborder="0" allowfullscreen style="position:absolute; top:0; left:0; width:100%; height:100%; border:none;"></iframe></div>';
            }
            return '';
        }, $html);

        // 2. Strip lingering admin editor UI artifacts
        $html = preg_replace('/<div class="editor-(?:table-topbar|figure-topbar|table-resize-handle|resize-handle|block-drag-handle|drop-line|col-guide|size-badge)"[^>]*>.*?<\/div>/is', '', $html);
        $html = preg_replace('/<div class="topbar-actions"[^>]*>.*?<\/div>/is', '', $html);
        $html = preg_replace('/<button\b[^>]*\b(?:data-action|topbar-btn)[^>]*>.*?<\/button>/is', '', $html);
        $html = preg_replace('/<span class="topbar-sep"[^>]*>.*?<\/span>/is', '', $html);
        $html = preg_replace('/\s*contenteditable=[\'"][^\'"]*[\'"]/i', '', $html);
        $html = preg_replace('/\s*data-controls-attached=[\'"][^\'"]*[\'"]/i', '', $html);
        $html = preg_replace('/\s*class=[\'"]([^\'"]*)\b(is-selected|is-dragging|is-resizing|just-moved|drag-over)\b([^\'"]*)[\'"]/i', 'class="$1 $3"', $html);

        // 3. Markdown Pipe Tables
        $html = preg_replace_callback('/(?:^|\n)(\|[^\n]+\|\n\|[\s:\-\|]+\|\n(?:\|[^\n]+\|\n?)+)/m', function ($m) {
            $lines = explode("\n", trim($m[1]));
            $tHtml = "\n<div class=\"table-responsive-wrapper\"><table class=\"blog-custom-table blog-table-artisan\">\n";
            $hasHeader = false;
            foreach ($lines as $line) {
                $trimmedLine = trim($line, "|\r\n ");
                if (!$trimmedLine || preg_match('/^[:\-\s|]+$/', $trimmedLine)) continue;
                $cols = explode('|', $trimmedLine);
                $rowHtml = "  <tr>\n";
                foreach ($cols as $col) {
                    $cellTag = !$hasHeader ? 'th' : 'td';
                    $rowHtml .= "    <{$cellTag}>" . parse_lab_inline(trim($col)) . "</{$cellTag}>\n";
                }
                $rowHtml .= "  </tr>\n";
                if (!$hasHeader) {
                    $tHtml .= "<thead>\n{$rowHtml}</thead>\n<tbody>\n";
                    $hasHeader = true;
                } else {
                    $tHtml .= $rowHtml;
                }
            }
            if ($hasHeader) $tHtml .= "</tbody>\n";
            $tHtml .= "</table></div>\n";
            return $tHtml;
        }, $html);

        // 4. Normalize HTML tables
        $html = preg_replace_callback('/<table\b([^>]*)>(.*?)<\/table>/is', function ($m) {
            $attrs = $m[1];
            $inner = $m[2];
            if (strpos($attrs, 'blog-custom-table') === false) {
                if (preg_match('/class=[\'"]([^\'"]*)[\'"]/i', $attrs, $cm)) {
                    $attrs = preg_replace('/class=[\'"][^\'"]*[\'"]/i', 'class="' . trim($cm[1]) . ' blog-custom-table blog-table-artisan"', $attrs);
                } else {
                    $attrs .= ' class="blog-custom-table blog-table-artisan"';
                }
            }
            $attrs = preg_replace('/\s*(?:width|height)=[\'"][^\'"]*[\'"]/i', '', $attrs);
            return '<table' . $attrs . '>' . $inner . '</table>';
        }, $html);
        $html = preg_replace('/<div class="table-responsive-wrapper">\s*<\/div>/is', '', $html);
        $html = preg_replace('/<div class="table-responsive-wrapper">\s*(<table\b.*?<\/table>)\s*<\/div>/is', '$1', $html);
        $html = preg_replace('/(<table\b.*?<\/table>)/is', "\n<div class=\"table-responsive-wrapper\">$1</div>\n", $html);
        $html = preg_replace('/(<div class="table-responsive-wrapper">.*?<\/div>)\s*<\/div>/is', '$1', $html);

        // 5. Markdown Headings (# -> H2 .. H4)
        $html = preg_replace_callback('/^(#{1,6})\s+(.+)$/m', function ($m) {
            $level = min(4, max(2, strlen($m[1])));
            $text = trim($m[2]);
            $cleanHeading = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $cleanHeading), '-'));
            return "<h{$level} id=\"{$slug}\">" . parse_lab_inline($text) . "</h{$level}>";
        }, $html);

        // 6. Extract TOC from H2/H3 headings
        $html = preg_replace_callback('/<h([2-3])([^>]*)>(.*?)<\/h\1>/is', function ($m) use (&$headings_list) {
            $level = (int)$m[1];
            $attrs = $m[2];
            $content = $m[3];
            $cleanText = html_entity_decode(trim(strip_tags($content)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (preg_match('/id=[\'"]([^\'"]+)[\'"]/i', $attrs, $idMatch)) {
                $slug = $idMatch[1];
            } else {
                $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $cleanText), '-')) ?: ('sec-' . count($headings_list));
                $attrs = ' id="' . htmlspecialchars($slug) . '"' . $attrs;
            }
            if ($cleanText) {
                $headings_list[] = [
                    'level' => $level,
                    'text'  => $cleanText,
                    'title' => $cleanText,
                    'slug'  => $slug,
                    'id'    => $slug,
                ];
            }
            return "<h{$level}{$attrs}>{$content}</h{$level}>";
        }, $html);

        // 7. Blockquotes & Callouts
        $html = preg_replace_callback('/(?:^|\n)((?:>\s?[^\n]+\n?)+)/', function ($m) {
            $lines = explode("\n", trim($m[1]));
            $q = '';
            foreach ($lines as $l) {
                $q .= preg_replace('/^>\s?/', '', $l) . ' ';
            }
            $q = trim($q);
            if (preg_match('/^\[!(NOTE|TIP|WARNING)\]\s*(.*)$/is', $q, $cm)) {
                return "\n<blockquote class=\"callout\"><p>" . parse_lab_inline(trim($cm[2])) . "</p></blockquote>\n";
            }
            return "\n<blockquote><p>" . parse_lab_inline($q) . "</p></blockquote>\n";
        }, $html);

        // 8. Lists
        $html = preg_replace_callback('/(?:^|\n)((?:[*•\-]\s+[^\n]+\n?)+)/', function ($m) {
            $lines = explode("\n", trim($m[1]));
            $lHtml = "\n<ul>\n";
            foreach ($lines as $l) {
                $t = trim(preg_replace('/^[*•\-]\s+/', '', trim($l)));
                if ($t) $lHtml .= "  <li>" . parse_lab_inline($t) . "</li>\n";
            }
            $lHtml .= "</ul>\n";
            return $lHtml;
        }, $html);

        $html = preg_replace_callback('/(?:^|\n)((?:\d+[\.\)]\s+[^\n]+\n?)+)/', function ($m) {
            $lines = explode("\n", trim($m[1]));
            $lHtml = "\n<ol>\n";
            foreach ($lines as $l) {
                $t = trim(preg_replace('/^\d+[\.\)]\s+/', '', trim($l)));
                if ($t) $lHtml .= "  <li>" . parse_lab_inline($t) . "</li>\n";
            }
            $lHtml .= "</ol>\n";
            return $lHtml;
        }, $html);

        // 9. Standalone images, links, bold/italic
        $html = preg_replace_callback('/!\[(.*?)\]\((.*?)\)/', function ($m) {
            $caption = htmlspecialchars($m[1]);
            $url = htmlspecialchars($m[2]);
            return "<figure class=\"blog-figure blog-figure-center\"><img src=\"{$url}\" alt=\"{$caption}\" loading=\"lazy\" onclick=\"openLightbox(this.src)\" style=\"cursor:zoom-in;\">" . ($caption ? "<figcaption>{$caption}</figcaption>" : "") . "</figure>";
        }, $html);
        $html = preg_replace('/\[(.*?)\]\((.*?)\)/', '<a href="$2">$1</a>', $html);
        $html = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $html);
        $html = preg_replace('/(?<!\*)\*(?!\*)(.*?)(?<!\*)\*(?!\*)/', '<em>$1</em>', $html);

        // 10. Loose paragraph wrapping
        $hasBlockTags = preg_match('/<(?:p|div|blockquote|ul|ol|table|figure)\b/i', $html);
        if (!$hasBlockTags) {
            $paragraphs = explode("\n\n", $html);
            $res = '';
            foreach ($paragraphs as $para) {
                $para = trim($para);
                if (!$para) continue;
                if (preg_match('/^<(?:h[1-6]|div|table|blockquote|ul|ol|figure|hr)/i', $para)) {
                    $res .= $para . "\n\n";
                } else {
                    $res .= "<p>" . nl2br($para) . "</p>\n\n";
                }
            }
            $html = $res;
        }

        // 11. Balance <div> tags defensively
        $openDivs = substr_count(strtolower($html), '<div');
        $closeDivs = substr_count(strtolower($html), '</div>');
        while ($closeDivs > $openDivs) {
            $pos = strrpos($html, '</div>');
            if ($pos !== false) {
                $html = substr_replace($html, '', $pos, 6);
                $closeDivs--;
            } else {
                break;
            }
        }
        while ($openDivs > $closeDivs) {
            $html .= "\n</div>\n";
            $closeDivs++;
        }

        return trim($html);
    }
}
