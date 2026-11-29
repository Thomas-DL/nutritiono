<?php

namespace App\View\Composers\Front;

use App\View\Concerns\HasSocialLinks;
use Roots\Acorn\View\Composer;

class Footer extends Composer
{
    use HasSocialLinks;

    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'layouts.navigation.footer',
    ];
}
