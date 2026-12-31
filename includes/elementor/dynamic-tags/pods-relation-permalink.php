<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use ElementorPro\Modules\DynamicTags\Pods\Module;
use ElementorPro\Modules\DynamicTags\Pods\Tags\Pods_URL;

/**
 * Balise « Pods Field Relation Permalink » : lien de l'élément lié par un champ
 * Pods de type relation (clé du type « cd:38:page_magazine »).
 */
class ON_Dynamic_Tag_Pods_Relation_Permalink extends Pods_URL
{
    public function get_name()
    {
        return 'dynamic-tags-pods-relation-permalink';
    }

    public function get_title()
    {
        return __('Pods', 'elementor-pro') . ' ' . __('Field', 'elementor-pro') . ' Relation Permalink';
    }

    public function get_value(array $options = [])
    {
        $key = $this->get_settings('key');
        if (empty($key)) {
            return '';
        }

        $parts = explode(':', $key);
        if (count($parts) < 3) {
            return '';
        }
        list($pod_name, , $meta_key) = $parts;
        $pod = pods($pod_name, get_the_ID());
        if (false === $pod) {
            return '';
        }

        $link = $pod->field($meta_key);
        if (!is_array($link) || empty($link['pod_item_id'])) {
            return '';
        }

        $value = get_permalink($link['pod_item_id']);
        if (empty($value) && $this->get_settings('fallback')) {
            $value = $this->get_settings('fallback');
        }

        return wp_kses_post((string) $value);
    }

    protected function register_controls()
    {
        $this->add_control('key', [
            'label' => esc_html__('Key', 'elementor-pro'),
            'type' => Controls_Manager::SELECT,
            'groups' => Module::get_control_options(['pick']),
        ]);

        $this->add_control('fallback', [
            'label' => esc_html__('Fallback', 'elementor-pro'),
        ]);
    }
}
