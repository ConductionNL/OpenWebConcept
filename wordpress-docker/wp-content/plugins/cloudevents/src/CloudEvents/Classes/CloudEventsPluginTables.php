<?php

namespace OWC\CloudEvents\Classes;

class CloudEventsPluginTables
{

    public function __construct()
    {
        $this->cloudevents_events_send_table();
        $this->cloudevents_events_recieved_table();
        $this->cloudevents_events_hooks_table();
    }



    /**
     * Lets define the basic settings page
     */
    public function cloudevents_events_send_table()
    {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE `{$wpdb->base_prefix}cloudevents_send` (
          id varchar(255) NOT NULL,
          specversion varchar(255) NOT NULL,
          source varchar(255) NOT NULL,
          domain varchar(255) NOT NULL,
          type varchar(255) NOT NULL,
          time varchar(255) NOT NULL,
          subscriberReference varchar(255) NOT NULL,
          datacontenttype varchar(255) NOT NULL,
          data varchar(255) ,
          dataref varchar(255) NOT NULL,
          PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);

    }


    /**
     * Lets define the basic settings page
     */
    public function cloudevents_events_recieved_table()
    {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE `{$wpdb->base_prefix}cloudevents_recieved` (
          id varchar(255) NOT NULL,
          specversion varchar(255) NOT NULL,
          source varchar(255) NOT NULL,
          domain varchar(255) NOT NULL,
          type varchar(255) NOT NULL,
          time varchar(255) NOT NULL,
          subscriberReference varchar(255) NOT NULL,
          datacontenttype varchar(255) NOT NULL,
          data varchar(255),
          dataref varchar(255) NOT NULL,
          PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);

    }

    /**
     * Lets define the basic settings page
     */
    public function cloudevents_events_hooks_table()
    {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE `{$wpdb->base_prefix}cloudevents_hooks` (
          id varchar(255) NOT NULL,
          hook varchar(255) NOT NULL,
          domain varchar(255) NOT NULL,
          type varchar(255) NOT NULL,
          PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);

    }


}
