<?php

namespace App\Blocks;

/**
 * Table of contents block.
 *
 * The block renders a placeholder during do_blocks (the_content priority 9).
 * A later the_content filter (priority 20) works on the final HTML: it adds ids
 * to H2–H4 headings, collects them, then swaps the placeholder for the TOC.
 * Working on the rendered HTML means the TOC and the anchors always match,
 * including custom "HTML anchor" ids and headings coming from synced patterns.
 */
class Sommaire
{
    private const PLACEHOLDER = '<!-- nutritiono:sommaire -->';

    public function __construct()
    {
        add_action('init', [$this, 'register']);
        add_filter('the_content', [$this, 'processContent'], 20);
    }

    /**
     * Register the block type with a server-side render callback.
     */
    public function register(): void
    {
        register_block_type(
            get_template_directory() . '/resources/blocks/sommaire',
            ['render_callback' => [$this, 'render']]
        );
    }

    /**
     * Render the block — output a placeholder resolved in processContent().
     */
    public function render(array $attributes, string $content, \WP_Block $block): string
    {
        return self::PLACEHOLDER;
    }

    /**
     * Add ids to headings and replace the placeholder with the rendered TOC.
     */
    public function processContent(string $content): string
    {
        $hasPlaceholder = str_contains($content, self::PLACEHOLDER);

        if (! $hasPlaceholder && ! is_singular()) {
            return $content;
        }

        $headings = [];
        $usedIds = [];

        // First pass: reserve ids already set in the content (custom anchors).
        preg_match_all('/<h[2-4]\b[^>]*\sid=(["\'])(.*?)\1/i', $content, $existing);
        foreach ($existing[2] as $id) {
            $usedIds[$id] = true;
        }

        $content = preg_replace_callback(
            '/<(h[2-4])(\s[^>]*)?>(.*?)<\/\1>/si',
            function (array $matches) use (&$headings, &$usedIds) {
                [$full, $tag, $attrs, $inner] = $matches;
                $text = trim(html_entity_decode(wp_strip_all_tags($inner), ENT_QUOTES, 'UTF-8'));

                if ($text === '') {
                    return $full;
                }

                if (preg_match('/\sid=(["\'])(.*?)\1/i', $attrs, $idMatch)) {
                    $id = $idMatch[2];
                } else {
                    $id = $this->uniqueSlug($text, $usedIds);
                    $full = "<{$tag}{$attrs} id=\"" . esc_attr($id) . "\">{$inner}</{$tag}>";
                }

                $headings[] = [
                    'level' => (int) substr($tag, 1),
                    'text' => $text,
                    'id' => $id,
                ];

                return $full;
            },
            $content
        ) ?? $content;

        if (! $hasPlaceholder) {
            return $content;
        }

        $toc = $headings ? view('blocks.sommaire', compact('headings'))->render() : '';

        // Only the first placeholder is replaced (the block allows a single instance).
        $position = strpos($content, self::PLACEHOLDER);
        $content = substr_replace($content, $toc, $position, strlen(self::PLACEHOLDER));

        return str_replace(self::PLACEHOLDER, '', $content);
    }

    /**
     * Generate a slug that is not used yet in the document.
     *
     * @param  array<string, bool>  $usedIds
     */
    private function uniqueSlug(string $text, array &$usedIds): string
    {
        $base = sanitize_title($text) ?: 'section';
        $id = $base;
        $i = 1;

        while (isset($usedIds[$id])) {
            $id = $base . '-' . $i++;
        }

        $usedIds[$id] = true;

        return $id;
    }
}
