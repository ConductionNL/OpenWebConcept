<?php

namespace OWC\Logging\Classes;

class LoggingPluginAdminSettings
{
    public function __construct()
    {
        // The Admin menu Item
        add_action('admin_menu', [$this, 'logging_options_page']);

        // Initiating the settings page
        add_action('admin_init', [$this, 'wporg_settings_init']);
    }

    /**
     * Lets define the basic settings page
     */
    public function logging_options_page_html()
    {
        // check user capabilities
        if (!current_user_can('manage_options')) {
            return;
        }

?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                // output security fields for the registered setting "wporg_options"
                settings_fields('logging_options');

                // output setting sections and their fields
                // (sections are registered for "wporg", each field is registered to a specific section)
                do_settings_sections('logging_configuration');
                // output save settings button
                submit_button(__('Save Settings', 'textdomain'));
                ?>
            </form>
        </div>
    <?php
    }

    /**
     * The settings menu item
     */
    public function logging_options_page()
    {
        add_submenu_page(
            'options-general.php',
            'Logging',
            'Logging',
            'manage_options',
            'Logging',
            [$this, 'logging_options_page_html']
        );
    }

    /**
     * Lets define some settings
     */
    public function wporg_settings_init()
    {
        // register a new setting for "reading" page
        register_setting('logging_options', 'logging_api_domain');

        // register a new section in the "reading" page
        add_settings_section(
            'default', // id
            'Logging API connection', // title
            [$this, 'wporg_settings_section_callback'], // callback
            'logging_configuration' // page
        );

        // register a new field in the "wporg_settings_section" section, inside the "reading" page
        add_settings_field(
            'logging_api_domain',
            'The domain of the logging api',
            [$this, 'logging_api_domain_callback'],
            'logging_configuration',
            'default'
        );

        // register a new field in the "wporg_settings_section" section, inside the "reading" page
        add_settings_field(
            'logging_api_key',
            'The key to connect with the logging api',
            [$this, 'logging_api_key_callback'],
            'logging_configuration',
            'default'
        );
    }

    /**
     * callback functions
     */

    // section content cb
    public function wporg_settings_section_callback()
    {
        echo '<p>In order to use logging apis you must provide api location.</p>';
    }

    public function logging_api_domain_callback()
    {
        // get the value of the setting we've registered with register_setting()
        $setting = get_option('logging_api_domain');
        // output the field
        ?>
        <input type="text" name="logging_api_domain" value="<?php echo isset($setting) ? esc_attr($setting) : ''; ?>">
        <?php
    }

    public function logging_api_key_callback()
    {
        // get the value of the setting we've registered with register_setting()
        $setting = get_option('logging_api_key');
        // output the field
        ?>
        <input type="text" name="logging_api_key" value="<?php echo isset($setting) ? esc_attr($setting) : ''; ?>">
        <?php
    }
}
