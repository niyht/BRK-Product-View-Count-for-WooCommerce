<?php
/*
Plugin Name: BRK Product View Count for WooCommerce
Plugin URI: https://brksoft.com
Description: BRK Product View Count for WooCommerce displays actual or manual sales view of products to your customers on the product page.
Version: 1.0.2
Author: Brksoft
Author URI: https://brksoft.com/
Text Domain: brk-product-view-count-for-woocommerce
Domain Path: /languages/
Requires at least: 4.0
Tested up to: 6.7
Requires Plugins: woocommerce
WC requires at least: 3.0
WC tested up to: 9.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
*/

defined('ABSPATH') || exit;

// WooCommerce compatibility
add_action('before_woocommerce_init', function () {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});

function brk_product_view_languages() {
	load_plugin_textdomain( 'brk-product-view-count-for-woocommerce', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'brk_product_view_languages' );

function brkpvc_enque_styles() {
    // Enqueue the CSS file
    wp_enqueue_style('brkpvc-view-count-css', plugin_dir_url(__FILE__) . '/assets/brk-view-count.css', array(), '1.0.0', 'all');

}
add_action( 'wp_enqueue_scripts', 'brkpvc_enque_styles', 9 );

function brkpvc_add_meta_box() {
    add_meta_box( 
        'metaboxBrkpvcID',
        'Product View Count',
        'brkpvc_callback',
        'product',
        'normal',
        'low'
    );
}
add_action( 'add_meta_boxes', 'brkpvc_add_meta_box' );

function brkpvc_callback($post) {

    wp_nonce_field('brkpvc_save_meta', 'brkpvc_nonce'); 

    $type_value = get_post_meta( $post->ID, 'brkpvc_select_type_meta', true );
    $visibility_value = get_post_meta( $post->ID, 'brkpvc_select_visibility_meta', true );
    $min_value = get_post_meta( $post->ID, 'brkpvc_input_min_meta', true );
    $max_value = get_post_meta( $post->ID, 'brkpvc_input_max_meta', true );
    $time_value = get_post_meta( $post->ID, 'brkpvc_select_time_meta', true );

    ?>

    <label for="brkpvc_select_type"><?php esc_html_e( 'Select Type:', 'brk-product-view-count-for-woocommerce' ) ; ?></label>
    <select name="brkpvc_select_type" id="brkpvc_select_type">
        <option value="real" <?php echo selected( $type_value, 'real' ) ?> ><?php esc_html_e( 'Real', 'brk-product-view-count-for-woocommerce' ) ; ?></option>
        <option value="custom" <?php echo selected( $type_value, 'custom' ) ?> ><?php esc_html_e( 'Custom', 'brk-product-view-count-for-woocommerce' ) ; ?></option>
    </select>

    <br><br>

    <label for="brkpvc_select_visibility"><?php esc_html_e( 'Select Type:', 'brk-product-view-count-for-woocommerce' ) ; ?></label>
    <select name="brkpvc_select_visibility" id="brkpvc_select_visibility">
        <option value="hide" <?php echo selected( $visibility_value, 'hide' ) ?>  ><?php esc_html_e( 'Hide', 'brk-product-view-count-for-woocommerce' ) ; ?></option>
        <option value="show" <?php echo selected( $visibility_value, 'show' ) ?>  ><?php esc_html_e( 'Show', 'brk-product-view-count-for-woocommerce' ) ; ?></option>
    </select>

    <br><br>

    <label for="brkpvc_select_time"><?php esc_html_e( 'Select Count Type:', 'brk-product-view-count-for-woocommerce' ) ; ?></label>
    <select name="brkpvc_select_time" id="brkpvc_select_time">
        <option value="day" <?php echo selected( $time_value, 'day' ) ?>  ><?php esc_html_e( 'Total number of views', 'brk-product-view-count-for-woocommerce' ) ; ?></option>
        <option value="now" <?php echo selected( $time_value, 'now' ) ?>  ><?php esc_html_e( 'Number of views per user', 'brk-product-view-count-for-woocommerce' ) ; ?></option>
    </select>

    <br><br>

    <label for="brkpvc_input_min"><?php esc_html_e( 'Min Number:', 'brk-product-view-count-for-woocommerce' ) ; ?></label>
    <input type="number" name="brkpvc_input_min" id="brkpvc_input_min" value="<?php echo esc_attr( $min_value );  ?>">

    <br><br>

    <label for="brkpvc_input_max"><?php esc_html_e( 'Max Number:', 'brk-product-view-count-for-woocommerce' ) ; ?></label>
    <input type="number" name="brkpvc_input_max" id="brkpvc_input_max" value="<?php echo esc_attr($max_value) ?>">

    <?php
}

function brkpvc_callback_save($post_id) {

    // Safety checks
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!isset($_POST['brkpvc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['brkpvc_nonce'])), 'brkpvc_save_meta')) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if(isset($_POST['brkpvc_select_type'])) {
        update_post_meta( $post_id, 'brkpvc_select_type_meta', sanitize_text_field(wp_unslash( $_POST['brkpvc_select_type'] )  )  );
    }
    if(isset($_POST['brkpvc_select_visibility'])) {
        update_post_meta( $post_id, 'brkpvc_select_visibility_meta', sanitize_text_field(wp_unslash($_POST['brkpvc_select_visibility'])) );
    }
    if(isset($_POST['brkpvc_input_min'])) {
        update_post_meta( $post_id, 'brkpvc_input_min_meta', sanitize_text_field(wp_unslash($_POST['brkpvc_input_min'])) );
    }
    if(isset($_POST['brkpvc_input_max'])) {
        update_post_meta( $post_id, 'brkpvc_input_max_meta', sanitize_text_field(wp_unslash($_POST['brkpvc_input_max'])) );
    }
    if(isset($_POST['brkpvc_select_time'])) {
        update_post_meta( $post_id, 'brkpvc_select_time_meta', sanitize_text_field(wp_unslash($_POST['brkpvc_select_time'])) );
    }

    delete_transient('brkpvc_custom_' . $post_id);

}
add_action('save_post', 'brkpvc_callback_save');

function brkpvc_display_cookie() {
    global $post;
    $type_value = get_post_meta( $post->ID, 'brkpvc_select_type_meta', true );
    $visibility_value = get_post_meta( $post->ID, 'brkpvc_select_visibility_meta', true );
    $time_value = get_post_meta( $post->ID, 'brkpvc_select_time_meta', true );

    if($type_value === 'real') {

        $cookie_key = 'brkpvc_' . $post->ID;
        $cookie_count = get_post_meta( $post->ID, 'brkpvc_cookie_meta', true ) ?: 0;
        $trasient_cookie_key = 'brkpvc_' . $post->ID;
        $trasient_cookie_count = get_transient( $trasient_cookie_key );

        if($trasient_cookie_count === false) {
            $cookie_count = 0;
            // after updating the number, we'll save it again
            update_post_meta( $post->ID, 'brkpvc_cookie_meta', $cookie_count);

            set_transient($trasient_cookie_key, $cookie_count, 5); 
        }

        if(isset($_COOKIE[$cookie_key]) === false) {
            $cookie_count++;
            update_post_meta( $post->ID, 'brkpvc_cookie_meta', $cookie_count);

            // Create cookie
            wc_setcookie( 'brkpvc_' . $post->ID, $cookie_count, time() + 5 );
        }
    }
}
add_action( 'wp', 'brkpvc_display_cookie');

function brkpvc_load_dashicons_front_end() {
    wp_enqueue_style('dashicons');
}
add_action('wp_enqueue_scripts', 'brkpvc_load_dashicons_front_end', 10);

function brkpvc_display() {
    global $post;
    $type_value = get_post_meta( $post->ID, 'brkpvc_select_type_meta', true );
    $visibility_value = get_post_meta( $post->ID, 'brkpvc_select_visibility_meta', true );
    $time_value = get_post_meta( $post->ID, 'brkpvc_select_time_meta', true );

    if($type_value === 'real') {

        $trasient_key = 'brkpvc_' . $post->ID;
        $trasient_count = get_transient( $trasient_key );
    
        if($trasient_count === false) {
            $trasient_count = 0;
            $cookie_count = 0;
            set_transient( $trasient_key, $trasient_count, 86400 );
        } 
    
        $trasient_count++;
        set_transient($trasient_key, $trasient_count, 86400); 

        $cookie_count = get_post_meta( $post->ID, 'brkpvc_cookie_meta', true ) ?: 0;

        if($visibility_value === "show") {
            if($time_value === "day") {
                echo '<span class="dashicons dashicons-visibility" id="brkpvc-eye-icon"></span> ' . esc_html( $trasient_count . " people viewed this product today"  ) ;
            } else {
                echo '<span class="dashicons dashicons-visibility" id="brkpvc-eye-icon"></span> ' . esc_html( $cookie_count  . " people are viewing this right now" ) ;
            }
        }
    }
}
add_action( 'woocommerce_before_add_to_cart_form', 'brkpvc_display');

function brkpvc_display_custom() {
    global $post;

    $type_value = get_post_meta( $post->ID, 'brkpvc_select_type_meta', true );
    $visibility_value = get_post_meta( $post->ID, 'brkpvc_select_visibility_meta', true );
    $min_value = get_post_meta( $post->ID, 'brkpvc_input_min_meta', true );
    $max_value = get_post_meta( $post->ID, 'brkpvc_input_max_meta', true );

    $trasient_key = 'brkpvc_custom_' . $post->ID;
    $trasient_count = get_transient( $trasient_key );

    if($type_value === 'custom') {
        if($trasient_count === false ) {
            $trasient_count = wp_rand($min_value, $max_value);
            set_transient( $trasient_key, $trasient_count, 86400 );
        }

        if($visibility_value === "show") {
            echo '<span class="dashicons dashicons-visibility" id="brkpvc-eye-icon"></span> ' . esc_html( $trasient_count . " people viewed this product today" ) ;
        }
    }
}
add_action( 'woocommerce_before_add_to_cart_form', 'brkpvc_display_custom' );