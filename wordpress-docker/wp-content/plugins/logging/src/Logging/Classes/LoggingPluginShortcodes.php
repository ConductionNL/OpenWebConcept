<?php

namespace OWC\Logging\Classes;

use OWC\Logging\Foundation\Plugin;

class LoggingPluginShortcodes
{
    /** @var Plugin */
    protected $plugin;

    public function __construct(Plugin $plugin)
    {
        $this->plugin = $plugin;
        $this->add_shortcode();
    }

    private function add_shortcode(): void
    {
        add_shortcode('logging-table', [$this, 'logging_table_shortcode']);
    }


//    /**
//     * Callback for shortcode [logging-casetable].
//     *
//     * @return string
//     */
    /**
     * Callback for shortcode [logging-table].
     *
     * @param array $atts Holds properties that will be shown in the table, example shortcode [logging-table objectId="" objectTypeId=""]
     * @return string Returns table with cases
     */
    public function logging_table_shortcode()
    {
//        if (isset($_SESSION['user'])) {
//            var_dump($_SESSION['user']['bsn']);
//        }
        $loggingsList = $this->getLoggings();
        $logs = $loggingsList['results'];

        var_dump($logs);

        if (isset($atts)) {
            $givenOptions = [];
            foreach ($atts as $key => $att) {
                $givenOptions[] = $key;
            }

            // Get all possible options for table
            $logOptions = [];
            foreach ($logs[0] as $key => $property) {
                $logOptions[$key] = $property;
            }

            // Lets create a table
            $logRows = [];
            foreach ($logs as $log) {
                $newlogRow = "<tr>";
                foreach ($givenOptions as $option) {
                    if (isset($logOptions[$option])) {
                        $newlogRow .= "<td>" . $log[$option] . "</td>";
                    }
                }
                $newlogRow .= "</tr>";
                $logRows[] = $newlogRow;
            }

            $thead = "<thead><tr>";
            foreach ($givenOptions as $option) {
                $theadbody .= "<th>" . ucfirst($option) . "</th>";
            }
            $thead .= $theadbody . "</tr></thead>";

            $tfoot = "<tfoot><tr>" . $theadbody . "</tr></tfoot>";


            return "<table>" . $thead . "<tbody>" . implode("\n", $logRows) . "</tbody>" . $tfoot . "</table>";


        } else {
            foreach ($logs as $log) {
                $logRows[] = "<tr>
                  <td>" . $log['actieNaam'] . "</td>
                  <td>" . $log['handelingsNaam'] . "</td>
                </tr";
            }

            return "<table>
                  <thead>
                    <tr>
                      <th>Actie naam</th>
                      <th>Handelings naam</th>
                    </tr>
                  </thead>
                  <tbody>
                    " . implode("\n", $logRows) . "
                  </tbody>
                  <tfoot>
                    <tr>
                      <th>Actie naam</th>
                      <th>Handelings naam</th>
                    </tr>
                  </tfoot>
                </table>";

        }
    }


    /**
     * Get the loggings
     *
     * @return array
     */
    public function getLoggings()
    {
        $url = get_option('logging_api_url', 'https://demodam.nl/api/v1');
        $key = get_option('logging_api_key', '45c1a4b6-59d3-4a6e-86bf-88a872f35845');

        if (!isset($_SESSION['user'])) {
            return;
        }

        if (empty($url) || empty($key)) {
            return;
        }

        // unset any existing session.
        unset($_SESSION['loggings']);

        $data = wp_remote_post($url . '/api/v1/lgc/verwerkings_acties?verwerkteObjecten.soortObjectId=BSN&verwerkteObjecten.objectId=' . $_SESSION['user']['bsn'], [
            'headers' => [
                'Content-Type' => 'application/json; charset=utf-8',
                'Accept-Crs' => 'EPSG:4326',
                'Content-Crs' => 'EPSG:4326',
                'Authorization' => $key],
            'body' => json_encode($data),
            'method' => 'GET',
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

        // Lets check for errors
        if (!array_key_exists('status', $decodedBody) || !preg_match("/20[\d]/g", $decodedBody['status'])) {
            //var_dump($decodedBody);
        }


        return $decodedBody;
    }

}
