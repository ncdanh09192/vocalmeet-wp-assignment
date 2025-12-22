<?php
/**
 * Admin page to test widgets
 * Access: /wp-admin/admin.php?page=vocalmeet-test-widgets
 */

add_action('admin_menu', function() {
    add_menu_page(
        'VocalMeet Test Widgets',
        'Test Widgets',
        'manage_options',
        'vocalmeet-test-widgets',
        'vocalmeet_test_widgets_page',
        'dashicons-code-standards',
        99
    );
});

function vocalmeet_test_widgets_page() {
    ?>
    <div class="wrap">
        <h1>VocalMeet Widgets Debug</h1>
        
        <?php
        if (!class_exists('\Elementor\Plugin')) {
            echo '<div class="notice notice-error"><p>Elementor is NOT active</p></div>';
            return;
        }
        
        echo '<div class="notice notice-success"><p>✓ Elementor is active (Version: ' . ELEMENTOR_VERSION . ')</p></div>';
        
        // Check widget classes
        echo '<h2>Widget Classes</h2>';
        echo '<ul>';
        echo '<li>Elementor_oopspam_Widget: ' . (class_exists('Elementor_oopspam_Widget') ? '✓ EXISTS' : '✗ NOT FOUND') . '</li>';
        echo '<li>VocalMeet_Test_Widget: ' . (class_exists('VocalMeet_Test_Widget') ? '✓ EXISTS' : '✗ NOT FOUND') . '</li>';
        echo '<li>VocalMeet_Elementor_Create_Product_Widget: ' . (class_exists('VocalMeet_Elementor_Create_Product_Widget') ? '✓ EXISTS' : '✗ NOT FOUND') . '</li>';
        echo '</ul>';
        
        // Get widgets manager
        $widgets_manager = \Elementor\Plugin::$instance->widgets_manager;
        $all_widgets = $widgets_manager->get_widget_types();
        
        echo '<h2>Registered Widgets</h2>';
        echo '<p>Total: ' . count($all_widgets) . ' widgets</p>';
        
        // Find our widgets
        echo '<h3>VocalMeet/Test Widgets:</h3>';
        $found = false;
        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr><th>Name</th><th>Title</th><th>Icon</th><th>Categories</th><th>Show in Panel</th></tr></thead>';
        echo '<tbody>';
        
        foreach ($all_widgets as $name => $widget) {
            if (strpos($name, 'vocalmeet') !== false || strpos($name, 'oopspam') !== false || strpos($name, 'test') !== false) {
                $found = true;
                $show_in_panel = method_exists($widget, 'show_in_panel') ? ($widget->show_in_panel() ? 'YES' : 'NO') : 'DEFAULT (YES)';
                echo '<tr style="background: #d4edda;">';
                echo '<td><strong>' . esc_html($widget->get_name()) . '</strong></td>';
                echo '<td>' . esc_html($widget->get_title()) . '</td>';
                echo '<td>' . esc_html($widget->get_icon()) . '</td>';
                echo '<td>' . esc_html(implode(', ', $widget->get_categories())) . '</td>';
                echo '<td>' . esc_html($show_in_panel) . '</td>';
                echo '</tr>';
            }
        }
        
        if (!$found) {
            echo '<tr><td colspan="5" style="background: #f8d7da; color: #721c24;">✗ No VocalMeet/Test widgets found!</td></tr>';
        }
        
        echo '</tbody></table>';
        
        // Show all categories
        echo '<h3>Available Categories:</h3>';
        $elements_manager = \Elementor\Plugin::$instance->elements_manager;
        $categories = $elements_manager->get_categories();
        echo '<ul>';
        foreach ($categories as $cat_name => $cat_data) {
            echo '<li><strong>' . esc_html($cat_name) . '</strong>: ' . esc_html($cat_data['title']) . '</li>';
        }
        echo '</ul>';
        
        // Show sample widgets from each category
        echo '<h3>Sample Widgets by Category:</h3>';
        foreach (['general', 'basic', 'pro-elements', 'theme-elements'] as $cat) {
            echo '<h4>Category: ' . esc_html($cat) . '</h4>';
            echo '<ul>';
            $count = 0;
            foreach ($all_widgets as $name => $widget) {
                if (in_array($cat, $widget->get_categories())) {
                    echo '<li>' . esc_html($widget->get_name()) . ' - ' . esc_html($widget->get_title()) . '</li>';
                    $count++;
                    if ($count >= 5) break;
                }
            }
            echo '</ul>';
        }
        ?>
    </div>
    <?php
}
