<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OAuth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
    }

    private function get_client()
    {
        require_once FCPATH . 'vendor/autoload.php';

        $client = new Google_Client();
        $client->setAuthConfig(APPPATH . 'config/credentials.json');
        $client->setRedirectUri(base_url('oauth/callback'));
        $client->addScope(Google_Service_Gmail::GMAIL_SEND);
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');

        return $client;
    }

    public function index()
    {
        $client = $this->get_client();
        redirect($client->createAuthUrl());
    }

    public function callback()
    {
        if ($this->input->get('error')) {
            echo 'Error: ' . htmlspecialchars($this->input->get('error'), ENT_QUOTES, 'UTF-8');
            return;
        }

        $code = $this->input->get('code');
        if (empty($code)) {
            echo 'Authorization code not provided.';
            return;
        }

        $client = $this->get_client();
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            $err = isset($token['error_description']) ? $token['error_description'] : $token['error'];
            echo 'Error: ' . htmlspecialchars($err, ENT_QUOTES, 'UTF-8');
            return;
        }

        $token_path = APPPATH . 'config/token.json';
        if (file_put_contents($token_path, json_encode($token)) === false) {
            echo 'Authentication succeeded, but failed to save token.json. Check file permissions.';
            return;
        }

        echo 'Authentication successful! Token saved.';
    }
}
