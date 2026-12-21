<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Manager;
use Elementor\Plugin;
use ElementorPro\Modules\DynamicTags\Module;

/**
 * Balise « Custom Callback » : affiche le résultat d'une fonction du plugin
 * (jusqu'à trois paramètres, eux-mêmes pouvant être dynamiques).
 */
class ON_Dynamic_Tag_Custom_Callback extends \Elementor\Core\DynamicTags\Tag
{
    public function get_name()
    {
        return 'dynamic-tags-custom-callback';
    }

    public function get_categories()
    {
        return [
            \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::URL_CATEGORY,
        ];
    }

    public function get_group()
    {
        return [Module::SITE_GROUP];
    }

    public function get_title()
    {
        return __('Custom Callback', 'orgues-nouvelles');
    }

    public function get_panel_template_setting_key()
    {
        return 'callback';
    }

    protected function register_controls()
    {
        $this->add_control('callback', [
            'label' => __('Callback', 'orgues-nouvelles'),
            'description' => __('Nom d\'une fonction autorisée par le plugin.', 'orgues-nouvelles'),
            'type' => Controls_Manager::TEXT,
            'ai' => ['active' => false],
        ]);
        foreach ([1, 2, 3] as $i) {
            $this->add_control('param' . $i, [
                /* translators: %d: numéro du paramètre */
                'label' => sprintf(__('Params %d', 'orgues-nouvelles'), $i),
                'type' => Controls_Manager::TEXT,
                'dynamic' => ['active' => true],
            ]);
        }
    }

    public function render()
    {
        $function = $this->get_settings('callback');
        if (!is_string($function) || !in_array($function, on_dynamic_tags_allowed_callbacks(), true) || !is_callable($function)) {
            return;
        }

        $settings = $this->get_settings();
        $params = [
            'param1' => $this->get_settings('param1'),
            'param2' => $this->get_settings('param2'),
            'param3' => $this->get_settings('param3'),
        ];
        // Paramètres venant d'une autre balise dynamique.
        if (isset($settings[Manager::DYNAMIC_SETTING_KEY])) {
            foreach ($settings[Manager::DYNAMIC_SETTING_KEY] as $key => $setting) {
                if (!isset($params[$key])) {
                    continue;
                }
                $tag = Plugin::$instance->dynamic_tags->tag_text_to_tag_data($setting);
                $params[$key] = Plugin::$instance->dynamic_tags->get_tag_data_content($tag['id'], $tag['name'], $tag['settings']);
            }
        }

        // Garde la position des paramètres : seuls les paramètres vides en fin de liste sont retirés
        // (« 0 » reste une valeur valide).
        $args = array_values($params);
        while ($args && ($args[count($args) - 1] === '' || $args[count($args) - 1] === null)) {
            array_pop($args);
        }

        $value = call_user_func_array($function, $args);
        echo wp_kses_post(is_scalar($value) ? (string) $value : '');
    }
}
