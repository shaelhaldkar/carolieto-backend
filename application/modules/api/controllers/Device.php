<?php
defined('BASEPATH') or exit('No direct script access allowed.');

require('vendor/autoload.php');

class Device extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('auth/Crud_model');
    }
    public function index()
    {
        echo "ok";
    }

    public function devices_add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if ($this->form_validation->run('signup') == true) {
                $arr = array();
                $arr['email_id'] = $this->input->post('email_id');
                $arr['ssid'] = $this->input->post('ssid');
                $arr['device'] = $this->input->post('device'); // device name
                $arr['deviceno'] = $this->input->post('deviceno'); // device name
                $user = $this->Crud_model->insert_data('devices', $arr);
                
                if ($user) {
                    // $server   = '134.209.148.252';
                    // $port     = 1883;
                    // $clientId = rand(5, 15);
                    // $username = 'carolieto';
                    // $password = 'c545b80bada39a160759d24d758135ec';
                    // $clean_session = false;

                    // $connectionSettings  = new ConnectionSettings();
                    // $connectionSettings
                    // ->setUsername($username)
                    // ->setPassword($password)
                    // ->setKeepAliveInterval(60)
                    // ->setLastWillTopic('carolieto/test/last-will')
                    // ->setLastWillMessage('client disconnect')
                    // ->setLastWillQualityOfService(1);


                    // $mqtt = new MqttClient($server, $port, $clientId);

                    // $mqtt->connect($connectionSettings, $clean_session);
                    // // printf("client connected\n");

                    // $payload = array(
                    //     'protocol' => 'tcp',
                    //     'date' => date('Y-m-d H:i:s'),
                    //     'email_id' => $this->input->post('email_id'),
                    //     'ssid' => $this->input->post('ssid'),
                    //     'device' => $this->input->post('device'),
                    //     'deviceno' => $this->input->post('deviceno'),
                    // );
                    // $mqtt->publish(
                    //     '/PUB/'.$this->db->insert_id(),
                    //     json_encode($payload),
                    //     0,
                    //     true
                    // );
                    // printf("msg $i send\n");

                    echo json_encode(array('status' => 'success', 'message' => 'success Insert Data', 'data' => $this->db->insert_id()));



                } else {
                    echo json_encode(array('status' => 'error', 'message' => 'Email ID is not registered.'));
                    exit;
                }
            } else {
                echo json_encode(array('status' => 'error', 'message' => strip_tags(validation_errors())));
                exit;
            }
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));
            exit;
        }
    }

    public function addDevice()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = json_decode(trim(file_get_contents('php://input')), true);

            $fp = fopen("logs.txt", "w+");
            fwrite($fp, json_encode($_POST) . "\n");
            fwrite($fp, "===========\n\n");

            $this->form_validation->set_rules('user_id', 'User Id', 'required');
            $this->form_validation->set_rules('ssid', 'SSID', 'required');
            $this->form_validation->set_rules('device', 'Device', 'required');
            $this->form_validation->set_rules('deviceno', 'Device No', 'required');
            $this->form_validation->set_rules('noofflow', 'No Of Flow', 'required');
            $this->form_validation->set_rules('rgb', 'RGB', 'required');
            $this->form_validation->set_rules('tempController', 'Temp. Controller', 'required');
            $this->form_validation->set_rules('steamAvailable', 'Steam Available', 'required');

            if ($this->form_validation->run() == true) {
                $user = $this->Crud_model->get_single_data_where('*', 'device', array('deviceno' => $this->input->post('deviceno')));

                if ($user) {
                    echo json_encode(array('status' => 'error', 'message' => 'This Device No already exists.', 'data' => []));
                    exit;
                }

                $arr = array();
                $arr['user_id'] = $this->input->post('user_id');
                $arr['ssid'] = $this->input->post('ssid');
                $arr['device'] = $this->input->post('device'); // device name
                $arr['deviceno'] = $this->input->post('deviceno');
                $arr['noofflow'] = $this->input->post('noofflow');
                $arr['rgb'] = $this->input->post('rgb');
                $arr['tempController'] = $this->input->post('tempController');
                $arr['steamAvailable'] = $this->input->post('steamAvailable');
                $arr['created_at'] = date('Y-m-d H:i:s');
                $arr['updated_at'] = date('Y-m-d H:i:s');
                $user = $this->Crud_model->insert_data('device', $arr);

                $deviceid = $this->db->insert_id();

                $arr = array();
                $arr['deviceid'] = $this->input->post('deviceno');
                $arr['sh1'] = 0;
                $arr['sh2'] = 0;
                $arr['sh3'] = 0;
                $arr['sh4'] = 0;
                $arr['sh5'] = 0;
                $arr['sh6'] = 0;
                $arr['ShTemp'] = 16;
                $arr['ShTimer'] = 0;
                $arr['STTemp'] = 16;
                $arr['STTimer'] = 0;
                $arr['HueH'] = 0;
                $arr['st'] = 0;
                $arr['br'] = 0;
                $arr['updated_at'] = date('Y-m-d H:i:s');
                $user = $this->Crud_model->insert_data('device_status', $arr);

                foreach ($this->input->post('flows') as $flow) {
                    $arr = array();
                    $arr['device_id'] = $deviceid;
                    $arr['icon'] = $flow['icon'];
                    $arr['name'] = $flow['name'];
                    $arr['created_at'] = date('Y-m-d H:i:s');
                    $arr['updated_at'] = date('Y-m-d H:i:s');
                    $user = $this->Crud_model->insert_data('device_flows', $arr);
                }

                if ($user) {
                    /* $host = '134.209.148.252';
                    $port = 1883;
                    $clientId = 'php_mqtt_client';
                    $username = 'carolieto'; // Replace with your MQTT broker username
                    $password = 'c545b80bada39a160759d24d758135ec'; // Replace with your MQTT broker password

                    $mqtt = new Bluerhinos\phpMQTT($host, $port, $clientId);

                    if ($mqtt->connect(true, null, $username, $password)) {
                        // Subscribe to a topic
                        $topic = '/PUB/'.$this->db->insert_id();
                        $mqtt->publish($topic, '{"sh1":1}', 0, false);

                        $mqtt->close(); */

                    echo json_encode(array('status' => 'success', 'message' => 'success Insert Data', 'data' => $deviceid));
                    /* } else {
                        echo "Failed to connect to MQTT broker\n";

                        echo json_encode(array('status'=>'success','message'=>'Failed to publish device','data'=>$this->db->insert_id()));
                    }                    
                       */


                } else {
                    echo json_encode(array('status' => 'error', 'message' => 'Email ID is not registered.'));
                    exit;
                }
            } else {
                echo json_encode(array('status' => 'error', 'message' => strip_tags(validation_errors())));
                exit;
            }
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));
            exit;
        }
    }

    public function checkDevice()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST = json_decode(trim(file_get_contents('php://input')), true);

            // $fp = fopen("logs.txt", "w+");
            // fwrite($fp, json_encode($_POST)."\n");
            // fwrite($fp, "===========\n\n");

            // $this->form_validation->set_rules('user_id', 'User Id', 'required');
            $this->form_validation->set_rules('deviceno', 'Device No', 'required');

            if ($this->form_validation->run() == true) {
                $user = $this->Crud_model->get_single_data_where('*', 'device', array('deviceno' => $this->input->post('deviceno')));

                if ($user) {
                    echo json_encode(array('status' => 'error', 'message' => 'This Device No already exists.', 'data' => $user));
                    exit;
                } else {
                    echo json_encode(array('status' => 'success', 'message' => 'Device No is valid.'));
                    exit;
                }
            } else {
                echo json_encode(array('status' => 'error', 'message' => strip_tags(validation_errors())));
                exit;
            }
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));
            exit;
        }
    }

    public function getdevices()
    {
        // echo "OK";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // $email_id = $this->input->post('email_id');
            $UserID = $this->input->post('UserID');
            $user = $this->Crud_model->get_single_data_where('*', 'users', array('id' => $UserID));

            if (!$user) {
                echo json_encode(array('status' => 'error', 'message' => 'Invalid user.', 'data' => []));
                exit;
            }


            $user = $this->Crud_model->get_all_data_where('*', 'devices', array('email_id' => $user->email_id, 'deviceid!=' => ''));

            foreach ($user as $u) {
                $u->status = $this->Crud_model->get_single_data_where('sh1,sh2,sh3,sh4,sh5,sh6,ShTemp,ShTimer,STTemp,STTimer,HueH,st,br', 'device_status', array('deviceid' => $u->deviceno));
                if (!$u->status) {
                    $u->status = ["sh1" => "0", "sh2" => "0", "sh3" => "0", "sh4" => "0", "sh5" => "0", "sh6" => "0", "ShTemp" => "16", "ShTimer" => "0", "STTemp" => "16", "STTimer" => "0", "HueH" => "0.00", "st" => "0", "br" => "0"];
                }
            }

            if ($user) {
                header('Content-Type: application/json');
                echo json_encode(array('status' => 'success', 'message' => '', 'data' => $user));

                exit;


            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Email ID is not registered.', 'data' => []));
                exit;
            }

        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));
            exit;
        }
    }

    public function get_devices()
    {
        // echo "OK";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // $email_id = $this->input->post('email_id');
            $UserID = $this->input->post('UserID');
            $user = $this->Crud_model->get_single_data_where('*', 'users', array('id' => $UserID));

            if (!$user) {
                echo json_encode(array('status' => 'error', 'message' => 'Invalid user.', 'data' => []));
                exit;
            }


            $user = $this->Crud_model->get_all_data_where('*', 'device', array('user_id' => $UserID, 'device!=' => ''));

            if (!$user) {
                echo json_encode(array('status' => 'error', 'message' => 'No devices found.', 'data' => []));
                exit;
            }

            foreach ($user as $u) {
                $u->status = $this->Crud_model->get_single_data_where('sh1,sh2,sh3,sh4,sh5,sh6,ShTemp,ShTimer,STTemp,STTimer,HueH,st,br', 'device_status', array('deviceid' => $u->deviceno));
                if (!$u->status) {
                    $u->status = ["sh1" => "0", "sh2" => "0", "sh3" => "0", "sh4" => "0", "sh5" => "0", "sh6" => "0", "ShTemp" => "16", "ShTimer" => "0", "STTemp" => "16", "STTimer" => "0", "HueH" => "0.00", "st" => "0", "br" => "0"];
                }
                $u->flows = $this->Crud_model->get_all_data_where('*', 'device_flows', array('device_id' => $u->id), 'id ASC');
                // echo $this->db->last_query();exit;
            }

            if ($user) {
                header('Content-Type: application/json');
                echo json_encode(array('status' => 'success', 'message' => '', 'data' => $user));

                exit;


            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Email ID is not registered.', 'data' => []));
                exit;
            }

        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));
            exit;
        }
    }

    public function setdevices()
    {
        // echo "OK";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->form_validation->set_rules('id', 'ID', 'required');
            $this->form_validation->set_rules('device', 'Device', 'required');
            if ($this->form_validation->run() == true) {
                $id = $this->input->post('id');
                $arr = array();
                $arr['device'] = $this->input->post('device');

                $user = $this->Crud_model->update_data('device', $arr, array('id' => $id));
                if ($user) {

                    echo json_encode(array('status' => 'success', 'message' => 'success Update'));

                    exit;


                } else {
                    echo json_encode(array('status' => 'error', 'message' => 'Email ID is not registered.'));
                    exit;
                }
            } else {
                echo json_encode(array('status' => 'error', 'message' => strip_tags(validation_errors())));
                exit;
            }
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));
            exit;
        }
    }

    public function updatedevice()
    {
        // echo "OK";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->form_validation->set_rules('id', 'ID', 'required');
            $this->form_validation->set_rules('device', 'Device', 'required');
            $this->form_validation->set_rules('icon', 'Device Number', 'required');
            if ($this->form_validation->run() == true) {
                $id = $this->input->post('id');
                $arr = array();
                $arr['device'] = $this->input->post('device');
                $arr['icon'] = $this->input->post('icon');

                $user = $this->Crud_model->update_data('device', $arr, array('id' => $id));
                if ($user) {


                    if ($this->Crud_model->get_all_rows_count_where('device', array('id' => $id, 'deviceno' => @$this->Crud_model->get_single_data_where('deviceno', 'device', array('id' => $id))->deviceno, 'device' => @$this->Crud_model->get_single_data_where('device', 'device', array('id' => $id))->device)) > 1) {
                        $this->Crud_model->delete_data('devices', array('id' => $id));
                        echo json_encode(array('status' => 'error', 'message' => 'Device Already Mapped'));

                        exit;
                    } else {
                        echo json_encode(array('status' => 'success', 'message' => 'success Update'));

                        exit;
                    }

                } else {
                    echo json_encode(array('status' => 'error', 'message' => 'Email ID is not registered.'));
                    exit;
                }
            } else {
                echo json_encode(array('status' => 'error', 'message' => strip_tags(validation_errors())));
                exit;
            }
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));
            exit;
        }
    }
    public function deletedevices($id = '')
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->form_validation->set_rules('id', 'ID', 'required');
            if ($this->form_validation->run() == true) {
                $id = $this->input->post('id');

                $device = $this->Crud_model->get_single_data_where('*', 'device', array('id' => $id));
                $this->db->where('id', $id);
                if ($this->db->delete('device')) {

                    $this->db->where('device_id', $id);
                    $this->db->delete('device_flows');

                    if ($device) {
                        $this->db->where('deviceid', @$device->deviceno);
                        $this->db->delete('device_status');
                    }

                    echo json_encode(array('status' => 'success', 'message' => 'deleted successfully.'));
                    exit;

                } else {
                    $rtData = array('status' => 'F', 'message' => 'Failed to delete devices. Check Detail and Try Again.');
                    echo json_encode(array('status' => 'error', 'message' => 'Failed to delete . Check Detail and Try Again.'));
                    exit;
                }

            } else {
                echo json_encode(array('status' => 'error', 'message' => strip_tags(validation_errors())));
                exit;
            }
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));
            exit;
        }


    }
    public function setstatus()
    {
        // echo "OK";
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $email_id = $this->input->get('email_id');
            $user = $this->Crud_model->get_single_data_where('id,first_name,last_name,mobile_number,email_id,password', 'users', array('email_id' => $email_id));

            if ($user) {
                $arr['devicestatus'] = '1';
                $arr['devicestatusupdate'] = date("Y-m-d h:i:s");
                if ($this->Crud_model->update_data('users', $arr, array('email_id' => $this->input->get('email_id')))) {
                    //  echo $this->db->last_query();
                    $user = $this->Crud_model->get_single_data_where('device1 as d1,device2 as d2,device3 as d3,device4 as d4,device5 as d5,device6 as d6,watertemp as wt,steamtemp as st,rgb as c,rgbbrigthness as b,disco as d', 'devices', array('email_id' => $this->input->get('email_id')));
                    if ($this->Crud_model->get_all_rows_count_where('devices', array("device1" => 0, "device2" => 0, "device3" => 0, "device4" => 0, "device5" => 0, "device6" => 0, 'email_id' => $this->input->get('email_id')))) {
                        $dd[] = 'os';
                    } else {
                        $dd[] = 'ok';
                    }
                    //   echo $this->db->last_query();
                    foreach ($user as $key => $val) {
                        if ($key == "wt" or $key == "st" or $key == "c" or $key == "b" or $key == "d") {
                            $dd[] = 'Z';
                            if ($key == "c") {
                                list($r, $g, $b) = sscanf($val, "#%02x%02x%02x");

                                $dd[] = str_pad($r, 3, '0', STR_PAD_LEFT) . str_pad($g, 3, '0', STR_PAD_LEFT) . str_pad($b, 3, '0', STR_PAD_LEFT);
                            } else {
                                $dd[] = $val;
                            }
                        } else {
                            $dd[] = $val;
                        }
                    }
                    $dd[] = 'N';
                    //  print_r($dd);
                    echo implode('', $dd);
                    // echo "ok111111Z20Z30Z234323Z10N";
                    //   echo json_encode(array(
                    //                 's'=>'ok',
                    //                 'd'=>$user
                    //             ));
                } else {
                    echo json_encode(
                        array(
                            'status' => 'error',
                            'message' => 'something went wrong.'
                        )
                    );
                }

            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Email ID is not registered.'));
                exit;
            }

        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));
            exit;
        }
    }
    public function setdevice()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $email_id = $this->input->get('email_id');
            $deviceid = $this->input->get('deviceid');
            $user = $this->Crud_model->get_single_data_where('*', 'users', array('email_id' => $email_id));

            if ($user) {
                $arr['deviceid'] = $deviceid;
                $arr['devicestatusupdate'] = date("Y-m-d h:i:s");
                //  print_r($this->Crud_model->query("select id from tbl_devices order by id limit 1"));
                if ($this->Crud_model->update_data('devices', $arr, array('id' => $this->Crud_model->query("select id from tbl_devices order by id desc limit 1")[0]->id))) {

                    echo json_encode(
                        array(
                            'status' => 'success',
                            'message' => 'Added'
                        )
                    );
                } else {
                    echo json_encode(
                        array(
                            'status' => 'Error',
                            'message' => 'Not  Added'
                        )
                    );
                }
                //    echo $this->db->last_query();

            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Email ID is not registered.'));
                exit;
            }

        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Http Request.'));
            exit;
        }
    }

}
