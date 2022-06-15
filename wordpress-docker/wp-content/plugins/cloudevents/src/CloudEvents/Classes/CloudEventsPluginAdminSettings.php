<?php

namespace OWC\CloudEvents\Classes;

class CloudEventsPluginAdminSettings
{
    public function __construct()
    {
        // The Admin menu Item
        add_action('admin_menu', [$this, 'cloudevents_options_page']);

        // Initiating the settings page
        add_action('admin_init', [$this, 'wporg_settings_init']);

        global  $wpdb;
        $hooks = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}cloudevents_hooks", ARRAY_A );
        foreach($hooks as $hook){

            // Initiating the hook
            //add_action('admin_init', [$this, 'wporg_settings_init']);
        }

    }


    /**
     * Lets define the basic settings page
     */
    public function cloudevents_add_hook_page_html()
    {
        // check user capabilities
        if (!current_user_can('manage_options')) {
            return;
        }

        $domain = get_option('cloudevents_domain', '') ;


        if (!empty($_POST)) {
            global $wpdb;
            // Unsave as fuck
            $data = [
                "id" => wp_generate_uuid4(),
                "hook" => $_POST['hook'],
                "domain" => $_POST['domain'],
                "type" => $_POST['type']
            ];
            $wpdb->insert("{$wpdb->base_prefix}cloudevents_hooks", $data);
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <form method="POST" action="<?php echo admin_url( 'admin.php' ); ?>?page=cloud-events%2Fhooks-add">
                <input type="hidden" name="action" value="cloud-events" />
                <h2>Manualy send a cloud event</h2>
                <p>For testing pruposes you can manualy fire cloud events</p>
                <table class="form-table" role="presentation">
                    <tbody>

                    <tr><th scope="row">Hook</th>
                        <td>
                            <select id="hook" name="hook">
                                <option value="save_post">save_post (create or update)</option>
                                <option value="wp_delete_post">wp_delete_post (deleted)</option>
                                <option value="wp_trash_post">wp_trash_post (trashed)</option>
                            </select>
                        </td>
                    </tr>
                    <tr><th scope="row">Domain</th>
                        <td>
                            <input type="text" name="domain" value="<?php echo esc_html($domain); ?>">
                        </td>
                    </tr>
                    <tr><th scope="row">type</th>
                        <td>
                            <input type="text" name="type" value="nl.vng.pub.nieuw-bericht">
                        </td>
                    </tr>
                    </tbody>
                </table>

                <input type="submit" value="Do it!" />
            </form>

        </div>
        <?php
    }


    /**
     * Lets define the basic settings page
     */
    public function cloudevents_events_page_html()
    {
        // check user capabilities
        if (!current_user_can('manage_options')) {
            return;
        }

        $source      = get_option('cloudevents_source', '');
        $domain = get_option('cloudevents_domain', '') ;

        if (!empty($_POST)) {
            $data = [
                "id" => $_POST['id'],
                "specversion" => "1.0",
                "source" => $_POST['source'],
                "domain" => $_POST['domain'],
                "type" => $_POST['type'],
                "datacontenttype" => $_POST['datacontenttype'],
                "data" => json_decode($_POST['datacontenttype'])
                ];
            ;

            $key      = 'Bearer ' . get_option('cloudevents_token', '');
            $endpoint = get_option('cloudevents_base', '') . '/events';

            $data = wp_remote_post($endpoint, [
                'headers'     => ['Content-Type' => 'application/json; charset=utf-8', 'Authorization' => $key],
                'method'      => 'POST',
                'body'        => json_encode($data),
                'data_format' => 'body',
            ]);

            if (is_wp_error($data)) {
                return;
            }

            $responseBody = wp_remote_retrieve_body($data);

            if (is_wp_error($responseBody)) {
                return;
            }

            $decodedBody = json_decode($responseBody, true);
            $decodedBody['data']= json_encode($decodedBody['data']);
            global $wpdb;
            $wpdb->insert( "{$wpdb->base_prefix}cloudevents_send", $decodedBody );

        }
        else{


?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <form method="POST" action="<?php echo admin_url( 'admin.php' ); ?>?page=cloud-events">
                <input type="hidden" name="action" value="cloud-events" />
                <h2>Manualy send a cloud event</h2>
                <p>For testing pruposes you can manualy fire cloud events</p>
                <table class="form-table" role="presentation">
                    <tbody>
                        <tr><th scope="row">ID</th>
                            <td>
                                <input type="text" name="id" value="<?php echo esc_html(wp_generate_uuid4()); ?>">
                            </td>
                        </tr>
                        <tr><th scope="row">Source</th>
                            <td>
                                <input type="text" name="source" value="<?php echo esc_html($source); ?>">
                            </td>
                        </tr>
                        <tr><th scope="row">Domain</th>
                            <td>
                                <input type="text" name="domain" value="<?php echo esc_html($domain); ?>">
                            </td>
                        </tr>
                        <tr><th scope="row">type</th>
                            <td>
                                <input type="text" name="type" value="nl.vng.zaken2.zaak_gesloten">
                            </td>
                        </tr>
                        <tr><th scope="row">datacontenttype</th>
                            <td>
                                <input type="text" name="datacontenttype" value="application/json">
                            </td>
                        </tr>
                        <tr><th scope="row">data</th>
                            <td>
                            <textarea  name="data" rows="4" cols="50">{"foo": "bar"}</textarea>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <input type="submit" value="Do it!" />
            </form>

        </div>
    <?php
        }
    }

    /**
     * Lets define the basic settings page
     */
    public function cloudevents_domains_page_html()
    {
        // check user capabilities
        if (!current_user_can('manage_options')) {
            return;
        }

        $key      = 'Bearer ' . get_option('cloudevents_token', '');
        $endpoint = get_option('cloudevents_base', '') . '/domains';

        $data = wp_remote_post($endpoint, [
            'headers'     => ['Content-Type' => 'application/json; charset=utf-8', 'Authorization' => $key],
            'method'      => 'GET',
            'data_format' => 'body',
        ]);

        if (is_wp_error($data)) {
            return;
        }

        $responseBody = wp_remote_retrieve_body($data);

        if (is_wp_error($responseBody)) {
            return;
        }

        $results = json_decode($responseBody, true);

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        </div>
        <table class="widefat striped fixed">
            <thead>
            <tr>
                <th>name</th>
                <th>documentationLink</th>
                <th>filterAttributes</th>
                <th>uuid</th>
                <th>url</th>
            </tr>
            </thead>

            <tbody>
            <? foreach ($results as $row) {?>
            <tr>
                <td><?php echo esc_html($row['name']); ?></td>
                <td><?php echo esc_html($row['documentationLink']); ?></td>
                <td><?php echo esc_html(implode(',',$row['filterAttributes'])); ?></td>
                <td><?php echo esc_html($row['uuid']); ?></td>
                <td><?php echo esc_html($row['url']); ?></td>
            </tr>
        <? } ?>
            </tbody>

            <tfoot>
            <tr>
                <th>name</th>
                <th>documentationLink</th>
                <th>filterAttributes</th>
                <th>uuid</th>
                <th>url</th>
            </tr>
            </tfoot>
        </table>
        <?php
    }

    /**
     * Lets define the basic settings page
     */
    public function cloudevents_subscribers_page_html()
    {
        // check user capabilities
        if (!current_user_can('manage_options')) {
            return;
        }

        $key      = 'Bearer ' . get_option('cloudevents_token', '');
        $endpoint = get_option('cloudevents_base', '') . '/subscriptions';

        $data = wp_remote_post($endpoint, [
            'headers'     => ['Content-Type' => 'application/json; charset=utf-8', 'Authorization' => $key],
            'method'      => 'GET',
            'data_format' => 'body',
        ]);

        if (is_wp_error($data)) {
            return;
        }

        $responseBody = wp_remote_retrieve_body($data);

        if (is_wp_error($responseBody)) {
            return;
        }

        $results = json_decode($responseBody, true);

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        </div>
        <table class="widefat striped fixed">
            <thead>
            <tr>
                <th>subscriberReference</th>
                <th>domain</th>
                <th>types</th>
                <th>id</th>
                <th>url</th>
            </tr>
            </thead>

            <tbody>
            <? foreach ($results as $row) {?>
                <tr>
                    <td><?php echo esc_html($row['subscriberReference']); ?></td>
                    <td><?php echo esc_html($row['domain']); ?></td>
                    <td><?php echo esc_html(implode(',',$row['types'])); ?></td>
                    <td><?php echo esc_html($row['id']); ?></td>
                    <td><?php echo esc_html($row['url']); ?></td>
                </tr>
            <? } ?>
            </tbody>

            <tfoot>
            <tr>
                <th>subscriberReference</th>
                <th>domain</th>
                <th>types</th>
                <th>id</th>
                <th>url</th>
            </tr>
            </tfoot>
        </table>
        <?php
    }

    /**
     * Lets define the basic settings page
     */
    public function cloudevents_send_page_html()
    {
        // check user capabilities
        if (!current_user_can('manage_options')) {
            return;
        }

        global  $wpdb;
        $results = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}cloudevents_send", ARRAY_A );

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        </div>
        <table class="widefat striped fixed">
            <thead>
            <tr>
                <th>id</th>
                <th>specversion</th>
                <th>source</th>
                <th>domain</th>
                <th>type</th>
                <th>time</th>
                <th>subscriberReference</th>
                <th>datacontenttype</th>
                <th>data</th>
                <th>dataref</th>
            </tr>
            </thead>

            <tbody>
            <? foreach ($results as $row) {?>
                <tr>
                    <td><?php echo esc_html($row['id']); ?></td>
                    <td><?php echo esc_html($row['specversion']); ?></td>
                    <td><?php echo esc_html($row['source']); ?></td>
                    <td><?php echo esc_html($row['domain']); ?></td>
                    <td><?php echo esc_html($row['type']); ?></td>
                    <td><?php echo esc_html($row['time']); ?></td>
                    <td><?php echo esc_html($row['subscriberReference']); ?></td>
                    <td><?php echo esc_html($row['datacontenttype']); ?></td>
                    <td><?php echo esc_html(implode(',',json_decode($row['data']))); ?></td>
                    <td><?php echo esc_html($row['dataref']); ?></td>
                </tr>
            <? } ?>
            </tbody>

            <tfoot>
            <tr>
                <th>id</th>
                <th>specversion</th>
                <th>source</th>
                <th>domain</th>
                <th>type</th>
                <th>time</th>
                <th>subscriberReference</th>
                <th>datacontenttype</th>
                <th>data</th>
                <th>dataref</th>
            </tr>
            </tfoot>
        </table>
    </table>
        <?php
    }

    /**
     * Lets define the basic settings page
     */
    public function cloudevents_recieved_page_html()
    {
        // check user capabilities
        if (!current_user_can('manage_options')) {
            return;
        }

        global  $wpdb;
        $results = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}cloudevents_recieved", ARRAY_A );

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        </div>
        <table class="widefat striped fixed">
            <thead>
            <tr>
                <th>id</th>
                <th>specversion</th>
                <th>source</th>
                <th>domain</th>
                <th>type</th>
                <th>time</th>
                <th>subscriberReference</th>
                <th>datacontenttype</th>
                <th>data</th>
                <th>dataref</th>
            </tr>
            </thead>

            <tbody>
            <? foreach ($results as $row) {?>
                <tr>
                    <td><?php echo esc_html($row['id']); ?></td>
                    <td><?php echo esc_html($row['specversion']); ?></td>
                    <td><?php echo esc_html($row['source']); ?></td>
                    <td><?php echo esc_html($row['domain']); ?></td>
                    <td><?php echo esc_html($row['type']); ?></td>
                    <td><?php echo esc_html($row['time']); ?></td>
                    <td><?php echo esc_html($row['subscriberReference']); ?></td>
                    <td><?php echo esc_html($row['datacontenttype']); ?></td>
                    <td><?php echo esc_html(implode(',',json_decode($row['data']))); ?></td>
                    <td><?php echo esc_html($row['dataref']); ?></td>
                </tr>
            <? } ?>
            </tbody>

            <tfoot>
            <tr>
                <th>id</th>
                <th>specversion</th>
                <th>source</th>
                <th>domain</th>
                <th>type</th>
                <th>time</th>
                <th>subscriberReference</th>
                <th>datacontenttype</th>
                <th>data</th>
                <th>dataref</th>
            </tr>
            </tfoot>
        </table>
        </table>
        <?php
    }


    /**
     * Lets define the basic settings page
     */
    public function cloudevents_hooks_page_html()
    {
        // check user capabilities
        if (!current_user_can('manage_options')) {
            return;
        }

        global  $wpdb;
        $results = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}cloudevents_hooks", ARRAY_A );

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        </div>
        <table class="widefat striped fixed">
            <thead>
            <tr>
                <th>id</th>
                <th>hook</th>
                <th>domain</th>
                <th>type</th>
            </tr>
            </thead>
            <? foreach ($results as $row) {?>
                <tr>
                    <td><?php echo esc_html($row['id']); ?></td>
                    <td><?php echo esc_html($row['hook']); ?></td>
                    <td><?php echo esc_html($row['domain']); ?></td>
                    <td><?php echo esc_html($row['type']); ?></td>
                </tr>
            <? } ?>

            <tbody>
            </tbody>

            <tfoot>
            <tr>
                <th>id</th>
                <th>hook</th>
                <th>domain</th>
                <th>type</th>
            </tr>
            </tfoot>
        </table>
        </table>
        <?php
    }

    /**
     * Lets define the basic settings page
     */
    public function cloudevents_settings_page_html()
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
                settings_fields('cloudevents_options');
                // output setting sections and their fields
                // (sections are registered for "wporg", each field is registered to a specific section)
                do_settings_sections('cloudevents_api');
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
    public function cloudevents_options_page()
    {
        # Settings for custom admin menu
        $page_title = 'Cloud Events';
        $menu_title = 'Cloud Events';
        $capability = 'manage_options';
        $menu_slug  = 'cloud-events';
        $function   =  [$this, 'cloudevents_events_page_html'];// Callback function which displays the page content.
        $icon_url   = 'dashicons-admin-page';
        $position   = null;

        # Add custom admin menu
        add_menu_page( $page_title, $menu_title, $capability, $menu_slug, $function, $icon_url, $position );


        $submenu_pages = array(
            # Avoid duplicate pages. Add submenu page with same slug as parent slug.
            array(
                'parent_slug' => $menu_slug,
                'page_title'  => 'Domains',
                'menu_title'  => 'Domains',
                'capability'  => 'manage_options',
                'menu_slug'   => 'cloud-events/domains',
                'function'    => [$this, 'cloudevents_domains_page_html'],// Uses the same callback function as parent menu.
            ),

            # Avoid duplicate pages. Add submenu page with same slug as parent slug.
            array(
                'parent_slug' => $menu_slug,
                'page_title'  => 'Subscribers',
                'menu_title'  => 'Subscribers',
                'capability'  => 'manage_options',
                'menu_slug'   => 'cloud-events/subscribers',
                'function'    => [$this, 'cloudevents_subscribers_page_html'],// Uses the same callback function as parent menu.
            ),

            # Avoid duplicate pages. Add submenu page with same slug as parent slug.
            array(
                'parent_slug' => $menu_slug,
                'page_title'  => 'Send',
                'menu_title'  => 'Send',
                'capability'  => 'manage_options',
                'menu_slug'   => 'cloud-events/send',
                'function'    => [$this, 'cloudevents_send_page_html'],// Uses the same callback function as parent menu.
            ),

            # Avoid duplicate pages. Add submenu page with same slug as parent slug.
            array(
                'parent_slug' => $menu_slug,
                'page_title'  => 'Recieved',
                'menu_title'  => 'Recieved',
                'capability'  => 'manage_options',
                'menu_slug'   => 'cloud-events/recieved',
                'function'    => [$this, 'cloudevents_recieved_page_html'],// Uses the same callback function as parent menu.
            ),

            # Avoid duplicate pages. Add submenu page with same slug as parent slug.
            array(
                'parent_slug' => $menu_slug,
                'page_title'  => 'Hooks',
                'menu_title'  => 'Hooks',
                'capability'  => 'manage_options',
                'menu_slug'   => 'cloud-events/hooks',
                'function'    => [$this, 'cloudevents_hooks_page_html'],// Uses the same callback function as parent menu.
            ),

            # Avoid duplicate pages. Add submenu page with same slug as parent slug.
            array(
                'parent_slug' => $menu_slug,
                'page_title'  => 'Add hook',
                'menu_title'  => 'Add hook',
                'capability'  => 'manage_options',
                'menu_slug'   => 'cloud-events/hooks-add',
                'function'    => [$this, 'cloudevents_add_hook_page_html'],// Uses the same callback function as parent menu.
            ),


            # Avoid duplicate pages. Add submenu page with same slug as parent slug.
            array(
                'parent_slug' => $menu_slug,
                'page_title'  => 'Settings',
                'menu_title'  => 'Settings',
                'capability'  => 'manage_options',
                'menu_slug'   => 'cloud-events/settings',
                'function'    => [$this, 'cloudevents_settings_page_html'],// Uses the same callback function as parent menu.
            )
        );

        # Add each submenu item to custom admin menu.
        foreach ( $submenu_pages as $submenu ) {

            add_submenu_page(
                $submenu['parent_slug'],
                $submenu['page_title'],
                $submenu['menu_title'],
                $submenu['capability'],
                $submenu['menu_slug'],
                $submenu['function']
            );
        }

        add_submenu_page(
            'options-general.php',
            'CloudEvents',
            'CloudEvents',
            'manage_options',
            'cloudevents',
            [$this, 'cloudevents_options_page_html']
        );
    }

    /**
     * Lets define some settings
     */
    public function wporg_settings_init()
    {
        // register a new setting for "reading" page
        register_setting('cloudevents_options', 'cloudevents_base');
        register_setting('cloudevents_options', 'cloudevents_token');
        register_setting('cloudevents_options', 'cloudevents_source');
        register_setting('cloudevents_options', 'cloudevents_domain');

        // register a new section in the "reading" page
        add_settings_section(
            'default', // id
            'API  Configuration', // title
            [$this, 'wporg_settings_section_callback'], // callback
            'cloudevents_api' // page
        );

        // register a new field in the "wporg_settings_section" section, inside the "reading" page
        add_settings_field(
            'cloudevents_base_field', // id
            'Base',  // title
            [$this, 'cloudevents_base_field_callback'], //callback
            'cloudevents_api',
            'default'
        );

        // register a new field in the "wporg_settings_section" section, inside the "reading" page
        add_settings_field(
            'cloudevents_token_field', // id
            'Token',  // title
            [$this, 'cloudevents_token_field_callback'], //callback
            'cloudevents_api',
            'default'
        );

        // register a new field in the "wporg_settings_section" section, inside the "reading" page
        add_settings_field(
            'cloudevents_source_field',
            'Source',
            [$this, 'cloudevents_source_field_callback'],
            'cloudevents_api',
            'default'
        );

        // register a new field in the "wporg_settings_section" section, inside the "reading" page
        add_settings_field(
            'cloudevents_domain_field',
            'Domain',
            [$this, 'cloudevents_domain_field_callback'],
            'cloudevents_api',
            'default'
        );
    }

    /**
     * callback functions
     */

    // section content cb
    public function wporg_settings_section_callback()
    {
        echo '<p>In order to use the cloudevents api you wil need to provide api credentials.</p>';
    }

    // field content cb
    public function cloudevents_base_field_callback()
    {
        // get the value of the setting we've registered with register_setting()
        $setting = get_option('cloudevents_base');
        // output the field
    ?>
        <input type="text" name="cloudevents_base" value="<?php echo isset($setting) ? esc_attr($setting) : ''; ?>">
    <?php
    }

    public function cloudevents_token_field_callback()
    {
        // get the value of the setting we've registered with register_setting()
        $setting = get_option('cloudevents_token');
        // output the field
    ?>
        <input type="text" name="cloudevents_token" value="<?php echo isset($setting) ? esc_attr($setting) : ''; ?>">
    <?php
    }

    public function cloudevents_source_field_callback()
    {
        // get the value of the setting we've registered with register_setting()
        $setting = get_option('cloudevents_source');
        // output the field
    ?>
        <input type="text" name="cloudevents_source" value="<?php echo isset($setting) ? esc_attr($setting) : ''; ?>">
<?php
    }

    public function cloudevents_domain_field_callback()
    {
        // get the value of the setting we've registered with register_setting()
        $setting = get_option('cloudevents_domain');
        // output the field
        ?>
        <input type="text" name="cloudevents_domain" value="<?php echo isset($setting) ? esc_attr($setting) : ''; ?>">
        <?php
    }
}
