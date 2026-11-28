<?php

namespace App\View\Concerns;

use App\Admin\Settings;

trait HasThemeOptions
{
    /**
     * In-memory cache for theme options array.
     */
    private ?array $themeOptions = null;

    /**
     * Return the full theme options array, loaded once per request.
     *
     * @return array<string, mixed>
     */
    protected function options(): array
    {
        if ($this->themeOptions === null) {
            $raw = get_option(Settings::OPTION_NAME, []);
            $this->themeOptions = is_array($raw) ? $raw : [];
        }

        return $this->themeOptions;
    }

    /**
     * Return a single option value by key, with an optional default.
     */
    protected function option(string $key, mixed $default = ''): mixed
    {
        return $this->options()[$key] ?? $default;
    }
}
