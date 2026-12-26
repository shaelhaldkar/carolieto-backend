<?php
defined('BASEPATH') OR exit('No direct script access allowed.');

class Signin extends Api_Controller{
 public function __construct()
    {
        parent::__construct();
        $this->load->model('auth/Crud_model');
    }
    public function index()
    {
       // echo "OK";
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $email_id = $this->input->post('email_id');
            $password = $this->input->post('password');
            $this->form_validation->set_error_delimiters('','');
            if($this->form_validation->run('login') == true)
            {
                $user = $this->Crud_model->get_single_data_where('id,user_key,first_name,last_name,mobile_number,email_id,password', 'users', array('email_id'=>$email_id));
              // error_log($this->db->last_query());
               if($user)
                {
                    if($this->encryption->decrypt($user->password) === $password)
                    {
                        echo json_encode(array('status'=>'success','message'=>'', 'data'=>$user));
            		    exit;
                    }else{
                        echo json_encode(array('status'=>'error','message'=>'Invalid Password.'));
            		    exit;
                    }

                }else{
                    echo json_encode(array('status'=>'error','message'=>'Email ID is not registered.'));
        		    exit;
                }
            }else{
                echo json_encode(array('status'=>'error','message'=>strip_tags(validation_errors())));
    		    exit;
            }
        }else{
            echo json_encode(array('status'=>'error','message'=>'Invalid Http Request.'));
            exit;
        }
    }
 public function getstatus()
    {
       // echo "OK";
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {

            $email_id = $this->input->post('email_id');
          

            $this->form_validation->set_error_delimiters('','');
            if($this->form_validation->run('signup') == true)
            {
                $user = $this->Crud_model->get_single_data_where('devicestatus', 'users', array('email_id'=>$email_id));
              // error_log($this->db->last_query());
               if($user)
                {
                   
                        echo json_encode(array('status'=>'success','message'=>'', 'data'=>$user));
            		 
            		    exit;
                  

                }else{
                    echo json_encode(array('status'=>'error','message'=>'Email ID is not registered.'));
        		    exit;
                }
            }else{
                echo json_encode(array('status'=>'error','message'=>strip_tags(validation_errors())));
    		    exit;
            }
        }else{
            echo json_encode(array('status'=>'error','message'=>'Invalid Http Request.'));
            exit;
        }
    }
    
    // get device data Api

    //end 
    // insert data Api
    

    //end insert Api
    
    //update
    
//  public function devicesupdate($id)
//     {
//         if($_SERVER['REQUEST_METHOD'] === 'POST')
//         {
//             $id=$this->input->post('ssid');
//             if($this->form_validation->run('signup') == true)
//             {
//                 $arr =array();
//                 $arr['device'] = $this->input->post('device');
//                 $user = $this->Crud_model->update_data('devices',$arr,array('ssid'=>$id));
             
//               if($user)
//                 {
                   
//                         echo json_encode(array('status'=>'success','message'=>'success Inser Data'));
            		 
//             		    exit;
                  

//                 }else{
//                     echo json_encode(array('status'=>'error','message'=>'Email ID is not registered.'));
//         		    exit;
//                 }
//             }else{
//                 echo json_encode(array('status'=>'error','message'=>strip_tags(validation_errors())));
//     		    exit;
//             }
//         }else{
//             echo json_encode(array('status'=>'error','message'=>'Invalid Http Request.'));
//             exit;
//         }
//     }
    
    //end



}
