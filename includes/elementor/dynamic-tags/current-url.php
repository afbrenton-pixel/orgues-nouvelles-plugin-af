<?php
if (!defined('ABSPATH')) {
    exit;
}

use ElementorPro\Modules\DynamicTags\Module;

/**
 * Balise « Current-URL » : adresse de la page affichée.
 */
class ON_Dynamic_Tag_Current_Url extends \Elementor\Core\DynamicTags\Data_Tag
{
    public function get_name()
    {
        return 'dynamic-tags-current-url';
    }

    public function get_title()
    {
        return __('Current-URL', 'orgues-nouvelles');
    }

    public function get_group()
    {
        return [Module::SITE_GROUP];
    }

    public function get_categories()
    {
        return [Module::TEXT_CATEGORY, Module::URL_CATEGORY];
    }

    protected function register_controls()
    {
    }

    public function get_value(array $options = [])
    {
        $host = isset($_SERVER['HTTP_HOST']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST'])) : '';
        $uri = isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '';
        return esc_url_raw((is_ssl() ? 'https' : 'http') . '://' . $host . $uri);
    }
}
