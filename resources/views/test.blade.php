<?php
use GuzzleHttp\Client;

// ...

$client = new Client();
$response = $client->get('https://s-q9jw8rsx597vl.eu1.wpsandbox.org/wp-json/my-seo-importer/v1/add_action/');
$result = json_decode($response->getBody()->getContents(), true);

// Process the result as needed
if ($result['result'] === 'success') {
    // Do something
}
