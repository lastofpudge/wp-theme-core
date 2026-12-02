<?php

namespace Core;

use Timber\Timber;

class Route
{
    /**
     * Load a controller method and render the associated view.
     *
     * @param string $controller The fully qualified class name of the controller.
     * @param string $method The method to call on the controller.
     * @param string $view The view file to render.
     *
     */
    public static function load(string $controller, string $method, string $view): void
    {
        if (!class_exists($controller) || !method_exists($controller, $method)) {
            return;
        }

        $controllerInstance = new $controller();
        if (!is_callable([$controllerInstance, $method])) {
            return;
        }
        $data = $controllerInstance->$method();

        static::renderView($view, $data);
    }

    /**
     * Render a view with Timber.
     *
     * @param string $view The view file to render.
     * @param array $data The data to pass to the view.
     */
    private static function renderView(string $view, array $data): void
    {
        Timber::render('views/' . $view . '.twig', $data);
        exit;
    }

    /**
     * Render a view without a controller.
     *
     * @param string $view The view file to render.
     */
    public static function view(string $view): void
    {
        static::renderView($view, []);
    }

    /**
     * Register a REST API route, call the controller method, and return the data as JSON.
     *
     * @param string $controller The fully qualified class name of the controller.
     * @param string $method The method to call on the controller.
     * @param string $type The HTTP method for the route (e.g., 'GET', 'POST').
     * @param string $url The API URL to register.
     * @param callable|null $permissionCallback WordPress permission check. Existing routes are public by default.
     */
    public static function api(string $controller, string $method, string $type, string $url, ?callable $permissionCallback = null): void
    {
        add_action('rest_api_init', static function () use ($controller, $method, $type, $url, $permissionCallback) {
            register_rest_route('api', $url, [
                'methods' => $type,
                'permission_callback' => $permissionCallback ?? '__return_true',
                'callback' => static function () use ($controller, $method) {
                    try {
                        if (!class_exists($controller) || !method_exists($controller, $method)) {
                            return new \WP_Error('not_found', 'Controller or Method Not Found', ['status' => 404]);
                        }

                        $instance = new $controller();
                        if (!is_callable([$instance, $method])) {
                            return new \WP_Error('not_found', 'Controller or Method Not Found', ['status' => 404]);
                        }

                        return rest_ensure_response($instance->$method());
                    } catch (\Throwable $error) {
                        error_log((string) $error);
                        return new \WP_Error('internal_error', 'Internal Server Error', ['status' => 500]);
                    }
                },
            ]);
        });
    }
}
