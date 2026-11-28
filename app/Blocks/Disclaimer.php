<?php

namespace App\Blocks;

class Disclaimer
{
    public function __construct()
    {
        add_action('init', [$this, 'register']);
    }

    /**
     * Register the block type with a server-side render callback.
     */
    public function register(): void
    {
        register_block_type(
            get_template_directory() . '/resources/blocks/disclaimer',
            ['render_callback' => [$this, 'render']]
        );
    }

    /**
     * Render the block.
     */
    public function render(array $attributes, string $content, \WP_Block $block): string
    {
        return view('blocks.disclaimer')->render();
    }
}
