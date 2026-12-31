<?php
if (!defined('ABSPATH')) {
    exit;
}

use ElementorPro\Modules\DynamicTags\Module;

/**
 * Balise « Post-Type » : type de contenu de la page affichée.
 */
class ON_Dynamic_Tag_Post_Type extends \Elementor\Core\DynamicTags\Tag
{
    public function get_name()
    {
        return 'dynamic-tags-post-type';
    }

    public function get_title()
    {
        return __('Post-Type', 'orgues-nouvelles');
    }

    public function get_group()
    {
        return Module::POST_GROUP;
    }

    public function get_categories()
    {
        return [Module::TEXT_CATEGORY];
    }

    public function render()
    {
        $post = get_post();
        if (!$post || empty($post->post_type)) {
            return;
        }
        echo esc_html($post->post_type);
    }
}
