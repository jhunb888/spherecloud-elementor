<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SC_Admin_Settings {

    public static function init() {
        add_action('admin_menu', [__CLASS__, 'register_menu']);
        add_action('admin_init', [__CLASS__, 'register_settings']);
    }

    public static function register_menu() {
        add_menu_page(
            'SphereCloud Settings',
            'SphereCloud',
            'manage_options',
            'spherecloud-settings',
            [__CLASS__, 'settings_page'],
            plugins_url('../assets/images/logo.png', __FILE__),
            59
        );
    }

    public static function register_settings() {
        register_setting('spherecloud_options', 'spherecloud_settings');

        add_settings_section('sc_general', 'General Settings', null, 'spherecloud-settings');
        add_settings_field('sc_icon_source', 'Icon Source', [__CLASS__, 'field_icon_source'], 'spherecloud-settings', 'sc_general');
        add_settings_field('sc_custom_text', 'Custom Alphabet Word', [__CLASS__, 'field_custom_text'], 'spherecloud-settings', 'sc_general');
        add_settings_field('sc_enable_links', 'Enable Links?', [__CLASS__, 'field_enable_links'], 'spherecloud-settings', 'sc_general');
    }

    public static function field_icon_source() {
        $options = get_option('spherecloud_settings');
        $val = $options['icon_source'] ?? 'alphabet';
        ?>
        <select name="spherecloud_settings[icon_source]">
            <option value="alphabet" <?php selected($val, 'alphabet'); ?>>Alphabet (A–Z)</option>
            <option value="custom" <?php selected($val, 'custom'); ?>>Custom Word</option>
            <option value="elementor" <?php selected($val, 'elementor'); ?>>Elementor Icons</option>
            <option value="images" <?php selected($val, 'images'); ?>>Uploaded Images</option>
        </select>
        <?php
    }

    public static function field_custom_text() {
        $options = get_option('spherecloud_settings');
        ?>
        <input type="text" name="spherecloud_settings[custom_text]" value="<?php echo esc_attr($options['custom_text'] ?? 'JHUNPB'); ?>" />
        <p class="description">Enter a word (e.g., “JHUNPB”) to display as letters in the sphere.</p>
        <?php
    }

    public static function field_enable_links() {
        $options = get_option('spherecloud_settings');
        ?>
        <input type="checkbox" name="spherecloud_settings[enable_links]" value="1" <?php checked($options['enable_links'] ?? '', '1'); ?> />
        Enable clickable links on items
        <?php
    }

    public static function settings_page() {
        ?>
        <div class="wrap spherecloud-admin">
            <h1>
                <img src="<?php echo plugins_url('../assets/images/logo.png', __FILE__); ?>" alt="Logo" style="height:40px; vertical-align:middle; margin-right:10px;">
                SphereCloud for Elementor
            </h1>
            <p>
                <a href="https://jhunb.bestgoogleseo.com" target="_blank" class="button button-primary">
                    🔥 Need Custom SEO & Development? Contact Jhun.B
                </a>
            </p>

            <form method="post" action="options.php">
                <?php
                settings_fields('spherecloud_options');
                do_settings_sections('spherecloud-settings');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}
SC_Admin_Settings::init();
<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Admin settings page and manager
 * File kept at: includes/class-admin-settings.php
 * Uses option name: sc_settings
 */

add_action( 'admin_menu', 'sc_add_settings_page' );
add_action( 'admin_init', 'sc_register_settings' );

function sc_add_settings_page() {
    add_options_page(
        'SphereCloud Settings',
        'SphereCloud',
        'manage_options',
        'sc-settings',
        'sc_render_settings_page'
    );
}

function sc_register_settings() {
    register_setting( 'sc_settings_group', 'sc_settings', 'sc_sanitize_options' );
}

function sc_sanitize_options( $input ) {
    if ( ! is_array( $input ) ) return array();
    $out = array();
    $out['icon_source'] = sanitize_text_field( $input['icon_source'] ?? 'alphabet' );
    $out['custom_word'] = sanitize_text_field( $input['custom_word'] ?? 'JHUNPB' );
    $out['radius'] = intval( $input['radius'] ?? 150 );
    $out['font_size'] = intval( $input['font_size'] ?? 18 );
    $out['text_color'] = sanitize_text_field( $input['text_color'] ?? '#222' );
    $out['hover_color'] = sanitize_text_field( $input['hover_color'] ?? '#000' );
    $out['alphabet_style'] = sanitize_text_field( $input['alphabet_style'] ?? 'circle' );
    $out['logo_url'] = esc_url_raw( $input['logo_url'] ?? '' );
    $out['update_json_url'] = esc_url_raw( $input['update_json_url'] ?? '' );

    if ( isset( $input['items_json'] ) && is_string( $input['items_json'] ) ) {
        $decoded = json_decode( wp_unslash( $input['items_json'] ), true );
        if ( is_array( $decoded ) ) {
            $out['items'] = $decoded;
            $out['items_json'] = wp_json_encode( $decoded );
        } else {
            $prev = get_option( 'sc_settings', array() );
            $out['items'] = $prev['items'] ?? array();
            $out['items_json'] = $prev['items_json'] ?? '[]';
        }
    } else {
        $prev = get_option( 'sc_settings', array() );
        $out['items'] = $prev['items'] ?? array();
        $out['items_json'] = $prev['items_json'] ?? '[]';
    }

    return $out;
}

function sc_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( __( 'You do not have permission to access this page.' ) );
    }

    $opts = get_option( 'sc_settings', array() );

    $items_json = isset( $opts['items_json'] ) ? $opts['items_json'] : wp_json_encode( array(
        array('label'=>'J','type'=>'letter','value'=>'J','color'=>'#4285F4','link'=>'','newtab'=>'no','size'=>40,'enabled'=>1),
        array('label'=>'H','type'=>'letter','value'=>'H','color'=>'#DB4437','link'=>'','newtab'=>'no','size'=>40,'enabled'=>1),
        array('label'=>'U','type'=>'letter','value'=>'U','color'=>'#F4B400','link'=>'','newtab'=>'no','size'=>40,'enabled'=>1),
        array('label'=>'N','type'=>'letter','value'=>'N','color'=>'#0F9D58','link'=>'','newtab'=>'no','size'=>40,'enabled'=>1),
        array('label'=>'P','type'=>'letter','value'=>'P','color'=>'#A142F4','link'=>'','newtab'=>'no','size'=>40,'enabled'=>1),
        array('label'=>'B','type'=>'letter','value'=>'B','color'=>'#F05A28','link'=>'','newtab'=>'no','size'=>40,'enabled'=>1),
    ), JSON_PRETTY_PRINT );

    $logo_url = esc_url( $opts['logo_url'] ?? '' );
    $bundled_logo = SC_PLUGIN_URL . 'assets/images/logo.png';
    $logo_img = $logo_url ? $logo_url : $bundled_logo;
    $icon_source = $opts['icon_source'] ?? 'alphabet';
    $radius = intval( $opts['radius'] ?? 150 );
    $font_size = intval( $opts['font_size'] ?? 18 );
    $text_color = esc_attr( $opts['text_color'] ?? '#222' );
    $hover_color = esc_attr( $opts['hover_color'] ?? '#000' );
    ?>
    <div class="wrap">
      <h1 style="display:flex;align-items:center">
        <a href="https://bestgoogleseo.com" target="_blank" rel="noopener" style="display:inline-block">
          <img src="<?php echo esc_url( $logo_img ); ?>" alt="logo" style="height:36px;margin-right:12px;vertical-align:middle;border-radius:4px;">
        </a>
        <span>SphereCloud Settings</span>
      </h1>

      <p style="margin-top:6px">Interactive 3D Rotating Sphere for Elementor. <strong>By Jhun.B – WordPress & Full-Stack Web Developer · AI SEO Specialist</strong></p>

      <form method="post" action="options.php" id="sc-settings-form">
        <?php settings_fields('sc_settings_group'); ?>

        <h2>General</h2>
        <table class="form-table">
          <tr><th>Content Source</th>
            <td>
              <select name="sc_settings[icon_source]" id="sc-icon-source">
                <option value="alphabet" <?php selected( $icon_source, 'alphabet' ); ?>>Alphabet (A–Z / custom word)</option>
                <option value="elementor" <?php selected( $icon_source, 'elementor' ); ?>>Elementor icons (paste HTML)</option>
                <option value="images" <?php selected( $icon_source, 'images' ); ?>>Uploaded Images (paste URL list)</option>
                <option value="custom_list" <?php selected( $icon_source, 'custom_list' ); ?>>Custom List (use manager below)</option>
              </select>
            </td></tr>

          <tr class="sc-row-custom-word"><th>Custom Word</th>
            <td><input type="text" name="sc_settings[custom_word]" value="<?php echo esc_attr( $opts['custom_word'] ?? 'JHUNPB' ); ?>" class="regular-text" />
            <p class="description">Enter a custom word to use letters from (visible if 'Alphabet' or 'Custom Word' selected).</p></td></tr>

          <tr><th>Default Radius (px)</th>
            <td><input type="number" name="sc_settings[radius]" value="<?php echo esc_attr( $radius ); ?>" /></td></tr>

          <tr><th>Default Font Size (px)</th>
            <td><input type="number" name="sc_settings[font_size]" value="<?php echo esc_attr( $font_size ); ?>" /></td></tr>

          <tr><th>Text Color</th>
            <td><input type="text" name="sc_settings[text_color]" value="<?php echo esc_attr( $text_color ); ?>" class="regular-text" /></td></tr>

          <tr><th>Hover Color</th>
            <td><input type="text" name="sc_settings[hover_color]" value="<?php echo esc_attr( $hover_color ); ?>" class="regular-text" /></td></tr>

          <tr><th>Logo URL</th>
            <td><input type="text" name="sc_settings[logo_url]" value="<?php echo esc_attr( $opts['logo_url'] ?? '' ); ?>" class="regular-text" />
            <p class="description">URL used for the admin branding logo. Leave blank to use bundled logo.</p></td></tr>

          <tr><th>Update JSON URL</th>
            <td><input type="text" name="sc_settings[update_json_url]" value="<?php echo esc_attr( $opts['update_json_url'] ?? 'https://bestgooglesseo.com/jhunb-spherecloud.json' ); ?>" class="regular-text" /></td></tr>
        </table>

        <h2>Icons Manager (Custom List)</h2>
        <p>Switch Content Source to <strong>Custom List</strong> to enable the manager below. Add items, set type (letter / icon HTML / image / text), color, link, size, and enabled state.</p>

        <table id="sc-icons-table" class="widefat" style="max-width:1000px">
          <thead>
            <tr>
              <th style="width:6%">Enabled</th>
              <th style="width:12%">Type</th>
              <th>Label / Value (letter, icon HTML or image URL)</th>
              <th style="width:12%">Color</th>
              <th style="width:14%">Link (optional)</th>
              <th style="width:8%">New Tab</th>
              <th style="width:8%">Size (px)</th>
              <th style="width:6%">&nbsp;</th>
            </tr>
          </thead>
          <tbody id="sc-icons-body"></tbody>
        </table>

        <p><button id="sc-add-item" class="button">+ Add Item</button></p>

        <h3>Raw JSON (advanced)</h3>
        <textarea name="sc_settings[items_json]" id="sc-items-json" rows="10" cols="100" class="large-text code"><?php echo esc_textarea( $items_json ); ?></textarea>

        <?php submit_button(); ?>
      </form>

      <hr/>
      <div style="border-left:4px solid #2ea2cc;padding:10px;background:#f9f9f9">
        <strong>Need Help with SEO, AI, or WordPress Development?</strong><br/>
        Powered by <a href="https://bestgoogleseo.com" target="_blank">BestGoogleSEO.com</a><br/>
        <strong>By <strong>Jhun.B</strong></strong> – WordPress & Full-Stack Web Developer · AI SEO Specialist
      </div>
    </div>

    <style>
      /* small admin styles */
      #sc-icons-table .sc-row input[type="text"]{ width:100%; }
      #sc-icons-table .sc-row select{ width:100%; }
    </style>

    <script>
    (function(){
      function createRow(item, idx){
        item = item || {enabled:1,type:'letter',label:'',value:'',color:'',link:'',newtab:'no',size:40};
        var tr = document.createElement('tr');
        tr.className = 'sc-row';
        tr.dataset.index = idx;
        tr.innerHTML = '\
          <td><input type="checkbox" class="sc-enabled" '+(item.enabled ? 'checked' : '')+' /></td>\
          <td>\
            <select class="sc-type">\
              <option value="letter">Letter</option>\
              <option value="icon_html">Icon HTML (paste SVG)</option>\
              <option value="image">Image URL</option>\
              <option value="text">Plain text</option>\
            </select>\
          </td>\
          <td><input class="sc-value" type="text" value="'+(item.value ? item.value.replace(/"/g,"&quot;") : '')+'" /></td>\
          <td><input class="sc-color" type="text" value="'+(item.color ? item.color : '')+'" placeholder="#hex or css color" /></td>\
          <td><input class="sc-link" type="text" value="'+(item.link ? item.link.replace(/"/g,"&quot;") : '')+'" placeholder="https://example.com" /></td>\
          <td style="text-align:center"><input class="sc-newtab" type="checkbox" '+(item.newtab==='yes' ? 'checked' : '')+' /></td>\
          <td><input class="sc-size" type="number" value="'+(item.size ? item.size : 40)+'" style="width:72px" /></td>\
          <td><button class="button sc-delete">Delete</button></td>';
        setTimeout(function(){ tr.querySelector('.sc-type').value = item.type || 'letter'; },1);
        return tr;
      }

      function populateTable(){
        var body = document.getElementById('sc-icons-body');
        body.innerHTML = '';
        var txt = document.getElementById('sc-items-json').value || '[]';
        try { var arr = JSON.parse(txt); } catch(e){ arr = []; }
        arr.forEach(function(it,i){ body.appendChild(createRow(it,i)); });
      }

      function collectToJson(){
        var body = document.getElementById('sc-icons-body');
        var rows = body.querySelectorAll('.sc-row');
        var out = [];
        rows.forEach(function(r){
          var item = {};
          item.enabled = r.querySelector('.sc-enabled').checked ? 1 : 0;
          item.type = r.querySelector('.sc-type').value;
          item.value = r.querySelector('.sc-value').value;
          item.label = item.value;
          item.color = r.querySelector('.sc-color').value;
          item.link = r.querySelector('.sc-link').value;
          item.newtab = r.querySelector('.sc-newtab').checked ? 'yes' : 'no';
          item.size = parseInt(r.querySelector('.sc-size').value) || 40;
          out.push(item);
        });
        document.getElementById('sc-items-json').value = JSON.stringify(out, null, 2);
      }

      document.addEventListener('DOMContentLoaded', function(){
        populateTable();

        document.getElementById('sc-add-item').addEventListener('click', function(e){
          e.preventDefault();
          var body = document.getElementById('sc-icons-body');
          body.appendChild(createRow(null, body.children.length));
        });

        document.getElementById('sc-icons-body').addEventListener('click', function(e){
          if (e.target && e.target.classList.contains('sc-delete')) {
            e.preventDefault();
            var tr = e.target.closest('tr');
            tr.parentNode.removeChild(tr);
          }
        });

        document.getElementById('sc-settings-form').addEventListener('submit', function(e){
          collectToJson();
        });

        var srcSelect = document.getElementById('sc-icon-source');
        function toggleCustomRow(){
          var val = srcSelect.value;
          var nodes = document.querySelectorAll('.sc-row-custom-word');
          nodes.forEach(function(n){ n.style.display = (val==='custom') ? '' : 'none'; });
          var manager = document.getElementById('sc-icons-table');
          if ( manager ) manager.style.display = (val==='custom_list') ? '' : 'none';
          var itemsJson = document.getElementById('sc-items-json');
          if (itemsJson) itemsJson.style.display = (val==='custom_list') ? '' : 'none';
        }
        srcSelect.addEventListener('change', toggleCustomRow);
        toggleCustomRow();
      });
    })();
    </script>
