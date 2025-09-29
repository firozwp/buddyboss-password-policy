<?php
/**
 * Plugin Name: BuddyBoss Password Policy
 * Plugin URI: https://www.buddyboss.com
 * Description: Enforce strong password policies for users on BuddyBoss platform.
 * Author: BuddyBoss
 * Author URI: https://www.buddyboss.com
 * Version: 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Include admin settings file
require_once plugin_dir_path(__FILE__) . 'bbpp-admin.php';

function bbpp_password_policy($errors, $update, $user = null) {
    $password = isset($_POST['pass1']) ? $_POST['pass1'] : '';
    if (!empty($password)) {
        $password_length = get_option('bbpp_password_length');
        $require_lowercase = get_option('bbpp_require_lowercase');
        $require_uppercase = get_option('bbpp_require_uppercase');
        $require_numeric = get_option('bbpp_require_numeric');
        $require_special_chars = get_option('bbpp_require_special_chars');

        if (strlen($password) < $password_length) {
            $errors->add('password_length_error', sprintf('<strong>ERROR</strong>: The password must be at least %d characters long.', $password_length));
        }

        if ($require_lowercase && !preg_match('/[a-z]/', $password)) {
            $errors->add('password_lowercase_error', '<strong>ERROR</strong>: The password must contain at least one lowercase letter.');
        }

        if ($require_uppercase && !preg_match('/[A-Z]/', $password)) {
            $errors->add('password_uppercase_error', '<strong>ERROR</strong>: The password must contain at least one uppercase letter.');
        }

        if ($require_numeric && !preg_match('/\d/', $password)) {
            $errors->add('password_numeric_error', '<strong>ERROR</strong>: The password must contain at least one numeric digit.');
        }

        if ($require_special_chars && !preg_match('/[^a-zA-Z\d]/', $password)) {
            $errors->add('password_special_chars_error', '<strong>ERROR</strong>: The password must contain at least one special character.');
        }
    }

    return $errors;
}
add_action('registration_errors', 'bbpp_password_policy', 10, 3);
add_action('user_profile_update_errors', 'bbpp_password_policy', 10, 3);
add_action('validate_password_reset', function ($errors, $user) {
    bbpp_password_policy($errors, null, $user);
}, 10, 2);

function bbpp_add_settings_link($links) {
    $settings_link = '<a href="options-general.php?page=buddyboss-password-policy">' . __('Settings') . '</a>';
    array_push($links, $settings_link);
    return $links;
}
add_filter("plugin_action_links_" . plugin_basename(__FILE__), 'bbpp_add_settings_link');
