<?php
/**
 * Plugin Name:       EveryComment
 * Plugin URI:        https://everycomment.site/widget
 * Description:       Adds the EveryComment comment widget to your posts. One setting, no API keys. Replaces or complements native comments.
 * Version:           1.0.0
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            EveryComment
 * Author URI:        https://everycomment.site
 * License:           GPL-2.0-or-later
 * Text Domain:       everycomment
 */

if (!defined('ABSPATH')) {
    exit;
}

define('EVERYCOMMENT_VERSION', '1.0.0');
define('EVERYCOMMENT_OPTION', 'everycomment_settings');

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
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('EveryComment 댓글 위젯', 'everycomment'); ?></h1>
        <p>
            <?php esc_html_e('스크립트를 직접 붙여넣지 않아도 됩니다. 아래에서 스타일만 고르면 글마다 댓글 위젯이 자동으로 붙습니다.', 'everycomment'); ?>
        </p>
        <form method="post" action="options.php">
            <?php settings_fields('everycomment'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><?php esc_html_e('사용', 'everycomment'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[enabled]" value="1" <?php checked(1, (int) $settings['enabled']); ?> />
                            <?php esc_html_e('글에 댓글 위젯 표시', 'everycomment'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('위젯 스타일', 'everycomment'); ?></th>
                    <td>
                        <select name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[style]">
                            <?php foreach (everycomment_allowed_styles() as $style) : ?>
                                <option value="<?php echo esc_attr($style); ?>" <?php selected($settings['style'], $style); ?>>
                                    <?php echo esc_html($style); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">
                            <?php esc_html_e('사이트 배경과 가장 비슷한 것을 고르세요. 미리보기는 everycomment.site/widget 에서 볼 수 있습니다.', 'everycomment'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('표시 방식', 'everycomment'); ?></th>
                    <td>
                        <select name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[mode]">
                            <option value="full" <?php selected($settings['mode'], 'full'); ?>><?php esc_html_e('전체 댓글 (Disqus 대체)', 'everycomment'); ?></option>
                            <option value="preview" <?php selected($settings['mode'], 'preview'); ?>><?php esc_html_e('컴팩트 미리보기 (2개 + 더 보기)', 'everycomment'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('위치', 'everycomment'); ?></th>
                    <td>
                        <select name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[position]">
                            <option value="below" <?php selected($settings['position'], 'below'); ?>><?php esc_html_e('본문 아래', 'everycomment'); ?></option>
                            <option value="above" <?php selected($settings['position'], 'above'); ?>><?php esc_html_e('본문 위', 'everycomment'); ?></option>
                            <option value="shortcode" <?php selected($settings['position'], 'shortcode'); ?>><?php esc_html_e('직접 배치 ([everycomment] 숏코드)', 'everycomment'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('글 종류', 'everycomment'); ?></th>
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
                    <th scope="row"><?php esc_html_e('강조 색', 'everycomment'); ?></th>
                    <td>
                        <input type="text" class="regular-text" name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[accent]"
                               value="<?php echo esc_attr($settings['accent']); ?>" placeholder="#155EEF" />
                        <p class="description"><?php esc_html_e('비워 두면 위젯 스타일 기본색을 씁니다. #RRGGBB 형식.', 'everycomment'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('브랜드 표시 제거', 'everycomment'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="<?php echo esc_attr(EVERYCOMMENT_OPTION); ?>[hide_brand]" value="1" <?php checked(1, (int) $settings['hide_brand']); ?> />
                            <?php esc_html_e('위젯 아래 "댓글 EveryComment" 링크를 숨깁니다', 'everycomment'); ?>
                        </label>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <hr />
        <h2><?php esc_html_e('설치 확인', 'everycomment'); ?></h2>
        <p>
            <?php esc_html_e('설정을 저장한 뒤 아무 글 하나를 열고, 주소를 복사해 아래에서 확인하세요.', 'everycomment'); ?>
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
    $links[] = '<a href="' . esc_url($url) . '">' . esc_html__('설정', 'everycomment') . '</a>';
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'everycomment_action_links');
