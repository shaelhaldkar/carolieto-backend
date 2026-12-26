<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Unsubscribe extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('auth/Crud_model');
    }

    public function index()
    {
        $data = array(
            'status' => '',
            'message' => '',
            'email_id' => ''
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email_id = trim((string) $this->input->post('email_id'));
            $data['email_id'] = $email_id;

            $this->form_validation->set_error_delimiters('', '');
            $this->form_validation->set_rules('email_id', 'Email ID', 'trim|required|valid_email', array(
                'required' => 'Please enter your Email ID.',
                'valid_email' => 'Please enter a valid Email ID.'
            ));

            if ($this->form_validation->run() == true) {
                $user = $this->Crud_model->get_single_data_where('*', 'users', array('email_id' => $email_id));

                if ($user) {
                    $this->db->trans_start();

                    $devices = $this->Crud_model->get_all_data_where('id,deviceno', 'device', array('user_id' => $user->id));
                    foreach ($devices as $device) {
                        $this->Crud_model->delete_data('device_flows', array('device_id' => $device->id));
                        if (!empty($device->deviceno)) {
                            $this->Crud_model->delete_data('device_status', array('deviceid' => $device->deviceno));
                        }
                    }

                    $this->Crud_model->delete_data('device', array('user_id' => $user->id));

                    if ($this->db->table_exists('devices')) {
                        $this->Crud_model->delete_data('devices', array('email_id' => $email_id));
                    }

                    $this->Crud_model->delete_data('users', array('id' => $user->id));

                    $this->db->trans_complete();

                    if ($this->db->trans_status()) {
                        $data['status'] = 'success';
                        $data['message'] = 'Account and associated devices deleted successfully.';
                        $data['email_id'] = '';
                    } else {
                        $data['status'] = 'error';
                        $data['message'] = 'Failed to delete account. Please try again.';
                    }
                } else {
                    $data['status'] = 'error';
                    $data['message'] = 'Account not found.';
                }
            } else {
                $data['status'] = 'error';
                $data['message'] = strip_tags(validation_errors());
            }
        }

        $this->load->view('unsubscribe', $data);
    }
}
