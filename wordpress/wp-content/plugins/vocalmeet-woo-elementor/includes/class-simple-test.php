<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Ultra simple test widget - mimics heading widget
 */
class VocalMeet_Simple_Test extends \Elementor\Widget_Base {

    public function get_name() {
        return 'vocalmeet_simple_heading';
    }

    public function get_title() {
        return 'VOCALMEET TEST';
    }

    public function get_icon() {
        return 'eicon-t-letter-bold';
    }

    public function get_categories() {
        return ['basic'];
    }

    protected function register_controls() {
        // Minimal controls
        $this->start_controls_section(
            'section_title',
            [
                'label' => 'Content',
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => 'Text',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'VocalMeet Test Widget',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div style="padding: 20px; background: #ff6b6b; color: white; font-size: 24px; font-weight: bold; text-align: center;">
            <?php echo esc_html($settings['title']); ?>
        </div>
        <?php
    }
}
