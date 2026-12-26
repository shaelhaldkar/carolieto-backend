<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Oauth extends CI_Controller {

    public function callback() {
        require_once APPPATH . 'vendor/autoload.php'; // Adjust path

        $client = new Google_Client();
        $client->setAuthConfig(APPPATH . 'config/credentials.json');
        $client->setRedirectUri(base_url('oauth/callback'));
        $client->addScope(Google_Service_Gmail::GMAIL_SEND);

        if ($this->input->get('code')) {
            // Fetch the token using the provided authorization code
            $token = $client->fetchAccessTokenWithAuthCode($this->input->get('code'));

            // Handle any errors in the token response
            if (isset($token['error'])) {
                echo 'Error: ' . htmlspecialchars($token['error_description']);
                exit();
            }

            // Save the token to a file (token.json)
            file_put_contents(APPPATH . 'config/token.json', json_encode($token));

            echo 'Authentication successful! Token saved.';
        } else {
            // If no 'code' parameter exists, show an error
            echo 'Authorization code not provided.';
        }
    }
}
