<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Only proceed if Elementor is active
if ( ! did_action( 'elementor/loaded' ) ) {
    return;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class SphereCloud_Elementor_Widget extends Widget_Base {
    public function get_name() { return 'spherecloud_3d'; }
    public function get_title() { return __( 'SphereCloud 3D', 'spherecloud-elementor' ); }
    public function get_icon() { return 'eicon-globe'; }
    public function get_categories() { return [ 'basic' ]; }
    public function get_keywords() { return [ 'sphere', '3d', 'icon', 'cloud', 'elementor' ]; }

    protected function register_controls() {
        $this->start_controls_section('content_section', [ 'label' => __( 'Content', 'spherecloud-elementor' ) ]);

        $this->add_control('use_defaults', [
            'label' => __('Use Global Defaults','spherecloud-elementor'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => 'Yes', 'label_off' => 'No', 'return_value' => 'yes', 'default' => 'yes',
        ]);

        $repeater = new Repeater();
        $repeater->add_control('label', [ 'label' => __('Label','spherecloud-elementor'), 'type' => Controls_Manager::TEXT, 'default' => 'Item' ]);
        $repeater->add_control('icon_html', [ 'label' => __('Icon (HTML)','spherecloud-elementor'), 'type' => Controls_Manager::TEXTAREA ]);
        $repeater->add_control('link', [ 'label' => __('Link','spherecloud-elementor'), 'type' => Controls_Manager::URL ]);
        $repeater->add_control('new_tab', [ 'label' => __('Open in new tab','spherecloud-elementor'), 'type' => Controls_Manager::SWITCHER, 'default' => 'no' ]);

        $this->add_control('items', [ 'label' => __('Items','spherecloud-elementor'), 'type' => Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'default' => [ ['label'=>'J'], ['label'=>'H'], ['label'=>'U'] ], 'title_field' => '{{{ label }}}' ]);

        $this->add_control('radius', [ 'label' => __('Radius (px)','spherecloud-elementor'), 'type' => Controls_Manager::SLIDER, 'size_units' => ['px'], 'range' => ['px'=>['min'=>60,'max'=>400]], 'default' => ['size'=>150] ]);

        $this->add_control('font_size', [ 'label' => __('Font size (px)','spherecloud-elementor'), 'type' => Controls_Manager::SLIDER, 'size_units' => ['px'], 'range' => ['px'=>['min'=>10,'max'=>36]], 'default' => ['size'=>18] ]);

        $this->add_control('max_speed', [ 'label' => __('Max Speed','spherecloud-elementor'), 'type' => Controls_Manager::SELECT, 'options' => ['slow'=>'slow','normal'=>'normal','fast'=>'fast'], 'default' => 'fast' ]);

        $this->end_controls_section();

        $this->start_controls_section('style_section', [ 'label' => __('Style','spherecloud-elementor'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('text_color', [ 'label' => __('Text Color','spherecloud-elementor'), 'type' => Controls_Manager::COLOR, 'default' => '#222' ]);
        $this->add_control('hover_color', [ 'label' => __('Hover Color','spherecloud-elementor'), 'type' => Controls_Manager::COLOR, 'default' => '#000' ]);
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $use_defaults = isset($settings['use_defaults']) && $settings['use_defaults'] === 'yes';
        $global = get_option('sc_settings', array());
        $items = array();

        if ($use_defaults && !empty($global['items'])) {
            $items = $global['items'];
        } else {
            if (!empty($settings['items']) && is_array($settings['items'])) {
                foreach ($settings['items'] as $it) {
                    $items[] = array(
                        'label' => sanitize_text_field($it['label'] ?? ''),
                        'type' => (!empty($it['icon_html']) ? 'icon_html' : 'text'),
                        'value' => $it['icon_html'] ?? ($it['label'] ?? ''),
                        'link' => !empty($it['link']['url']) ? esc_url_raw($it['link']['url']) : '',
                        'newtab' => (!empty($it['new_tab']) ? 'yes' : 'no'),
                        'size' => 40,
                        'color' => ''
                    );
                }
            }
        }

        if (empty($items)) $items = array( array('label'=>'Item','type'=>'text','value'=>'Item') );

        $data_items = wp_json_encode($items);
        $uid = 'sc-sphere-' . wp_generate_password(6,false,false);
        $radius = intval( isset($settings['radius']['size']) ? $settings['radius']['size'] : (isset($global['radius']) ? $global['radius'] : 150) );
        $font_size = intval( isset($settings['font_size']['size']) ? $settings['font_size']['size'] : (isset($global['font_size']) ? $global['font_size'] : 18) );
        $max_speed = esc_attr( isset($settings['max_speed']) ? $settings['max_speed'] : (isset($global['max_speed']) ? $global['max_speed'] : 'fast') );
        $text_color = esc_attr( isset($settings['text_color']) ? $settings['text_color'] : (isset($global['text_color']) ? $global['text_color'] : '#222') );
        $hover_color = esc_attr( isset($settings['hover_color']) ? $settings['hover_color'] : (isset($global['hover_color']) ? $global['hover_color'] : '#000') );

        echo '<div class="sc-magic-sphere-wrapper">';
        echo "<div id=\"{$uid}\" class=\"sc-magic-sphere\" data-items='".esc_attr($data_items)."' data-radius=\"{$radius}\" data-fontsize=\"{$font_size}\" data-maxspeed=\"{$max_speed}\" data-textcolor=\"{$text_color}\" data-hovercolor=\"{$hover_color}\"></div>";
        echo '</div>';
    }
}

// Register widget with Elementor
add_action('elementor/widgets/register', function($widgets_manager){
    if ( class_exists('SphereCloud_Elementor_Widget') ) {
        $widgets_manager->register( new SphereCloud_Elementor_Widget() );
    }
});
