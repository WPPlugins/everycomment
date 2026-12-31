<?php
/**
 * Plugin Name:       EveryComment
 * Plugin URI:        https://everycomment.site/widget
 * Description:       Adds the EveryComment comment widget to your posts. One setting, no API keys. Replaces or complements native comments.
 * Version:           1.1.0
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            EveryComment
 * Author URI:        https://everycomment.site
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       everycomment
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('EVERYCOMMENT_VERSION', '1.1.0');
define('EVERYCOMMENT_OPTION', 'everycomment_settings');

/**
 * Load translations.
 */
function everycomment_load_textdomain()
{
    load_plugin_textdomain('everycomment', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('init', 'everycomment_load_textdomain');

/**
 * Default settings. Kept in one array so a single option row is all we store.
 */
function everycomment_defaults()
{
    return array(
        'enabled'      => 1,
        'style'        => 'live',
        'mode'         => 'full',
        'position'     => 'below',   // below | above | shortcode
        'hide_brand'   => 1,
        'post_types'   => array('post'),
        'accent'       => '',
        'brand_text'   => '',
    );
}

function everycomment_get_settings()
{
    $saved = get_option(EVERYCOMMENT_OPTION, array());
    if (!is_array($saved)) {
        $saved = array();
    }
    $settings = wp_parse_args($saved, everycomment_defaults());
    if (!is_array($settings['post_types'])) {
        $settings['post_types'] = array('post');
    }
    return $settings;
}

function everycomment_allowed_styles()
{
    return array('live', 'ink', 'newsroom', 'midnight', 'cobalt', 'forest');
}

/**
 * Human-readable style names for the settings screen.
 */
function everycomment_style_labels()
{
    return array(
        'live'     => __('Live Margin', 'everycomment'),
        'ink'      => __('Ink', 'everycomment'),
        'newsroom' => __('Newsroom', 'everycomment'),
        'midnight' => __('Midnight', 'everycomment'),
        'cobalt'   => __('Cobalt', 'everycomment'),
        'forest'   => __('Forest', 'everycomment'),
    );
}

/**
 * The site locale in the BCP 47 shape the widget loader understands (ko_KR -> ko-KR).
 */
function everycomment_widget_locale()
{
    $locale = get_locale();
    if (!$locale) {
        return '';
    }
    return str_replace('_', '-', $locale);
}

/**
 * Build the loader tag. Escaped here so both the hook and the shortcode share it.
 */
function everycomment_script_tag()
{
    $settings = everycomment_get_settings();
    $style = in_array($settings['style'], everycomment_allowed_styles(), true) ? $settings['style'] : 'live';
    $mode = $settings['mode'] === 'preview' ? 'preview' : 'full';

    $attrs = array(
        'async'          => 'async',
        'src'            => 'https://everycomment.site/ec-widget.js',
        'data-ec-style'  => $style,
        'data-ec-mode'   => $mode,
    );
    $locale = everycomment_widget_locale();
    if ($locale !== '') {
        $attrs['data-ec-locale'] = $locale;
    }
    if (!empty($settings['hide_brand'])) {
        $attrs['data-ec-hide-brand'] = '1';
    }
    if (!empty($settings['accent']) && preg_match('/^#[0-9a-fA-F]{6}$/', $settings['accent'])) {
        $attrs['data-ec-accent'] = $settings['accent'];
    }

    $out = '<div class="everycomment-widget">';
    $out .= '<script';
    foreach ($attrs as $name => $value) {
        $out .= ' ' . $name . '="' . esc_attr($value) . '"';
    }
    $out .= '></script>';
    $out .= '</div>';
    return $out;
}

/**
 * Print the widget after (or before) the post content on singular views.
 */
function everycomment_render_widget($content)
{
    if (!is_singular() || is_feed() || is_admin()) {
        return $content;
    }
    $settings = everycomment_get_settings();
    if (empty($settings['enabled'])) {
        return $content;
    }
    $type = get_post_type();
    if (!in_array($type, $settings['post_types'], true)) {
        return $content;
    }
    if ($settings['position'] === 'shortcode') {
        return $content;
    }

    $widget = everycomment_script_tag();
    if ($settings['position'] === 'above') {
        return $widget . $content;
    }
    return $content . $widget;
}
add_filter('the_content', 'everycomment_render_widget', 20);

/**
 * [everycomment] shortcode for manual placement in any builder.
 */
function everycomment_shortcode($atts)
{
    return everycomment_script_tag();
}
add_shortcode('everycomment', 'everycomment_shortcode');

/**
 * Settings screen.
 */
function everycomment_admin_menu()
{
    add_options_page(
        __('EveryComment', 'everycomment'),
        __('EveryComment', 'everycomment'),
        'manage_options',
        'everycomment',
        'everycomment_settings_page'
    );
}
add_action('admin_menu', 'everycomment_admin_menu');

function everycomment_register_settings()
{
    register_setting('everycomment', EVERYCOMMENT_OPTION, array(
        'type'              => 'array',
        'sanitize_callback' => 'everycomment_sanitize_settings',
        'default'           => everycomment_defaults(),
    ));
}
add_action('admin_init', 'everycomment_register_settings');

function everycomment_sanitize_settings($input)
{
    $defaults = everycomment_defaults();
    $out = array();

    $out['enabled'] = empty($input['enabled']) ? 0 : 1;

    $style = isset($input['style']) ? sanitize_text_field($input['style']) : $defaults['style'];
    $out['style'] = in_array($style, everycomment_allowed_styles(), true) ? $style : $defaults['style'];

    $mode = isset($input['mode']) ? sanitize_text_field($input['mode']) : $defaults['mode'];
    $out['mode'] = $mode === 'preview' ? 'preview' : 'full';

    $position = isset($input['position']) ? sanitize_text_field($input['position']) : $defaults['position'];
    $out['position'] = in_array($position, array('below', 'above', 'shortcode'), true) ? $position : $defaults['position'];

    $out['hide_brand'] = empty($input['hide_brand']) ? 0 : 1;

    $types = isset($input['post_types']) && is_array($input['post_types']) ? $input['post_types'] : array('post');
    $public_types = get_post_types(array('public' => true));
    $clean = array();
    foreach ($types as $type) {
        $type = sanitize_key($type);
        if (isset($public_types[$type])) {
            $clean[] = $type;
        }
    }
    $out['post_types'] = $clean ? $clean : array('post');

    $accent = isset($input['accent']) ? trim(sanitize_text_field($input['accent'])) : '';
    $out['accent'] = preg_match('/^#[0-9a-fA-F]{6}$/', $accent) ? $accent : '';

    $out['brand_text'] = isset($input['brand_text']) ? sanitize_text_field($input['brand_text']) : '';

    return $out;
}

function everycomment_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $settings = everycomment_get_settings();
    $public_types = get_post_types(array('public' => true), 'objects');
    $style_labels = everycomment_style_labels();
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('EveryComment Comment Widget', 'everycomment'); ?></h1>
        <p>
            <?php esc_html_e('No need to paste a script. Pick a style below and the comment widget is added to each post automatically.', 'everycomment'); ?>
        </p>
        <form method="post" action="options.php">
            <?php settings_fields('everycomment'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><?php esc_html_e('Enable', 'everycomment'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[enabled]" value="1" <?php checked(1, (int) $settings['enabled']); ?> />
                            <?php esc_html_e('Show the comment widget on posts', 'everycomment'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Widget style', 'everycomment'); ?></th>
                    <td>
                        <select name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[style]">
                            <?php foreach (everycomment_allowed_styles() as $style) : ?>
                                <option value="<?php echo esc_attr($style); ?>" <?php selected($settings['style'], $style); ?>>
                                    <?php echo esc_html(isset($style_labels[$style]) ? $style_labels[$style] : $style); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">
                            <?php esc_html_e('Pick the style that best matches your site background. Preview every style at everycomment.site/widget.', 'everycomment'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Display mode', 'everycomment'); ?></th>
                    <td>
                        <select name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[mode]">
                            <option value="full" <?php selected($settings['mode'], 'full'); ?>><?php esc_html_e('Full thread (Disqus alternative)', 'everycomment'); ?></option>
                            <option value="preview" <?php selected($settings['mode'], 'preview'); ?>><?php esc_html_e('Compact preview (2 comments + more)', 'everycomment'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Position', 'everycomment'); ?></th>
                    <td>
                        <select name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[position]">
                            <option value="below" <?php selected($settings['position'], 'below'); ?>><?php esc_html_e('Below content', 'everycomment'); ?></option>
                            <option value="above" <?php selected($settings['position'], 'above'); ?>><?php esc_html_e('Above content', 'everycomment'); ?></option>
                            <option value="shortcode" <?php selected($settings['position'], 'shortcode'); ?>><?php esc_html_e('Manual placement ([everycomment] shortcode)', 'everycomment'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Post types', 'everycomment'); ?></th>
                    <td>
                        <?php foreach ($public_types as $type) : ?>
                            <label style="display:block;margin-bottom:4px;">
                                <input type="checkbox"
                                       name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[post_types][]"
                                       value="<?php echo esc_attr($type->name); ?>"
                                       <?php checked(in_array($type->name, $settings['post_types'], true)); ?> />
                                <?php echo esc_html($type->labels->singular_name); ?>
                            </label>
                        <?php endforeach; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Accent color', 'everycomment'); ?></th>
                    <td>
                        <input type="text" class="regular-text" name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[accent]"
                               value="<?php echo esc_attr($settings['accent']); ?>" placeholder="#155EEF" />
                        <p class="description"><?php esc_html_e('Leave empty to use the style\'s default color. Use the #RRGGBB format.', 'everycomment'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Hide branding', 'everycomment'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[hide_brand]" value="1" <?php checked(1, (int) $settings['hide_brand']); ?> />
                            <?php esc_html_e('Hide the "Comments by EveryComment" link below the widget', 'everycomment'); ?>
                        </label>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <hr />
        <h2><?php esc_html_e('Check your installation', 'everycomment'); ?></h2>
        <p>
            <?php esc_html_e('Save your settings, open any post and copy its URL to check below.', 'everycomment'); ?>
            <a href="https://everycomment.site/widget" target="_blank" rel="noopener">everycomment.site/widget</a>
        </p>
    </div>
    <?php
}

/**
 * A settings shortcut on the plugin row.
 */
function everycomment_action_links($links)
{
    $url = admin_url('options-general.php?page=everycomment');
    $links[] = '<a href="' . esc_url($url) . '">' . esc_html__('Settings', 'everycomment') . '</a>';
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'everycomment_action_links');
