<?php

function bbpp_register_settings() {
    register_setting('bbpp_options_group', 'bbpp_require_lowercase');
    register_setting('bbpp_options_group', 'bbpp_require_uppercase');
    register_setting('bbpp_options_group', 'bbpp_require_numeric');
    register_setting('bbpp_options_group', 'bbpp_require_special_chars');
    register_setting('bbpp_options_group', 'bbpp_password_length');
}
add_action('admin_init', 'bbpp_register_settings');

function bbpp_register_options_page() {
    add_options_page('BuddyBoss Password Policy', 'BuddyBoss Password Policy', 'manage_options', 'buddyboss-password-policy', 'bbpp_options_page');
}
add_action('admin_menu', 'bbpp_register_options_page');

function bbpp_options_page() {
?>
    <style>
        .bbpp-admin-container {
            max-width: 600px;
            background: #ffffff;
            border: 1px solid #d3d3d3;
            padding: 20px;
            margin-top: 20px;
        }

        .bbpp-admin-container h2 {
            margin-top: 0;
        }

        .bbpp-admin-container table {
            width: 100%;
        }

        .bbpp-admin-container table tr {
            padding-bottom: 10px;
        }

        .bbpp-admin-container table tr td {
            padding-bottom: 10px;
        }

        .bbpp-admin-container input[type="number"] {
            width: 50px;
        }
    </style>
    <div class="bbpp-admin-container">
        <h2>BuddyBoss Password Policy</h2>
        <form method="post" action="options.php">
            <?php settings_fields('bbpp_options_group'); ?>
            <table>
                <tr>
                    <td>
                        <input type="checkbox" name="bbpp_require_lowercase" value="1" <?php checked(1, get_option('bbpp_require_lowercase'), true); ?> />
                        <label for="bbpp_require_lowercase">Must contain lowercase letters [a-z]</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="checkbox" name="bbpp_require_uppercase" value="1" <?php checked(1, get_option('bbpp_require_uppercase'), true); ?> />
                        <label for="bbpp_require_uppercase">Must contain uppercase letters [A-Z]</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="checkbox" name="bbpp_require_numeric" value="1" <?php checked(1, get_option('bbpp_require_numeric'), true); ?> />
                        <label for="bbpp_require_numeric">Must contain numeric digits [0-9]</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="checkbox" name="bbpp_require_special_chars" value="1" <?php checked(1, get_option('bbpp_require_special_chars'), true); ?> />
                        <label for="bbpp_require_special_chars">Must contain special characters [@, #, $, %, etc]</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="bbpp_password_length">Length of password:</label>
                        <input type="number" name="bbpp_password_length" value="<?php echo get_option('bbpp_password_length'); ?>" min="8" max="25" />
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
<?php
}
