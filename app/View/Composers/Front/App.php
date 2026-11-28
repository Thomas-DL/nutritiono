<?php

namespace App\View\Composers\Front;

use App\View\Concerns\HasThemeOptions;
use Roots\Acorn\View\Composer;


class App extends Composer
{
    use HasThemeOptions;

    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        '*',
    ];

    /**
     * Retrieve the site name.
     */
    public function siteName(): string
    {
        return get_bloginfo('name', 'display');
    }

    /**
     * Retrieve the site desktop logo URL.
     */
    public function mainLogo(): string
    {
        return esc_url($this->option('main_logo'));
    }

    /**
     * Retrieve the site mobile logo URL.
     */
    public function mobileLogo(): string
    {
        return esc_url($this->option('mobile_logo'));
    }

    /**
     * Retrieve the default post thumbnail URL.
     */
    public function defaultPostImageUrl(): string
    {
        $url = $this->option('default_post_image');

        return ! empty($url) ? esc_url($url) : '';
    }

    /**
     * Retrieve the default post thumbnail attachment ID.
     */
    public function defaultThumbnailID(): int
    {
        $url = $this->option('default_post_image');

        return $url ? (int) attachment_url_to_postid($url) : 0;
    }

    /**
     * Retrieve the main logo as an inline SVG string.
     */
    public function mainLogoSvg(): string
    {
        return $this->getSvgContent($this->mainLogo());
    }

    /**
     * Retrieve the mobile logo as an inline SVG string.
     */
    public function mobileLogoSvg(): string
    {
        return $this->getSvgContent($this->mobileLogo());
    }

    /**
     * Load and process an SVG file from a WordPress attachment URL.
     */
    private function getSvgContent(string $url): string
    {
        if (empty($url)) {
            return '';
        }

        $attachmentId = attachment_url_to_postid($url);
        if (! $attachmentId) {
            return '';
        }

        $filePath = get_attached_file($attachmentId);
        if (! $filePath || ! file_exists($filePath) || pathinfo($filePath, PATHINFO_EXTENSION) !== 'svg') {
            return '';
        }

        $svg = file_get_contents($filePath);
        if ($svg === false) {
            return '';
        }

        $svg = $this->sanitizeSvg($svg);

        return preg_replace('/<svg\b([^>]*)>/', '<svg$1 class="w-full h-auto">', $svg, 1) ?: '';
    }

    /**
     * Strip active content from an SVG before inlining it in the page:
     * <script>, <foreignObject>, event handler attributes (on*) and
     * javascript:/data: URLs. Returns an empty string if the file is not valid SVG.
     */
    private function sanitizeSvg(string $svg): string
    {
        if (! class_exists(\DOMDocument::class)) {
            return '';
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new \DOMDocument;
        $loaded = $dom->loadXML($svg, LIBXML_NONET | LIBXML_NOBLANKS);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded || ! $dom->documentElement || strtolower($dom->documentElement->localName) !== 'svg') {
            return '';
        }

        $xpath = new \DOMXPath($dom);

        foreach (iterator_to_array($xpath->query('//*[local-name()="script" or local-name()="foreignObject"]')) as $node) {
            $node->parentNode?->removeChild($node);
        }

        foreach (iterator_to_array($xpath->query('//@*')) as $attr) {
            $name = strtolower($attr->nodeName);
            $value = strtolower(preg_replace('/\s+/', '', $attr->nodeValue));

            $isHandler = str_starts_with($name, 'on');
            $isDangerousUrl = in_array($name, ['href', 'xlink:href', 'src'], true)
                && (str_starts_with($value, 'javascript:') || str_starts_with($value, 'data:'));

            if ($isHandler || $isDangerousUrl) {
                $attr->ownerElement?->removeAttributeNode($attr);
            }
        }

        return $dom->saveXML($dom->documentElement) ?: '';
    }

}
