<?php

defined('BASEPATH') or exit('No direct script access allowed.');



class Signup extends Api_Controller

{

public function __construct()
    {
        $this->require_api_key = false;
        parent::__construct();
        $this->load->model('auth/Crud_model'); // Key Fix Here
    }

    public function index()

    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Set validation rules

            $this->form_validation->set_error_delimiters('', '');

            $this->form_validation->set_rules('email_id', 'Email ID', 'trim|required|valid_email', [

                'required' => 'Please enter your Email ID.',

                'valid_email' => 'Please enter a valid Email ID.'

            ]);



            if ($this->form_validation->run() == true) {

                $email = $this->input->post('email_id');

                $userExists = $this->Crud_model->get_all_rows_count_where('users', [

                    'email_id' => $email,

                    'status' => '1'

                ]);



                if ($userExists == 0) {

                    // Create user record with inactive status

                    $arr = [

                        'user_key' => $this->key(5),

                        'email_id' => $email,

                        'verification_code' => $this->generate_random_number_as_string(6),

                        'status' => '0',

                        'added_on' => date('Y-m-d H:i:s')

                    ];



                    if ($this->Crud_model->insert_data_new('users', $arr)) {

                        // Load and configure email

                        $this->load->library('email');



                        $config = [

                            'protocol' => 'smtp',

                            'smtp_host' => 'smtp.gmail.com',

                            'smtp_port' => 465,

                            'smtp_user' => 'info@carolieto.it',

                            'smtp_pass' => 'qnubcvrtprpmjwgc', // Use Gmail App Password

                            'smtp_crypto' => 'ssl',

                            'mailtype' => 'html',

                            'charset' => 'utf-8',

                            'newline' => "\r\n",

                            'smtp_timeout' => 10,

                            'validation' => TRUE,

                        ];



                        $this->email->initialize($config);

                        $this->email->from('info@carolieto.it', 'Carolieto');

                        $this->email->to($email);

                        $this->email->subject('Email Verification Code');



                        $message = '

                        <!DOCTYPE html>

                        <html lang="en">

                        <head><meta charset="utf-8"><title>Verification</title></head>

                        <body style="background:#eee;margin:auto;display:block">

                            <table border="0" cellspacing="0" cellpadding="0" style="width:100%;background:#fff;max-width:650px;border-radius:4px;margin:2rem auto;padding:2rem">

                                <tr>

                                    <td style="text-align:center;font-size:2rem;color:#09a109;font-weight:bold;">Verify your email address</td>

                                </tr>

                                <tr>

                                    <td style="padding:15px;font-size:16px;color:#555;">Thanks for verifying your email. Your code is:</td>

                                </tr>

                                <tr>

                                    <td style="padding:15px;font-size:20px;font-weight:bold;color:#feba47;">' . $arr['verification_code'] . '</td>

                                </tr>

                                <tr>

                                    <td style="padding:15px;font-size:12px;color:#888;">

                                        <em>Note: This email was sent from an unmonitored address. Please do not reply.</em>

                                    </td>

                                </tr>

                            </table>

                        </body>

                        </html>';



                        $this->email->message($message);



                        // Send email

                        if ($this->email->send()) {

                            echo json_encode([

                                'status' => 'success',

                                'message' => 'Verification code has been sent to ' . $email

                            ]);

                        } else {

                            echo json_encode([

                                'status' => 'error',

                                'message' => 'Verification code could not be sent. ' . $this->email->print_debugger(['headers'])

                            ]);

                        }

                    } else {

                        echo json_encode([

                            'status' => 'error',

                            'message' => 'Failed to insert user record.'

                        ]);

                    }

                } else {

                    echo json_encode([

                        'status' => 'error',

                        'message' => 'This Email ID is already registered.'

                    ]);

                }

            } else {

                echo json_encode([

                    'status' => 'error',

                    'message' => strip_tags(validation_errors())

                ]);

            }

        } else {

            echo json_encode([

                'status' => 'error',

                'message' => 'Invalid HTTP request.'

            ]);

        }

    }





    private function generate_random_number_as_string($length = 6)

    {

        // Ensure the length is valid (at least 1 digit)

        if ($length < 1) {

            $length = 6; // Default to 6 if invalid

        }



        // Generate a random number with the desired length

        $randomNumber = str_pad(random_int(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);



        // Return the number as a string

        return (string) $randomNumber;

    }





    public function forgot()

    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->form_validation->set_error_delimiters('', '');

            $this->form_validation->set_rules('email_id', 'Email ID', 'trim|required|valid_email', array('required' => 'Please enter you Email ID.', 'valid_email' => 'Please enter a valid Email ID'));

            if ($this->form_validation->run() == true) {

                $res = $this->Crud_model->get_all_rows_count_where('users', array('email_id' => $this->input->post('email_id')));

                if ($res == 1) {



                    $arr['email_id'] = $this->input->post('email_id');

                    $arrup['verification_code'] = $this->rendom_num(6);

                    // $arrup['verification_code'] = '123456';

                    $arrup['forgot'] = 1;



                    if ($this->Crud_model->update_data('users', $arrup, $arr) == true) {

                        $this->load->library('email');

                        $config = [

                            'protocol' => 'smtp',

                            'smtp_host' => 'smtp.gmail.com',

                            'smtp_port' => 465,

                            'smtp_user' => 'info@carolieto.it',

                            'smtp_pass' => 'qnubcvrtprpmjwgc', // Use Gmail App Password

                            'smtp_crypto' => 'ssl',

                            'mailtype' => 'html',

                            'charset' => 'utf-8',

                            'newline' => "\r\n",

                            'smtp_timeout' => 10,

                            'validation' => TRUE,

                        ];

                        $html = '

                                    <!DOCTYPE html>

                                    <html lang="en" dir="ltr">

                                    <head>

                                        <meta charset="utf-8">

                                        <title>Forgot Password</title>

                                    </head>

                                    <body style="background:#eee;margin:auto;display:block">

                                        <table border="0" cellspacing="0" cellpadding="0" style="width:100%;background:#fff;max-width:650px;border-radius:4px;margin:2rem auto;padding:2rem">

                                            <tr>

                                                <td colspan="2" style="padding:15px 15px 20px;font-weight:600;text-align:center;font-size:2rem;color:#09a109">Forgot Password Email</td>

                                            </tr>

                                            <tr>

                                                <td style="padding:0 15px 5px;font-size:18px;color:#feba47">Enter the Following Code to Reset a new Password.</td>

                                            </tr>

                                            <tr>

                                                <td style="padding:0 15px 5px;font-size:18px;font-weight:600;color:#feba47">Your code is ' . $arrup['verification_code'] . '</td>

                                            </tr>

                                            <p><em>Note: Sincerely,  This email was sent from an unmonitored email address.Please do not reply to this message.</em></p>

                                        </table>

                                    </body>

                                    </html>';



                        // $config['protocol'] = 'smtp';

                        // $config['smtp_host'] = 'smtp.gmail.com';

                        // $config['smtp_port'] = '465';

                        // $config['smtp_timeout'] = '7';

                        // $config['smtp_user'] = 'info@carolieto.it';

                        // $config['smtp_pass'] = 'Mandeep@123';

                        // $config['charset'] = 'utf-8';

                        // $config['newline'] = "\r\n";

                        // $config['mailtype'] = 'html'; // or html
                        
                        // $config['validation'] = TRUE; // bool whether to validate email or not      



                        $this->email->initialize($config);



                        $this->email->from('info@carolieto.it');

                        $this->email->to($arr['email_id']);

                        $this->email->subject('Email verification code');

                        $this->email->message($html);

                        if ($this->email->send())

                        // if(1)

                        {

                            echo json_encode(array('status' => 'success', 'message' => 'OTP has been sent to ' . $this->input->post('email_id')));

                        } else {

                            echo $this->email->print_debugger();

                            echo json_encode(array('status' => 'error', 'message' => 'Forgot Password code not send.'));

                        }

                    }

                } else {

                    echo json_encode(array('status' => 'error', 'message' => 'This Email ID is not  registered.'));

                }

            } else {

                echo json_encode(array('status' => 'error', 'message' => strip_tags(validation_errors())));

            }

        } else {

            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));

        }

    }



    public function forgot_verify_email()

    {

        error_log(json_encode($_POST));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {



            $this->form_validation->set_error_delimiters('', '');

            $this->form_validation->set_rules('email_id', 'Email ID', 'trim|required|valid_email', array('required' => 'Please enter you Email ID.', 'valid_email' => 'Please enter a valid Email ID'));

            $this->form_validation->set_rules('verification_code', 'Verification Code', 'trim|required|exact_length[6]', array('required' => 'Please enter verification code.', 'exact_length' => 'Invalid varification code.'));



            if ($this->form_validation->run('signup') == true) {

                $res = $this->Crud_model->get_single_data_where('*', 'users', array('email_id' => $this->input->post('email_id'), 'forgot' => 1));

                if ($res) {

                    if ($res->verification_code === $this->input->post('verification_code')) {

                        $arr['status'] = '1';

                        // $arr['verification_code'] = '';

                        // $arr['forgot'] = 0;

                        if ($this->Crud_model->update_data('users', $arr, array('email_id' => $this->input->post('email_id')))) {

                            echo json_encode(

                                array(

                                    'status' => 'success',

                                    'message' => 'email verified successfully.'

                                )

                            );

                        } else {

                            echo json_encode(

                                array(

                                    'status' => 'error',

                                    'message' => 'something went wrong.'

                                )

                            );

                        }

                    } else {

                        echo json_encode(

                            array(

                                'status' => 'error',

                                'message' => 'Invalid verification code.'

                            )

                        );

                    }

                } else {

                    $res = array(

                        'status' => 'error',

                        'message' => 'Email ID is not valid.'

                    );

                    echo json_encode($res);

                }

            } else {

                $res = array(

                    'status' => 'error',

                    'message' => strip_tags(validation_errors())

                );

                echo json_encode($res);

            }



        } else {

            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));

        }

    }



    public function verify_email()

    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->form_validation->set_error_delimiters('', '');

            $this->form_validation->set_rules(

                'email_id',

                'Email ID',

                'trim|required|valid_email',

                array(

                    'required' => 'Please enter your Email ID.',

                    'valid_email' => 'Please enter a valid Email ID.'

                )

            );

            $this->form_validation->set_rules(

                'verification_code',

                'Verification Code',

                'trim|required|exact_length[6]',

                array(

                    'required' => 'Please enter the verification code.',

                    'exact_length' => 'Invalid verification code.'

                )

            );



            if ($this->form_validation->run() === true) {

                $email_id = $this->input->post('email_id');

                $verification_code = $this->input->post('verification_code');



                $res = $this->Crud_model->get_single_data_where('*', 'users', array('email_id' => $email_id));



                if ($res) {

                    if ($res->verification_code === $verification_code) {

                        $update_data = array('status' => 1, 'verification_code' => '');

                        if ($this->Crud_model->update_data('users', $update_data, array('email_id' => $email_id))) {

                            echo json_encode(array('status' => 'success', 'message' => 'Email verified successfully.'));

                        } else {

                            echo json_encode(array('status' => 'error', 'message' => 'An error occurred while updating data.'));

                        }

                    } else {

                        echo json_encode(array('status' => 'error', 'message' => 'Invalid verification code.'));

                    }

                } else {

                    echo json_encode(array('status' => 'error', 'message' => 'Email ID is not registered.'));

                }

            } else {

                echo json_encode(array('status' => 'error', 'message' => strip_tags(validation_errors())));

            }

        } else {

            echo json_encode(array('status' => 'error', 'message' => 'Invalid HTTP Request.'));

        }

    }





    public function update_password()

    {

        error_log(json_encode($_POST));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {



            $this->form_validation->set_error_delimiters('', '');

            $this->form_validation->set_rules('email_id', 'Email ID', 'trim|required|valid_email', array('required' => 'Please enter you Email ID.', 'valid_email' => 'Please enter a valid Email ID'));

            $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]', array('required' => 'Please enter password.', 'min_length' => 'Password min langth must be 6 character.'));

            $this->form_validation->set_rules('verification_code', 'Verification Code', 'trim|required|exact_length[6]', array('required' => 'Please enter verification code.', 'exact_length' => 'Invalid varification code.'));



            if ($this->form_validation->run() == true) {

                $res = $this->Crud_model->get_single_data_where('*', 'users', array('email_id' => $this->input->post('email_id')));

                if ($res) {

                    if ($res->verification_code === $this->input->post('verification_code')) {

                        $arr['password'] = $this->encryption->encrypt($this->input->post('password'));

                        $arr['verification_code'] = '';

                        $arr['forgot'] = '';

                        if ($this->Crud_model->update_data('users', $arr, array('email_id' => $this->input->post('email_id')))) {

                            echo json_encode(

                                array(

                                    'status' => 'success',

                                    'message' => 'Password Updaetd successfully.'

                                )

                            );

                        } else {

                            echo json_encode(

                                array(

                                    'status' => 'error',

                                    'message' => 'something went wrong.'

                                )

                            );

                        }

                    } else {

                        echo json_encode(

                            array(

                                'status' => 'error',

                                'message' => 'Invalid  code.'

                            )

                        );

                    }

                } else {

                    $res = array(

                        'status' => 'error',

                        'message' => 'Email ID is not registered.'

                    );

                    echo json_encode($res);

                }

            } else {

                $res = array(

                    'status' => 'error',

                    'message' => strip_tags(validation_errors())

                );

                echo json_encode($res);

            }



        } else {

            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));

        }

    }



    public function insert_detail()

    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->form_validation->set_error_delimiters('', '');

            $this->form_validation->set_rules('email_id', 'Email ID', 'trim|required|valid_email', array('required' => 'Please enter you Email ID.', 'valid_email' => 'Please enter a valid Email ID'));

            $this->form_validation->set_rules('first_name', 'First Name', 'trim|required', array('required' => 'Please enter your First Name.'));

            $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required', array('required' => 'Please enter your Last Name.'));

            $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'trim|required|exact_length[10]', array('required' => 'Please enter mobile number.', 'exact_length' => 'Please enter valide mobile number.'));

            $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]', array('required' => 'Please enter password.', 'min_length' => 'Password min langth must be 6 character.'));



            if ($this->form_validation->run() == true) {

                $data = $this->Crud_model->get_all_rows_count_where('users', array('email_id' => $this->input->post('email_id')));



                if ($data >= 1) {

                    $arr = array(

                        'first_name' => $this->input->post('first_name'),

                        'last_name' => $this->input->post('last_name'),

                        'mobile_number' => $this->input->post('mobile_number'),

                        'password' => $this->encryption->encrypt($this->input->post('password'))

                    );



                    if ($this->Crud_model->update_data('users', $arr, array('email_id' => $this->input->post('email_id'))) == true) {

                        $res = array(

                            'status' => 'success',

                            'message' => 'registration has been completed.',

                        );

                        echo json_encode($res);

                    } else {

                        $res = array(

                            'status' => 'error',

                            'message' => 'something went wrong.',

                        );

                        echo json_encode($res);

                    }

                } else {

                    $res = array(

                        'status' => 'error',

                        'message' => 'Invalid Email ID.',

                    );

                    echo json_encode($res);

                }

            } else {

                $res = array(

                    'status' => 'error',

                    'message' => strip_tags(validation_errors()),

                );

                echo json_encode($res);

            }

        } else {

            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));

        }

    }



}

