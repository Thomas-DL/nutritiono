<?php

namespace App\Support;

class Pagination
{
    /**
     * Build the list of pagination items for the main query.
     *
     * Each item is either a page (`type` = page, with `number`, `url`, `current`)
     * or a gap (`type` = dots). Always shows the first and last pages, plus
     * `$around` pages on each side of the current one, e.g. 1 … 4 5 6 … 12.
     *
     * @return array{current: int, total: int, prev: ?string, next: ?string, items: array<int, array<string, mixed>>}
     */
    public static function fromQuery(?\WP_Query $query = null, int $around = 1): array
    {
        $query ??= $GLOBALS['wp_query'];

        $total = max(1, (int) $query->max_num_pages);
        $current = min($total, max(1, (int) get_query_var('paged')));

        return [
            'current' => $current,
            'total' => $total,
            'prev' => $current > 1 ? get_pagenum_link($current - 1) : null,
            'next' => $current < $total ? get_pagenum_link($current + 1) : null,
            'items' => array_map(
                fn ($number) => $number === null
                    ? ['type' => 'dots']
                    : [
                        'type' => 'page',
                        'number' => $number,
                        'url' => get_pagenum_link($number),
                        'current' => $number === $current,
                    ],
                self::range($current, $total, $around)
            ),
        ];
    }

    /**
     * Page numbers to display, with null standing for a gap ("…").
     * A gap of a single page is replaced by that page (no "1 … 3").
     *
     * @return array<int, int|null>
     */
    public static function range(int $current, int $total, int $around = 1): array
    {
        $pages = array_unique(array_filter(
            [1, $total, ...range($current - $around, $current + $around)],
            fn ($page) => $page >= 1 && $page <= $total
        ));
        sort($pages);

        $result = [];
        $previous = 0;

        foreach ($pages as $page) {
            if ($page - $previous === 2) {
                $result[] = $previous + 1;
            } elseif ($page - $previous > 2) {
                $result[] = null;
            }

            $result[] = $page;
            $previous = $page;
        }

        return $result;
    }
}
