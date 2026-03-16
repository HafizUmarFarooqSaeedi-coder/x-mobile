<?php
if (!defined('ABSPATH'))
    exit;

class Shop_X_DB_Setup
{
    public static function activate()
    {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

        // 1. Inventory Table
        $sql1 = "CREATE TABLE {$wpdb->prefix}x_inventory (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            item_type varchar(50) NOT NULL,
            name varchar(255) NOT NULL,
            imei_1 varchar(50) DEFAULT '' NOT NULL,
            imei_2 varchar(50) DEFAULT '' NOT NULL,
            stock int(11) DEFAULT 0 NOT NULL,
            price decimal(10,2) DEFAULT 0.00 NOT NULL,
            buy_price decimal(10,2) DEFAULT 0.00 NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        dbDelta($sql1);

        // 2. Repairs Table
        $sql2 = "CREATE TABLE {$wpdb->prefix}x_repairs (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            customer_name varchar(255) NOT NULL,
            phone_model varchar(100) NOT NULL,
            fault text NOT NULL,
            est_cost decimal(10,2) DEFAULT 0.00 NOT NULL,
            advance decimal(10,2) DEFAULT 0.00 NOT NULL,
            technician varchar(100) NOT NULL,
            status varchar(50) DEFAULT 'Received' NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        dbDelta($sql2);

        // 3. Sales Table
        $sql3 = "CREATE TABLE {$wpdb->prefix}x_sales (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            customer_name varchar(255) NOT NULL,
            total_amount decimal(10,2) NOT NULL,
            discount decimal(10,2) DEFAULT 0.00 NOT NULL,
            tax decimal(10,2) DEFAULT 0.00 NOT NULL,
            net_amount decimal(10,2) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        dbDelta($sql3);

        // 4. Ledgers Table
        $sql4 = "CREATE TABLE {$wpdb->prefix}x_ledgers (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            party_name varchar(255) NOT NULL,
            party_type varchar(50) NOT NULL,
            credit decimal(10,2) DEFAULT 0.00 NOT NULL,
            debit decimal(10,2) DEFAULT 0.00 NOT NULL,
            balance decimal(10,2) DEFAULT 0.00 NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        dbDelta($sql4);

        // 5. Expenses Table
        $sql5 = "CREATE TABLE {$wpdb->prefix}x_expenses (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            category varchar(100) NOT NULL,
            amount decimal(10,2) NOT NULL,
            description text NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        dbDelta($sql5);

        // Create the Dashboard Page
        $page_title = 'Shop X Dashboard';
        $page_content = '[shop_x_master_app]';
        $page_check = get_page_by_title($page_title);
        $page_slug = 'shop-x-admin';

        if (!isset($page_check->ID)) {
            wp_insert_post(array(
                'post_title' => $page_title,
                'post_name' => $page_slug,
                'post_content' => $page_content,
                'post_status' => 'publish',
                'post_type' => 'page',
            ));
        }
    }
}
