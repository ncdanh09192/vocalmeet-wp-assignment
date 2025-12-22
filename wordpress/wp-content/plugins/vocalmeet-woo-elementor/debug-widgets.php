<?php
/**
 * Debug Widgets - Test if widgets are registered
 * Access via: https://localhost/wp-content/plugins/vocalmeet-woo-elementor/debug-widgets.php
 */

// Load WordPress
require_once('../../../../wp-load.php');

header('Content-Type: text/plain; charset=utf-8');

echo "=== VocalMeet Widgets Debug Info ===\n\n";
echo "Time: " . date('Y-m-d H:i:s') . "\n\n";

// Check Elementor
if (!class_exists('\Elementor\Plugin')) {
    echo "✗ Elementor is NOT active\n";
    exit;
}
echo "✓ Elementor is active\n";
echo "   Version: " . ELEMENTOR_VERSION . "\n\n";

// Check widget classes
echo "Widget Classes:\n";
if (class_exists('VocalMeet_Test_Widget')) {
    echo "  ✓ VocalMeet_Test_Widget loaded\n";
} else {
    echo "  ✗ VocalMeet_Test_Widget NOT loaded\n";
}

if (class_exists('VocalMeet_Elementor_Create_Product_Widget')) {
    echo "  ✓ VocalMeet_Elementor_Create_Product_Widget loaded\n";
} else {
    echo "  ✗ VocalMeet_Elementor_Create_Product_Widget NOT loaded\n";
}

echo "\n";

// Get widgets manager
$widgets_manager = \Elementor\Plugin::instance()->widgets_manager;
$all_widgets = $widgets_manager->get_widget_types();

echo "Total Elementor widgets registered: " . count($all_widgets) . "\n\n";

// Find VocalMeet widgets
echo "VocalMeet Widgets:\n";
$found = false;
foreach ($all_widgets as $name => $widget) {
    if (strpos($name, 'vocalmeet') !== false) {
        $found = true;
        echo "  ✓ " . $widget->get_name() . "\n";
        echo "     Title: " . $widget->get_title() . "\n";
        echo "     Icon: " . $widget->get_icon() . "\n";
        echo "     Categories: " . implode(', ', $widget->get_categories()) . "\n\n";
    }
}

if (!$found) {
    echo "  ✗ No VocalMeet widgets found in registry\n\n";
    echo "First 10 registered widgets:\n";
    $count = 0;
    foreach ($all_widgets as $name => $widget) {
        echo "  - $name (" . $widget->get_title() . ")\n";
        $count++;
        if ($count >= 10) break;
    }
}

// Check debug log
echo "\n\nRecent debug log entries:\n";
$debug_log = '/var/www/html/wp-content/debug.log';
if (file_exists($debug_log)) {
    $lines = file($debug_log);
    $vocalmeet_lines = array_filter($lines, function($line) {
        return stripos($line, 'vocalmeet') !== false;
    });
    if (count($vocalmeet_lines) > 0) {
        echo implode('', array_slice($vocalmeet_lines, -10));
    } else {
        echo "  No VocalMeet entries in debug log\n";
    }
} else {
    echo "  Debug log file not found\n";
}
