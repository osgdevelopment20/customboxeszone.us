<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Small helpers for HTML written in the admin editor (Settings > page content),
 * used by the redesigned content pages.
 */
class EditorHtml
{
    /** Plain text of an HTML fragment: tags stripped, entities decoded, spaces collapsed. */
    public static function text(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $text)));
    }

    /**
     * Inline styles, empty paragraphs and bare <span> wrappers removed, so the page styles apply.
     */
    public static function tidy(?string $html): string
    {
        $html = clean_editor_html($html);
        $html = preg_replace('/\s(style|class|align)="[^"]*"/i', '', $html);
        $html = preg_replace('/<span>(.*?)<\/span>/is', '$1', $html);
        $html = preg_replace('/<p>(\s|&nbsp;|<br\s*\/?>)*<\/p>/i', '', $html);

        return trim($html);
    }

    /**
     * Take the first <$tag> out of the content: [its text or null, the remaining HTML].
     * With $onlyIfFirst the heading is taken only when nothing but whitespace comes before it.
     */
    public static function pullHeading(string $html, string $tag = 'h1', bool $onlyIfFirst = false): array
    {
        $pattern = '/' . ($onlyIfFirst ? '^\s*' : '') . '<' . $tag . '\b[^>]*>(.*?)<\/' . $tag . '>/is';
        if (! preg_match($pattern, $html, $match)) {
            return [null, $html];
        }
        $text = self::text($match[1]);

        return [$text !== '' ? $text : null, trim(preg_replace($pattern, '', $html, 1))];
    }

    /**
     * Give every <$tag> an id for in-page links: [the HTML, [['id' => …, 'label' => …], …]].
     */
    public static function withHeadingIds(string $html, string $tag = 'h2'): array
    {
        $toc = [];
        $used = [];
        $html = preg_replace_callback('/<' . $tag . '\b([^>]*)>(.*?)<\/' . $tag . '>/is', function ($m) use (&$toc, &$used, $tag) {
            $label = rtrim(self::text($m[2]), ': ');
            if ($label === '') {
                return $m[0];
            }
            if (preg_match('/\sid="([^"]+)"/i', $m[1], $existing)) {
                $id = $existing[1];
                $attrs = $m[1];
            } else {
                $base = Str::slug($label) ?: 'section';
                $id = $base;
                for ($n = 2; isset($used[$id]); $n++) {
                    $id = $base . '-' . $n;
                }
                $attrs = $m[1] . ' id="' . $id . '"';
            }
            $used[$id] = true;
            $toc[] = ['id' => $id, 'label' => $label];

            return '<' . $tag . $attrs . '>' . $m[2] . '</' . $tag . '>';
        }, $html);

        return [$html, $toc];
    }

    /**
     * Split editor FAQs into question/answer pairs. Questions are the most common heading
     * level (h2–h5); everything up to the next question is the answer (HTML).
     * Leading numbering such as "1." is dropped from the question.
     *
     * @return array<int, array{question: string, answer: string}>
     */
    public static function faqPairs(string $html): array
    {
        $counts = [];
        foreach (['h2', 'h3', 'h4', 'h5'] as $tag) {
            $counts[$tag] = preg_match_all('/<' . $tag . '\b/i', $html);
        }
        arsort($counts);
        $tag = array_key_first($counts);
        if (! $tag || $counts[$tag] < 2) {
            return [];
        }

        $parts = preg_split('/(<' . $tag . '\b[^>]*>.*?<\/' . $tag . '>)/is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        $pairs = [];
        for ($i = 1; $i < count($parts); $i += 2) {
            $question = preg_replace('/^\d+\s*[.)]\s*/', '', self::text($parts[$i]));
            $answer = self::tidy($parts[$i + 1] ?? '');
            if ($question !== '' && self::text($answer) !== '') {
                $pairs[] = ['question' => $question, 'answer' => $answer];
            }
        }

        return $pairs;
    }
}
