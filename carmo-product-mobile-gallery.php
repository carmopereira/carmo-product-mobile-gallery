<?php
/**
 * Plugin Name: Carmo Product Mobile Gallery
 * Description: Adds a dedicated mobile-only image gallery field to WooCommerce products.
 * Author: carmopereira
 * Author URI: https://carmo.pt
 * Version:           1.0.3
 * Text Domain: carmo-product-mobile-gallery
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action('plugins_loaded', function () {
    if (!class_exists('WooCommerce')) {
        return;
    }

    add_filter('woocommerce_product_data_tabs', function (array $tabs): array {
        $tabs['mobile_gallery'] = [
            'label'  => __('Galeria Mobile', 'carmo-product-mobile-gallery'),
            'target' => 'mobile_gallery_data',
            'class'  => [],
        ];
        return $tabs;
    });

    add_action('woocommerce_product_data_panels', function () {
        global $post;
        $ids = get_post_meta($post->ID, '_mobile_gallery_ids', true);
        if (!is_array($ids)) {
            $ids = [];
        }
        ?>
        <div id="mobile_gallery_data" class="panel woocommerce_options_panel">
            <div class="options_group mobile-gallery-wrap">
                <p class="form-field">
                    <label><?php esc_html_e('Imagens Mobile', 'carmo-product-mobile-gallery'); ?></label>
                    <span class="mobile-gallery-field">
                        <input
                            type="hidden"
                            id="mobile_gallery_ids"
                            name="mobile_gallery_ids"
                            value="<?php echo esc_attr(implode(',', array_filter($ids))); ?>"
                        />
                        <ul id="mobile-gallery-list" class="mobile-gallery-list">
                            <?php foreach ($ids as $image_id) :
                                $thumb = wp_get_attachment_thumb_url((int) $image_id);
                                if (!$thumb) continue; ?>
                                <li data-id="<?php echo esc_attr($image_id); ?>">
                                    <img src="<?php echo esc_url($thumb); ?>" alt="" />
                                    <button type="button" class="mobile-gallery-remove" title="<?php esc_attr_e('Remover', 'carmo-product-mobile-gallery'); ?>">
                                        <span class="dashicons dashicons-no-alt"></span>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="button mobile-gallery-add">
                            <?php esc_html_e('Adicionar imagens', 'carmo-product-mobile-gallery'); ?>
                        </button>
                        <button type="button" class="button mobile-gallery-clear" style="<?php echo empty($ids) ? 'display:none' : ''; ?>">
                            <?php esc_html_e('Limpar galeria', 'carmo-product-mobile-gallery'); ?>
                        </button>
                    </span>
                </p>
                <p class="description" style="padding-left:162px;">
                    <?php esc_html_e('Estas imagens serão usadas como galeria exclusiva para dispositivos móveis.', 'carmo-product-mobile-gallery'); ?>
                </p>
            </div>
        </div>
        <?php
    });

    add_action('woocommerce_process_product_meta', function (int $post_id) {
        $raw = isset($_POST['mobile_gallery_ids']) ? sanitize_text_field(wp_unslash($_POST['mobile_gallery_ids'])) : '';
        $ids = array_values(array_filter(array_map('intval', explode(',', $raw))));
        update_post_meta($post_id, '_mobile_gallery_ids', $ids);
    });

    add_action('admin_enqueue_scripts', function (string $hook) {
        global $post;

        if (!in_array($hook, ['post.php', 'post-new.php'], true)) {
            return;
        }
        if (!$post || get_post_type($post->ID) !== 'product') {
            return;
        }

        wp_enqueue_media();

        $asset_file = plugin_dir_path(__FILE__) . 'build/index.asset.php';
        $asset      = file_exists($asset_file) ? require $asset_file : ['dependencies' => [], 'version' => '1.0.0'];

        wp_enqueue_script(
            'carmo-product-mobile-gallery',
            plugins_url('build/index.js', __FILE__),
            array_merge($asset['dependencies'], ['jquery', 'media-editor']),
            $asset['version'],
            true
        );

        $css_file = plugin_dir_path(__FILE__) . 'build/index.css';
        if (file_exists($css_file)) {
            wp_enqueue_style(
                'carmo-product-mobile-gallery-style',
                plugins_url('build/index.css', __FILE__),
                ['woocommerce_admin_styles'],
                $asset['version']
            );
        }
    });
});
