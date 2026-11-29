<?php

namespace App\View\Composers\Front;

use App\View\Concerns\HasThemeOptions;
use Roots\Acorn\View\Composer;

class Contact extends Composer
{
    use HasThemeOptions;

    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = ['template-contact'];

    /**
     * Discord invite URL (theme option « Réseaux sociaux »), empty when not set.
     */
    public function discordUrl(): string
    {
        return (string) $this->option('social_discord');
    }

    public function contactEmail(): string
    {
        return 'contact@nutritiono.fr';
    }
}
