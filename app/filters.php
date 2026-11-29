<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'nutritiono'));
});

/**
 * Allow custom classes on menu items and links from wp_nav_menu() args:
 *
 *   wp_nav_menu([
 *       'theme_location' => '…',
 *       'item_class' => 'classes on each <li>',
 *       'link_class' => 'classes on each <a>',
 *   ]);
 *
 * The current page link gets aria-current="page" from WordPress, so it can be
 * styled with the Tailwind variant aria-[current=page]:… inside link_class.
 */
add_filter('nav_menu_css_class', function (array $classes, $item, $args) {
    if (! empty($args->item_class)) {
        $classes[] = $args->item_class;
    }

    return $classes;
}, 10, 3);

add_filter('nav_menu_link_attributes', function (array $atts, $item, $args) {
    if (! empty($args->link_class)) {
        $atts['class'] = trim(($atts['class'] ?? '') . ' ' . $args->link_class);
    }

    return $atts;
}, 10, 3);
