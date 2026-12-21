<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use ElementorPro\Modules\DynamicTags\Module;

/**
 * Balise « Cookies » : valeur d'un cookie, au choix parmi ceux de la requête.
 */
class ON_Dynamic_Tag_Cookies extends \Elementor\Core\DynamicTags\Tag
{
    public function get_name()
    {
        return 'dynamic-tags-cookies';
    }

    public function get_title()
    {
        return __('Cookies', 'orgues-nouvelles');
    }

    public function get_group()
    {
        return [Module::SITE_GROUP];
    }

    public function get_categories()
    {
        return [Module::TEXT_CATEGORY];
    }

    protected function register_controls()
    {
        $this->add_control('CookieName', [
            'label' => __('Cookie Name', 'orgues-nouvelles'),
            'type' => Controls_Manager::SELECT,
            'label_block' => true,
            'default' => [],
            'options' => $this->get_cookie_names(),
        ]);
    }

    public function render()
    {
        $key = $this->get_settings('CookieName');
        if (!is_string($key) || $key === '') {
            return;
        }
        $value = isset($_COOKIE[$key]) && is_string($_COOKIE[$key]) ? wp_unslash($_COOKIE[$key]) : '';
        echo wp_kses_post($value);
    }

    public function get_panel_template_setting_key()
    {
        return 'CookieName';
    }

    private function get_cookie_names()
    {
        $names = [];
        foreach (array_keys($_COOKIE) as $key) {
            $key = (string) $key;
            $names[$key] = $key;
        }
        return $names;
    }
}
