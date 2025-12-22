<?php
/**
 * Simple Test Widget
 */

if (!defined('ABSPATH')) {
    exit;
}

class VocalMeet_Test_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'vocalmeet_test';
    }

    public function get_title() {
        return 'VocalMeet Test';
    }

    public function get_icon() {
        return 'eicon-code';
    }

    public function get_categories() {
        return ['basic'];
    }

    public function get_keywords() {
        return ['vocalmeet', 'test', 'hello'];
    }

    public function show_in_panel() {
        return true;
    }

    protected function register_controls() {
        // No controls - just a simple widget
    }

    protected function render() {
        echo '<div style="padding: 20px; background: #f0f0f0; border: 2px solid #333;">';
        echo '<h2>Hello World!</h2>';
        echo '<p>This is a simple test widget from VocalMeet</p>';
        echo '</div>';
    }
}
