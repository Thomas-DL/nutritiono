<?php

namespace App\View\Composers\Front;

use App\View\Concerns\HasThemeOptions;
use Roots\Acorn\View\Composer;

class Blog extends Composer
{
    use HasThemeOptions;

    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = ['home'];

    /**
     * Retrieve the blog page title from theme options.
     * Falls back to the WordPress posts page title, then a default string.
     */
    public function pageTitle(): string
    {
        $title = $this->option('blog_page_title');

        if (empty($title) && $pageId = get_option('page_for_posts')) {
            $title = get_the_title((int) $pageId);
        }

        return $title ?: __('Derniers articles', 'nutritiono');
    }

    /**
     * Retrieve the blog page description from theme options.
     */
    public function pageDescription(): string
    {
        return $this->option('blog_page_description');
    }
}
