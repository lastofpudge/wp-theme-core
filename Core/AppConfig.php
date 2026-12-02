<?php

namespace Core;

class AppConfig
{
    /**
     * @var array
     */
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->configureAdminArea();
    }

    public function configureAdminArea(): void
    {
        $this->checkAdminBar();
        add_action('admin_menu', [$this, 'hideAdminItems']);
        add_action('admin_menu', [$this, 'hideAdminComments']);
        add_action('admin_menu', [$this, 'hideAdminTools']);
    }

    public function checkAdminBar(): void
    {
        if (!($this->config['show_admin_bar'] ?? true)) {
            add_filter('show_admin_bar', '__return_false');
        }
    }

    public function hideAdminItems(): void
    {
        if (!($this->config['show_posts'] ?? true)) {
            remove_menu_page('edit.php');
        }

        if (!($this->config['show_pages'] ?? true)) {
            remove_menu_page('edit.php?post_type=page');
        }
    }

    public function hideAdminComments(): void
    {
        if (!($this->config['enable_comments'] ?? true)) {
            remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
            remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
            remove_menu_page('edit-comments.php');
        }
    }

    public function hideAdminTools(): void
    {
        if (!($this->config['show_tools'] ?? true)) {
            remove_menu_page('tools.php');
        }
    }
}
