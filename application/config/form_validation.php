<?php
defined('BASEPATH') OR exit('No direct script access allowed.');

$config = array(
    'login' => array(
        array(
            'field' => 'email_id',
            'label' => 'Email ID',
            'rules' => 'trim|required|valid_email',
            'errors' => array(
                'valid_email' => 'Please provide valid Email ID.',
            ),
        ),
        array(
            'field' => 'password',
            'label' => 'Password',
            'rules' => 'trim|required',
            'errors' => array(
                'required' => 'Please enter password.',
            ),
        )
    ),

    'signup' => array(
        array(
            'field' => 'email_id',
            'label' => 'Email ID',
            'rules' => 'trim|required|valid_email',
            'errors' => array(
                'valid_email' => 'Please provide valid Email ID.',
            ),
        )
    ),
   
     'signin' => array(
        array(
            'field' => 'email_id',
            'label' => 'Email ID',
            'rules' => 'trim|required|valid_email',
            'field' => 'ssid',
            'label' => 'Email ID',
            'rules' => 'trim|required|',
            'field' => 'device',
            'label' => 'Email ID',
            'rules' => 'trim|required|device',
            'errors' => array(
                'valid_email' => 'Please provide valid Email ID.',
            ),
        )
    )

);
