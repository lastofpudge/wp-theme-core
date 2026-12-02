<?php

namespace Core;

class PostType
{
    /**
     * Register a custom post type.
     *
     * @param string $url
     * @param string $name
     * @param string $singular
     * @param bool $public
     * @param bool $showUi
     * @param bool $hasArchive
     * @param string $menuIcon
     * @param array $supports
     * @param array $args Additional WordPress registration arguments.
     */
    public static function register(string $url, string $name, string $singular, bool $public, bool $showUi, bool $hasArchive, string $menuIcon, array $supports, array $args = []): void
    {
        $args['labels'] = ($args['labels'] ?? []) + [
            'name' => __($name),
            'singular_name' => __($singular),
        ];

        register_post_type($url, $args + [
            'public' => $public,
            'show_ui' => $showUi,
            'has_archive' => $hasArchive,
            'menu_icon' => $menuIcon,
            'supports' => $supports,
        ]);
    }

    /**
     * Register a custom taxonomy.
     *
     * @param string $postType
     * @param string $taxUrl
     * @param string $taxName
     * @param array $args Additional WordPress registration arguments.
     */
    public static function loadTax(string $postType, string $taxUrl, string $taxName, array $args = []): void
    {
        $args['labels'] = ($args['labels'] ?? []) + [
            'name' => __($taxName),
            'singular_name' => __('Category'),
            'search_items' => __('Search'),
            'all_items' => __('All categories'),
            'parent_item' => __('Parent category'),
            'edit_item' => __('Edit'),
            'update_item' => __('Update'),
            'add_new_item' => __('Add'),
            'new_item_name' => __('New'),
            'menu_name' => __('Categories'),
        ];

        register_taxonomy($taxUrl, [$postType], $args + [
            'hierarchical' => true,
            'public' => true,
            'show_admin_column' => true,
        ]);
    }
}
