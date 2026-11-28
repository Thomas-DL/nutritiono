<?php

namespace App\View\Composers\Front;

use App\Support\ReadingTime;
use Roots\Acorn\View\Composer;

class Post extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'partials.page-header',
        'partials.content',
        'partials.content-*',
    ];

    /**
     * Retrieve the post title.
     */
    public function title(): string
    {
        if ($this->view->name() !== 'partials.page-header') {
            return get_the_title();
        }

        if (is_home()) {
            if ($home = get_option('page_for_posts', true)) {
                return get_the_title($home);
            }

            return __('Latest Posts', 'nutritiono');
        }

        if (is_archive()) {
            return get_the_archive_title();
        }

        if (is_search()) {
            return sprintf(
                /* translators: %s is replaced with the search query */
                __('Search Results for %s', 'nutritiono'),
                get_search_query()
            );
        }

        if (is_404()) {
            return __('Not Found', 'nutritiono');
        }

        return get_the_title();
    }

    /**
     * Estimate reading time based on word count (200 wpm average).
     */
    public function readingTime(): string
    {
        $minutes = ReadingTime::minutes(get_the_content());

        return sprintf(
            _n('%d min de lecture', '%d min de lecture', $minutes, 'nutritiono'),
            $minutes
        );
    }

    /**
     * Retrieve the pagination links.
     */
    public function pagination(): string
    {
        return wp_link_pages([
            'echo' => 0,
            'before' => '<p>'.__('Pages:', 'nutritiono'),
            'after' => '</p>',
        ]);
    }
}
