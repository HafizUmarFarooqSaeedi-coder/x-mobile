<?php
if (!defined('ABSPATH'))
    exit;

class Shop_X_Ajax_Handlers
{
    public static function init()
    {
        // Repair Job Handlers
        add_action('wp_ajax_save_repair_job', array(__CLASS__, 'save_repair_job'));

        // POS Sales Handlers
        add_action('wp_ajax_process_sale', array(__CLASS__, 'process_sale'));
    }

    public static function save_repair_job()
    {
        check_ajax_referer('shop_x_nonce', 'nonce');

        global $wpdb;
        $customer = sanitize_text_field($_POST['customer']);
        $model = sanitize_text_field($_POST['model']);
        $fault = sanitize_textarea_field($_POST['fault']);
        $est_cost = floatval($_POST['cost']);
        $advance = floatval($_POST['advance']);
        $technician = sanitize_text_field($_POST['technician']);
        $status = sanitize_text_field($_POST['status']);

        $wpdb->insert(
            $wpdb->prefix . 'x_repairs',
            array(
            'customer_name' => $customer,
            'phone_model' => $model,
            'fault' => $fault,
            'est_cost' => $est_cost,
            'advance' => $advance,
            'technician' => $technician,
            'status' => $status,
        )
        );

        wp_send_json_success('Repair job saved successfully!');
    }

    public static function process_sale()
    {
        check_ajax_referer('shop_x_nonce', 'nonce');

        global $wpdb;
        $customer = sanitize_text_field($_POST['customer']);
        $total = floatval($_POST['total']);
        $discount = floatval($_POST['discount']);
        $tax = floatval($_POST['tax']);
        $net = $total - $discount + $tax;

        $wpdb->insert(
            $wpdb->prefix . 'x_sales',
            array(
            'customer_name' => $customer,
            'total_amount' => $total,
            'discount' => $discount,
            'tax' => $tax,
            'net_amount' => $net,
        )
        );

        $sale_id = $wpdb->insert_id;

        // Simulating generating logic or using wp_generate_attachment_metadata for PDFs could go here

        wp_send_json_success(array(
            'message' => 'Sale processed successfully! PDF Invoice will be generated.',
            'sale_id' => $sale_id
        ));
    }
}

Shop_X_Ajax_Handlers::init();
