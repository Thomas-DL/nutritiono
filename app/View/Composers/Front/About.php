<?php

namespace App\View\Composers\Front;

use App\View\Concerns\HasSocialLinks;
use Roots\Acorn\View\Composer;

class About extends Composer
{
    use HasSocialLinks;

    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = ['template-about'];

    /**
     * Portrait = featured image of the « À propos » page, 0 when not set.
     */
    public function portraitId(): int
    {
        return (int) get_post_thumbnail_id(get_queried_object_id());
    }

    /**
     * Last modification date of the page, e.g. « 29 novembre 2026 ».
     */
    public function updatedAt(): string
    {
        return (string) get_the_modified_date('', get_queried_object_id());
    }

    /**
     * Contact e-mail address shown at the bottom of the page.
     */
    public function contactEmail(): string
    {
        return 'contact@nutritiono.fr';
    }
}
