<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]

class Api_Controller extends MX_Controller

{

    public $api_key;

    protected $require_api_key = true;

    public function __construct()

    {

        parent::__construct();



        $this->api_key = 'YNOVqgrBE7xvyZwALYhoNhVCBZKiDPIJ';

    

        if ($this->require_api_key) {

            $headers = $this->input->request_headers();

            $header_key = isset($headers['api_key'])  ? $headers['api_key'] : '';

            if (empty($header_key)) {

                echo json_encode(array('status' => 'error', 'message' => 'Provide API Key.'));

                exit;

            } elseif ($header_key !== $this->api_key) {

                echo json_encode(array('status' => 'error', 'message' => 'Invalid API Key.'));

                exit;

            }

        }

    }





    public function key(int $length): string

    {

        $arr = array_merge(range(1, 9), range('A', 'Z'), range('a', 'z'));

        $max_len = count($arr) - 1;

        $key = '';



        for ($i = 0; $i < $length; $i++) {

            $rand = rand(0, $max_len);

            $key .= $arr[$rand];

        }



        // Ensure uniqueness of the generated key

        $res = $this->Crud_model->get_all_rows_count_where('users', ['user_key' => trim($key)]);

        if ($res > 0) {

            return $this->key($length); // Retry if key exists

        }



        return trim($key);

    }



    public function rendom_num($length = 20)

    {

        $arr = range(0, 9); // Generate numbers 0-9

        $max_len = count($arr) - 1;

        $num = '';



        for ($i = 0; $i < $length; $i++) {

            $rand = rand(0, $max_len);

            $num .= $arr[$rand];

        }



        return trim($num);

    }



    public function pr($arr)

    {

        echo "<pre>";

        print_r($arr);

        echo "</pre>";

    }

}

