<?php

namespace Core;

class CustomWooVariants
{
    /**
     * Create custom fields for WooCommerce variants.
     * @param string $label  Field label.
     * @param  string  $name      Field name.
     * @param  string  $type      Field type (text, textarea, select, radio, checkbox, hidden, etc.).
     * @param  array  $options   Additional options for the field.
     */
    public static function create(string $label, string $name, string $type, array $options = [])
    {
        add_action('woocommerce_product_after_variable_attributes', function ($loop, $variation_data, $variation) use ($label, $name, $type, $options) {
            $field = [
                'id' => $name . '[' . $loop . ']',
                'label' => $label,
                'wrapper_class' => 'form-row',
                'value' => get_post_meta($variation->ID, $name, true),
            ];

            switch ($type) {
                case 'text':
                    woocommerce_wp_text_input($field + [
                        'placeholder' => '',
                        'desc_tip' => 'true',
                        'description' => $options['description'] ?? '',
                    ]);
                    break;
                case 'textarea':
                    woocommerce_wp_textarea_input($field);
                    break;
                case 'select':
                    woocommerce_wp_select($field + [
                        'description' => $options['description'] ?? '',
                        'options' => $options['options'] ?? [],
                    ]);
                    break;
                case 'radio':
                    woocommerce_wp_radio($field + ['options' => $options['options'] ?? []]);
                    break;
                case 'checkbox':
                    woocommerce_wp_checkbox($field);
                    break;
                case 'hidden':
                    woocommerce_wp_hidden_input($field);
                    break;
            }
        }, 10, 3);

        add_action('woocommerce_save_product_variation', function ($variation_id, $loop) use ($name, $type) {
            $value = $_POST[$name][$loop] ?? null;
            if ($value === null && $type === 'checkbox') {
                $value = '';
            }
            if (!is_array($_POST[$name] ?? []) || !is_string($value)) {
                return;
            }

            $value = wp_unslash($value);
            $value = $type === 'textarea' ? sanitize_textarea_field($value) : sanitize_text_field($value);
            update_post_meta($variation_id, $name, wp_slash($value));
        }, 10, 2);

        add_filter('woocommerce_available_variation', function ($variation) use ($name) {
            $variation[$name] = get_post_meta($variation['variation_id'], $name, true);
            return $variation;
        });
    }
}