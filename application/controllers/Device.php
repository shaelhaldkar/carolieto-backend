<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Device extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        $this->load->model('auth/Crud_model');
    }

	public function index()
	{
		$this->load->view('form');
	}

	public function delete()
	{
		$user = $this->Crud_model->get_single_data_where('*', 'device', array('deviceno'=>$this->input->post('deviceno')));

		if($user)
		{
			$this->db->where('deviceno', $this->input->post('deviceno'));
        	$this->db->delete('device');

			echo json_encode(array('status'=>'success','message'=>'Device deleted successfully.'));
        	exit;
		}
		else{
			echo json_encode(array('status'=>'error','message'=>'Invalid device number.'));
        	exit;
		}
	}
}
