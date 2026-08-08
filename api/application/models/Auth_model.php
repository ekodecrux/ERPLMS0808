<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Auth_model extends CI_Model
{

    public $client_service = "smartschool";
    public $auth_key       = "schoolAdmin@";
	public $security_authentication_flag = 0;
	
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('user_model', 'setting_model', 'student_model'));
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->load->database();

        // $input_data = file_get_contents('php://input');

        // $params = json_decode($input_data, true);

        // $school_id = $params['schoolId'];

        // if($school_id != 1000){

        //     $this->switchDatabase($school_id);
        // }
    }

    public function check_auth_client(){

        $client_service = $this->input->get_request_header('Client-Service', true);
        $auth_key       = $this->input->get_request_header('Auth-Key', true);
        
        if ($client_service == $this->client_service && $auth_key == $this->auth_key) {
            
            return true;
        
        } else {
            
            return json_output(401, array('status' => 401, 'message' => 'Unauthorized.'));
        }
    }

    // public function login($username, $password, $app_key){

    //     $this->db->select('id, username, password, role, is_active');
    //     $this->db->from('users');
    //     $this->db->where('username', $username);
    //     $this->db->where('password', $password);
    //     $this->db->limit(1);
    //     $q = $this->db->get();

    //     if ($q->num_rows() == 0) {
            
    //         return array('status' => 401, 'message' => 'Invalid Username or Password');
        
    //     } else {
            
    //         $q = $q->row();

    //         if ($q->is_active == "yes") {
                
    //             if ($q->role == "student") {

    //                 $result = $this->user_model->read_user_information($q->id);
                    
    //                 if ($result != false) {
                        
    //                     $setting_result = $this->setting_model->get();

    //                     if ($result->role == "student") {

    //                         $last_login = date('Y-m-d H:i:s');
    //                         $token      = $this->getToken();
    //                         $expired_at = date("Y-m-d H:i:s", strtotime('+8760 hours'));
                            
    //                         $this->db->trans_start();
    //                         $this->db->insert('users_authentication', array('users_id' => $q->id, 'token' => $token, 'expired_at' => $expired_at));

    //                         $updateData = array('app_key' => $app_key);

    //                         $this->db->where('id', $result->user_id);
    //                         $this->db->update('students', $updateData);
                            
    //                         $fullname     = getFullName($result->firstname, $result->middlename, $result->lastname, $setting_result[0]['middlename'], $setting_result[0]['lastname']);
    //                         $session_data = array(
    //                             'id'              => $result->id,
    //                             'student_id'      => $result->user_id,
    //                             'role'            => $result->role,
    //                             'username'        => $fullname,
    //                             'class'           => $result->class,
    //                             'section'         => $result->section,
    //                             'date_format'     => $setting_result[0]['date_format'],
    //                             'currency_symbol' => $setting_result[0]['currency_symbol'],
    //                             'timezone'        => $setting_result[0]['timezone'],
    //                             'sch_name'        => $setting_result[0]['name'],
    //                             'language'        => array('lang_id' => $setting_result[0]['lang_id'], 'language' => $setting_result[0]['language']),
    //                             'is_rtl'          => $setting_result[0]['is_rtl'],
    //                             'theme'           => $setting_result[0]['theme'],
    //                             'image'           => $result->image,
    //                             'start_week'      => $setting_result[0]['start_week'],
    //                         );

    //                         $this->session->set_userdata('student', $session_data);
                            
    //                         if ($this->db->trans_status() === false) {
                                
    //                             $this->db->trans_rollback();

    //                             return array('status' => 500, 'message' => 'Internal server error.');
                            
    //                         } else {
                                
    //                             $this->db->trans_commit();
    //                             return array('status' => 200, 'message' => 'Successfully login.', 'id' => $q->id, 'token' => $token, 'role' => $q->role, 'record' => $session_data);
    //                         }
    //                     }
    //                 }
                
    //             } else if ($q->role == "parent") {
                    
    //                 $login_post = array(
    //                     'username' => $username,
    //                     'password' => $password,
    //                 );

    //                 $result         = $this->user_model->checkLoginParent($login_post);
    //                 $setting_result = $this->setting_model->get();
                    
    //                 if ($result[0]->role == "parent") {

    //                     $last_login = date('Y-m-d H:i:s');
    //                     $token      = $this->getToken();
    //                     $expired_at = date("Y-m-d H:i:s", strtotime('+8760 hours'));

    //                     $this->db->insert('users_authentication', array('users_id' => $q->id, 'token' => $token, 'expired_at' => $expired_at));

    //                     if ($result[0]->guardian_relation == "Father") {
    //                         $image = $result[0]->father_pic;
    //                     } else if ($result[0]->guardian_relation == "Mother") {
    //                         $image = $result[0]->mother_pic;
    //                     } else {
    //                         $image = $result[0]->guardian_pic;
    //                     }

    //                     $session_data = array(
    //                         'id'              => $result[0]->id,
    //                         'role'            => $result[0]->role,
    //                         'username'        => $result[0]->guardian_name,
    //                         'date_format'     => $setting_result[0]['date_format'],
    //                         'timezone'        => $setting_result[0]['timezone'],
    //                         'sch_name'        => $setting_result[0]['name'],
    //                         'currency_symbol' => $setting_result[0]['currency_symbol'],
    //                         'language'        => array('lang_id' => $setting_result[0]['lang_id'], 'language' => $setting_result[0]['language']),
    //                         'is_rtl'          => $setting_result[0]['is_rtl'],
    //                         'theme'           => $setting_result[0]['theme'],
    //                         'image'           => $image,
    //                         'start_week'      => $setting_result[0]['start_week'],
    //                     );

    //                     $user_id        = ($result[0]->id);
    //                     $students_array = $this->student_model->read_siblings_students($user_id);
    //                     $child_student  = array();
    //                     $update_student = array();
                        
    //                     foreach ($students_array as $std_key => $std_val) {
                            
    //                         $child = array(
    //                             'student_id' => $std_val->id,
    //                             'class'      => $std_val->class,
    //                             'section'    => $std_val->section,
    //                             'class_id'   => $std_val->class_id,
    //                             'section_id' => $std_val->section_id,
    //                             'name'       => $std_val->firstname . " " . $std_val->lastname,
    //                             'image'      => $std_val->image,
    //                         );
                            
    //                         $child_student[] = $child;
    //                         $stds            = array(
    //                             'id'             => $std_val->id,
    //                             'parent_app_key' => $app_key,
    //                         );

    //                         $update_student[] = $stds;
    //                     }

    //                     if (!empty($update_student)) {
                            
    //                         $this->db->update_batch('students', $update_student, 'id');
    //                     }

    //                     $session_data['parent_childs'] = $child_student;
    //                     $this->session->set_userdata('student', $session_data);

    //                     return array('status' => 200, 'message' => 'Successfully login.', 'id' => $q->id, 'token' => $token, 'role' => $q->role, 'record' => $session_data);
    //                 }
    //             }
    //         } else {
    //             return json_output(401, array('status' => 401, 'message' => 'Your account is disabled please contact to administrator'));
    //         }
    //     }
    // }
    //adding
    public function login($username, $password, $app_key)
{
    $this->db->select('id, username, password, role, is_active');
    $this->db->from('users');
    $this->db->where('username', $username);
    $this->db->where('password', $password);
    $this->db->limit(1);
    $q = $this->db->get();

    if ($q->num_rows() == 0) {
        return array('status' => 401, 'message' => 'Invalid Username or Password');
    } else {
        $q = $q->row();

        if ($q->is_active != "yes") {
            return array('status' => 401, 'message' => 'Your account is disabled please contact administrator');
        }

        // ==================== STUDENT LOGIN ====================
        if ($q->role == "student") {
            $result = $this->user_model->read_user_information($q->id);
            if ($result != false) {
                $setting_result = $this->setting_model->get();

                $last_login = date('Y-m-d H:i:s');
                $token      = $this->getToken();
                $expired_at = date("Y-m-d H:i:s", strtotime('+8760 hours'));

                $this->db->trans_start();
                $this->db->insert('users_authentication', array(
                    'users_id' => $q->id,
                    'token'    => $token,
                    'expired_at' => $expired_at
                ));

                // ✅ Update app_key for this student + siblings
                $siblings = $this->student_model->read_siblings_students($result->parent_id);
                $update_students = array();
                foreach ($siblings as $sibling) {
                    $update_students[] = array(
                        'id'      => $sibling->id,
                        'app_key' => $app_key
                    );
                }
                if (!empty($update_students)) {
                    $this->db->update_batch('students', $update_students, 'id');
                }

                $fullname = getFullName(
                    $result->firstname,
                    $result->middlename,
                    $result->lastname,
                    $setting_result[0]['middlename'],
                    $setting_result[0]['lastname']
                );

                $session_data = array(
                    'id'              => $result->id,
                    'student_id'      => $result->user_id,
                    'role'            => $result->role,
                    'username'        => $fullname,
                    'class'           => $result->class,
                    'section'         => $result->section,
                    'date_format'     => $setting_result[0]['date_format'],
                    'currency_symbol' => $setting_result[0]['currency_symbol'],
                    'timezone'        => $setting_result[0]['timezone'],
                    'sch_name'        => $setting_result[0]['name'],
                    'language'        => array('lang_id' => $setting_result[0]['lang_id'], 'language' => $setting_result[0]['language']),
                    'is_rtl'          => $setting_result[0]['is_rtl'],
                    'theme'           => $setting_result[0]['theme'],
                    'image'           => $result->image,
                    'start_week'      => $setting_result[0]['start_week'],
                );

                $this->session->set_userdata('student', $session_data);

                $this->db->trans_complete();
                if ($this->db->trans_status() === false) {
                    return array('status' => 500, 'message' => 'Internal server error.');
                } else {
                    return array('status' => 200, 'message' => 'Successfully login.', 'id' => $q->id, 'token' => $token, 'role' => $q->role, 'record' => $session_data);
                }
            }
        }

        // ==================== PARENT LOGIN ====================
        else if ($q->role == "parent") {
            $login_post = array('username' => $username, 'password' => $password);
            $result = $this->user_model->checkLoginParent($login_post);
            $setting_result = $this->setting_model->get();

            if ($result[0]->role == "parent") {
                $last_login = date('Y-m-d H:i:s');
                $token      = $this->getToken();
                $expired_at = date("Y-m-d H:i:s", strtotime('+8760 hours'));

                $this->db->insert('users_authentication', array(
                    'users_id' => $q->id,
                    'token'    => $token,
                    'expired_at' => $expired_at
                ));

                // Select parent image
                if ($result[0]->guardian_relation == "Father") {
                    $image = $result[0]->father_pic;
                } else if ($result[0]->guardian_relation == "Mother") {
                    $image = $result[0]->mother_pic;
                } else {
                    $image = $result[0]->guardian_pic;
                }

                $session_data = array(
                    'id'              => $result[0]->id,
                    'role'            => $result[0]->role,
                    'username'        => $result[0]->guardian_name,
                    'date_format'     => $setting_result[0]['date_format'],
                    'timezone'        => $setting_result[0]['timezone'],
                    'sch_name'        => $setting_result[0]['name'],
                    'currency_symbol' => $setting_result[0]['currency_symbol'],
                    'language'        => array('lang_id' => $setting_result[0]['lang_id'], 'language' => $setting_result[0]['language']),
                    'is_rtl'          => $setting_result[0]['is_rtl'],
                    'theme'           => $setting_result[0]['theme'],
                    'image'           => $image,
                    'start_week'      => $setting_result[0]['start_week'],
                );

                $user_id = $result[0]->id;
                $students_array = $this->student_model->read_siblings_students($user_id);

                $child_student = array();
                $update_student = array();

                foreach ($students_array as $std_val) {
                    $child_student[] = array(
                        'student_id' => $std_val->id,
                        'class'      => $std_val->class,
                        'section'    => $std_val->section,
                        'class_id'   => $std_val->class_id,
                        'section_id' => $std_val->section_id,
                        'name'       => $std_val->firstname . " " . $std_val->lastname,
                        'image'      => $std_val->image,
                    );

                    // ✅ Update both parent_app_key and app_key for children
                    $update_student[] = array(
                        'id'             => $std_val->id,
                        'parent_app_key' => $app_key,
                        'app_key'        => $app_key
                    );
                }

                if (!empty($update_student)) {
                    $this->db->update_batch('students', $update_student, 'id');
                }

                $session_data['parent_childs'] = $child_student;
                $this->session->set_userdata('student', $session_data);

                return array('status' => 200, 'message' => 'Successfully login.', 'id' => $q->id, 'token' => $token, 'role' => $q->role, 'record' => $session_data);
            }
        }
    }
}

    //end
    public function getByEmail($email)
    {
        $this->db->select('staff.*,languages.language,languages.id as language_id');
        $this->db->from('staff')->join('languages', 'languages.id=staff.lang_id', 'left');
        $this->db->where('email', $email);
        $query = $this->db->get();
        
        if ($query->num_rows() == 1) {
            
            return $query->row();
        
        } else {
            
            return false;
        }
    }
    
    public function staff_login($username, $password, $app_key)
    {

        // $this->db->select('*');
        // $this->db->from('staff');
        // $this->db->where('email', $username);
        // $this->db->where('password', $password);
        // $this->db->limit(1);
        // $q = $this->db->get();

        $record = $this->getByEmail($username);

        if(!empty($record)) {
            
            $pass_verify = $this->enc_lib->passHashDyc($password, $record->password);
            
            if ($pass_verify) {
                
                // $roles = $this->staffroles_model->getStaffRoles($record->id);
                // $record->roles = array($roles[0]->name => $roles[0]->role_id);
              
                $this->db->select('vehicles.school_id,staff_roles.*,roles.name');
                $this->db->from('staff_roles');
                $this->db->join('roles', 'roles.id = staff_roles.role_id', 'inner');
                $this->db->join('vehicles', 'vehicles.staff_id = staff_roles.staff_id');
                $this->db->where('staff_roles.staff_id', $record->id);
                $query = $this->db->get();
                
                $r =  $query->result();

                $school_id = $r[0]->school_id;
                
                $roles = array($r[0]->name => $r[0]->role_id);
                    
                $q = $record;
                // print_r($q);exit;

                if ($q->is_active == "1") {
                
                    $result = $this->user_model->read_user_information($q->id);
                   
                    $setting_result = $this->setting_model->get();

                    $last_login = date('Y-m-d H:i:s');
                    $updated_at = date("Y-m-d");
                    $token      = $this->getToken();
                    $expired_at = date("Y-m-d H:i:s", strtotime('+8760 hours'));
                    $this->db->trans_start();
                    $this->db->insert('users_authentication', array('users_id' => $q->id, 'token' => $token, 'expired_at' => $expired_at, 'updated_at' => $updated_at));

                    $updateData = array('fcm_token' => $app_key);
                    $this->db->where('id', $q->id);
                    $this->db->update('staff', $updateData);
                    $this->db->trans_complete(); 
                            
                    $fullname = getFullName($q->name, $result->father_name, $result->surname, $setting_result[0]['middlename'], $setting_result[0]['lastname']);
                            
                    $session_data = array(
                                'id'              => $q->id,
                                'username'        => $fullname,
                                'email'           => $q->email,
                                'date_format'     => $setting_result[0]['date_format'],
                                'currency_symbol' => $setting_result[0]['currency_symbol'],
                                'timezone'        => $setting_result[0]['timezone'],
                                'sch_name'        => $setting_result[0]['name'],
                                'language'        => array('lang_id' => $setting_result[0]['lang_id'], 'language' => $setting_result[0]['language']),
                                'is_rtl'          => $setting_result[0]['is_rtl'],
                                'theme'           => $setting_result[0]['theme'],
                                'image'           => $q->image,
                                'start_week'      => $setting_result[0]['start_week'],
                            );
                            
                    return array('status' => 200, 'message' => 'Successfully login.', 'id' => $q->id, 'token' => $token, 'role' => $roles, 'record' => $session_data, 'school_id' => $school_id );
                            
                } else {
                    
                    return json_output(401, array('status' => 401, 'message' => 'Your account is disabled please contact to administrator'));
                }
            }
        
        }else{
            
            return array('status' => 401, 'message' => 'Invalid Username or Password');
        }
    }

    public function getToken($randomIdLength = 10)
    {
        $token = '';
        do {
            $bytes = rand(1, $randomIdLength);
            $token .= str_replace(
                ['.', '/', '='], '', base64_encode($bytes)
            );
        } while (strlen($token) < $randomIdLength);
        return $token;
    }

    public function logout()
    {
        $users_id = $this->input->get_request_header('User-ID', true);
        $token    = $this->input->get_request_header('Authorization', true);
        $this->session->unset_userdata('student');
        $this->session->sess_destroy();
        $this->db->where('users_id', $users_id)->where('token', $token)->delete('users_authentication');
        return array('status' => 200, 'message' => 'Successfully logout.');
    }

    public function auth()
    {	
		
			$users_id = $this->input->get_request_header('User-ID', true);
			$token    = $this->input->get_request_header('Authorization', true);
			$q        = $this->db->select('expired_at')->from('users_authentication')->where('users_id', $users_id)->where('token', $token)->get()->row();
			if ($q == "") {
				return json_output(401, array('status' => 401, 'message' => 'Unauthorized.'));
			} else {
				if (strtotime($q->expired_at) < strtotime(date('Y-m-d H:i:s'))) {
					return json_output(401, array('status' => 401, 'message' => 'Your session has been expired.'));
				} else {
					$updated_at = date('Y-m-d H:i:s');
					$expired_at = date("Y-m-d H:i:s", strtotime('+8760 hours'));
					$this->db->where('users_id', $users_id)->where('token', $token)->update('users_authentication', array('expired_at' => $expired_at, 'updated_at' => $updated_at));
					return array('status' => 200, 'message' => 'Authorized.');
				}
			}
		
    }

    // public function getDriverWithStudents($staff_id){


    //     $this->db->select('students.id as student_id,students.firstname,students.middlename,students.lastname,students.mobileno,students.current_address,students.image,students.app_key,students.parent_app_key,student_session.id as student_session_id,users.address_latitude as latitude,users.address_longitude as longitude,classes.class, sections.section, vehicles.vehicle_no,vehicles.driver_name,vehicles.school_id','vehicles.vehicle_no','student_attendences.attendence_type_id');
    //     $this->db->from('students');
    //     $this->db->join('users', 'students.id = users.user_id');
    //     $this->db->join('student_session', 'students.id = student_session.student_id');
        
    //     $this->db->join('sections', 'sections.id = student_session.section_id');
    //     $this->db->join('classes', 'classes.id = student_session.class_id');
    //     $this->db->join('vehicle_routes', 'student_session.vehroute_id = vehicle_routes.id');
    //     $this->db->join('vehicles', 'vehicle_routes.vehicle_id = vehicles.id');
    //     $this->db->join('transport_route', 'vehicle_routes.route_id = transport_route.id');

    //     // Adding WHERE conditions
    //     $this->db->where('student_session.session_id', $this->current_session);
    //     $this->db->where('students.is_active', 'yes');
    //     $this->db->where('users.role', 'parent');
    //     //$this->db->where('student_attendences.date', date('Y-m-d'));

    //     if (!empty($staff_id)) {
            
    //         $this->db->where('vehicles.staff_id',$staff_id);
    //     }

    //     $this->db->order_by('students.firstname','asc');

    //     $query = $this->db->get();

    //     return $query->result_array();
    // }
    
//adding data to show pickup point details in driver app 20-04
// public function getDriverWithStudents($staff_id){

//     $today = date('Y-m-d');

//     $this->db->select('
//         students.id as student_id,
//         students.firstname,
//         students.middlename,
//         students.lastname,
//         students.mobileno,
//         students.current_address,
//         students.image,
//         students.app_key,
//         students.parent_app_key,
//         students.father_name,
//         students.father_phone,
//         students.mother_name,
//         students.mother_phone,

//         student_session.id as student_session_id,
//         student_session.vehroute_id,

//         users.address_latitude as latitude,
//         users.address_longitude as longitude,

//         classes.class,
//         sections.section,

//         vehicles.vehicle_no,
//         vehicles.driver_name,
//         vehicles.staff_id as driver_id,
//         vehicles.school_id,

//         transport_route.id as route_id,
//         transport_route.route_title,
//         transport_route.fare
//     ');

//     $this->db->from('students');
//     $this->db->join('users', 'students.id = users.user_id');
//     $this->db->join('student_session', 'students.id = student_session.student_id');
//     $this->db->join('sections', 'sections.id = student_session.section_id');
//     $this->db->join('classes', 'classes.id = student_session.class_id');

//     $this->db->join('vehicle_routes', 'student_session.vehroute_id = vehicle_routes.id');
//     $this->db->join('vehicles', 'vehicle_routes.vehicle_id = vehicles.id');
//     $this->db->join('transport_route', 'vehicle_routes.route_id = transport_route.id');

//     // Exclude students who already applied leave for today
//     $this->db->join(
//         'student_applyleave sal',
//         "sal.student_session_id = student_session.id 
//         AND sal.from_date = '$today'",
//         'left'
//     );

//     $this->db->where('student_session.session_id', $this->current_session);
//     $this->db->where('students.is_active', 'yes');
//     $this->db->where('users.role', 'parent');

//     // Only include students who do NOT have leave entry today
//     $this->db->where('sal.id IS NULL', null, false);

//     if (!empty($staff_id)) {
//         $this->db->where('vehicles.staff_id', $staff_id);
//     }

//     $this->db->order_by('students.firstname', 'asc');

//     return $this->db->get()->result_array();
// }
public function getDriverWithStudents($staff_id, $pickup_point_id=null)
{
    $today = date('Y-m-d');

    $this->db->select('
        students.id as student_id,
        students.firstname,
        students.middlename,
        students.lastname,
        students.mobileno,
        students.current_address,
        students.image,
        students.app_key,
        students.parent_app_key,
        students.father_name,
        students.father_phone,
        students.mother_name,
        students.mother_phone,

        student_session.id as student_session_id,
        student_session.vehroute_id,
        student_session.pickup_point_id,

        users.address_latitude as latitude,
        users.address_longitude as longitude,

        classes.class,
        sections.section,

        vehicles.vehicle_no,
        vehicles.driver_name,
        vehicles.staff_id as driver_id,
        vehicles.school_id,

        transport_route.id as route_id,
        transport_route.route_title,
        transport_route.fare,

        pickup_point.name as pickup_point,
        pickup_point.latitude as pickup_latitude,
        pickup_point.longitude as pickup_longitude,

        route_pickup_point.pickup_time as arrival_time,
        driver_absents.absent_status

    ');

    $this->db->from('students');

    $this->db->join('users', 'students.id = users.user_id');
    $this->db->join('student_session', 'students.id = student_session.student_id');
    $this->db->join('sections', 'sections.id = student_session.section_id');
    $this->db->join('classes', 'classes.id = student_session.class_id');

    $this->db->join('vehicle_routes', 'student_session.vehroute_id = vehicle_routes.id');
    $this->db->join('vehicles', 'vehicle_routes.vehicle_id = vehicles.id');
    $this->db->join('transport_route', 'vehicle_routes.route_id = transport_route.id');

    $this->db->join('route_pickup_point', 'route_pickup_point.pickup_point_id = student_session.pickup_point_id and route_pickup_point.transport_route_id = vehicle_routes.route_id', 'inner');
    $this->db->join('pickup_point', 'pickup_point.id = student_session.pickup_point_id', 'left');
    
    $this->db->join(
    'driver_absents',
    "driver_absents.student_session_id = student_session.id 
     AND driver_absents.absent_date = ".$this->db->escape($today)."
     AND driver_absents.driver_id = vehicles.staff_id",
    'left'
);

    $this->db->join(
    'student_applyleave sal',
    "sal.student_session_id = student_session.id

     AND " . $this->db->escape($today) . " BETWEEN sal.from_date AND sal.to_date

     AND (
            sal.reason LIKE '%added from Transport Settings%'
            
            OR 
            
            (
                sal.reason LIKE '%added by parent app%' 
                AND sal.status = 1
            )
         )",
    'left'
);

    $this->db->where('student_session.session_id', $this->current_session);
    $this->db->where('students.is_active', 'yes');
    $this->db->where('users.role', 'parent');
    $this->db->where('sal.id IS NULL', null, false);

    $this->db->where('student_session.vehroute_id IS NOT NULL', null, false);

    // if (!empty($staff_id)) {
        $this->db->where('vehicles.staff_id', $staff_id);
    // }

    // Optional Pickup Point Filter
    if ($pickup_point_id !== null && $pickup_point_id !== '') {
        $this->db->where('student_session.pickup_point_id', $pickup_point_id);
    }

    $this->db->order_by('students.firstname', 'asc');

     $students = $this->db->get()->result_array();

    // -----------------------------
    // STEP 2: GET TODAY STATUS
    // -----------------------------
    $status_rows = $this->db
        ->select('student_session_id, absent_status, student_location')
        ->from('driver_absents')
        ->where('absent_date', $today)
        ->where('driver_id', $staff_id)
        ->get()
        ->result_array();

    // -----------------------------
    // STEP 3: MAP STATUS
    // -----------------------------
    $status_map = [];

    foreach ($status_rows as $row) {
        $status_map[$row['student_session_id']][] = [
            'status'   => $row['absent_status'],
            'location' => $row['student_location']
        ];
    }

    // -----------------------------
    // STEP 4: ATTACH TO STUDENTS
    // -----------------------------
    foreach ($students as &$student) {
        $sid = $student['student_session_id'];
        $student['today_status'] = $status_map[$sid] ?? [];
    }

    return $students;
}
//end

    public function getDriverDetail($staff_id){
        
        $this->db->select('id,name,contact_no,emergency_contact_no,email,gender');
        $this->db->from('staff');
        $this->db->where('id', $staff_id);
        $query = $this->db->get();

        return $query->row();
    }


    public function getTodayStudentAttendance($student_session_id){

        //print_r($student_session_id);exit();

        $this->db->select('student_attendences.attendence_type_id');
        $this->db->from('student_attendences');
        $this->db->where('student_session_id', $student_session_id);
        $this->db->where('date', date('Y-m-d'));
        $query = $this->db->get();
        $row = $query->row();
        return $row->attendence_type_id;
    }

    public function checkDriverPickupDrop($driver_id,$student_id,$case_id){

        $this->db->select('driver_child_check_in_out.id,driver_child_check_in_out.driver_id,driver_child_check_in_out.child_id as student_id,driver_child_check_in_out.case_id as trip_status,driver_child_check_in_out.created_at as datetime');
        $this->db->from('driver_child_check_in_out');
        $this->db->where('driver_id', $driver_id);
        $this->db->where('child_id', $student_id);
        
        if($case_id===1){
            
            $this->db->where('case_id',2);
        
        }else{

            $this->db->where('case_id', $case_id);
        }
        
        $this->db->where('DATE(created_at)', date('Y-m-d'));
        $query = $this->db->get();
        $result = $query->row();
        return $result;
    }

    public function driverCheckInCheckOut($data){

        $this->db->insert('driver_child_check_in_out', $data);
        $insert_id = $this->db->insert_id();

        $this->db->select('driver_child_check_in_out.id,driver_child_check_in_out.driver_id,driver_child_check_in_out.child_id as student_id,driver_child_check_in_out.case_id as trip_status,driver_child_check_in_out.created_at as start_date_time');
        $this->db->from('driver_child_check_in_out');
        $this->db->where('id', $insert_id);
        $query = $this->db->get();
        $result = $query->row();
        return $result;
    }

    public function checkExitsTrip($driver_id,$student_id){

        $this->db->select('*');
        $this->db->from('driver_child_check_in_out');
        $this->db->where('driver_id', $driver_id);
        $this->db->where('child_id', $student_id);
        $this->db->where_in('case_id', [1, 2]);
        $this->db->where('DATE(created_at)', date('Y-m-d'));
        $query = $this->db->get();
        return $query->result_array();
    }

    public function connectDatabaseBySchoolID($school_ID) {

        $this->db->select('*');
        $this->db->from('all_dbs');
        $this->db->where('id', $school_ID);
        $query = $this->db->get();
        return $query->row_array();
    }

public function getDriverRoutesModel($staff_id)
{
    // =========================
    // 1. GET DRIVER + ROUTES
    // =========================
    $this->db->select('
    v.id as vehicle_id,
    v.staff_id,
    v.driver_name,
    v.driver_contact,
    vr.id as vehroute_id,  
    tr.id as route_id,
    tr.route_title
');
    $this->db->from('vehicle_routes vr');
    $this->db->join('vehicles v', 'v.id = vr.vehicle_id', 'left');
    $this->db->join('transport_route tr', 'tr.id = vr.route_id', 'left');

    $this->db->where('vr.session_id', $this->current_session);
    $this->db->where('v.session_id', $this->current_session);
    $this->db->where('tr.session_id', $this->current_session);
    $this->db->where('v.staff_id', $staff_id);

    $this->db->group_by(['v.id', 'tr.id']);

    $routes_result = $this->db->get()->result();

    $route_ids = [];
$vehroute_ids = [];

foreach ($routes_result as $r) {
    $route_ids[] = $r->route_id;
    $vehroute_ids[] = $r->vehroute_id;
}

    if (empty($routes_result)) {
        return [];
    }

    // =========================
    // 2. GET ALL PICKUP POINTS
    // =========================
    $this->db->select('
        rpp.id as route_pickup_point_id,
        rpp.transport_route_id,
        rpp.pickup_time,
        rpp.pickup_point_id,
        pp.name as pickup_point_name,
        pp.latitude,
        pp.longitude,
        rpp.order_number
    ');
    $this->db->from('route_pickup_point rpp');
    $this->db->join('pickup_point pp', 'pp.id = rpp.pickup_point_id', 'left');
    $this->db->where_in('rpp.transport_route_id', $route_ids);
    $this->db->where('rpp.session_id', $this->current_session);

    $all_pickups = $this->db->get()->result_array();

    // =========================
    // 3. GET STUDENT COUNTS
    // =========================
    $this->db->select('vehroute_id, pickup_point_id, COUNT(id) as student_count');
$this->db->from('student_session');
$this->db->where('session_id', $this->current_session);
$this->db->where_in('vehroute_id', $vehroute_ids);
$this->db->group_by(['vehroute_id', 'pickup_point_id']);

$student_counts_raw = $this->db->get()->result_array();

    // Convert to map
    $student_counts = [];

foreach ($student_counts_raw as $row) {
    $key = $row['vehroute_id'] . '_' . $row['pickup_point_id'];
    $student_counts[$key] = (int)$row['student_count'];
}

    // =========================
    // 4. GROUP PICKUPS BY ROUTE
    // =========================
    $pickup_by_route = [];

    foreach ($all_pickups as $pp) {

    // find vehroute_id for this route
    $vehroute_id = null;

    foreach ($routes_result as $r) {
        if ($r->route_id == $pp['transport_route_id']) {
            $vehroute_id = $r->vehroute_id;
            break;
        }
    }

    $key = $vehroute_id . '_' . $pp['pickup_point_id'];

    $pp['student_count'] = $student_counts[$key] ?? 0;

    $pickup_by_route[$pp['transport_route_id']][] = $pp;
}

    // Optional: sort pickup points by order_number
    foreach ($pickup_by_route as $route_id => $points) {
        usort($points, function ($a, $b) {
            return $a['order_number'] <=> $b['order_number'];
        });
        $pickup_by_route[$route_id] = $points;
    }

    // =========================
    // 5. FINAL GROUPING
    // =========================
    $grouped = [];

    foreach ($routes_result as $row) {

        if (!isset($grouped[$row->staff_id])) {
            $grouped[$row->staff_id] = [
                'staff_id' => $row->staff_id,
                'driver_name' => $row->driver_name,
                'driver_contact' => $row->driver_contact,
                'vehicle_id' => $row->vehicle_id,
                'routes' => []
            ];
        }

        $grouped[$row->staff_id]['routes'][] = [
            'route_id' => $row->route_id,
            'route_title' => $row->route_title,
            'pickup_points' => isset($pickup_by_route[$row->route_id])
                ? $pickup_by_route[$row->route_id]
                : []
        ];
    }

    return array_values($grouped);
}

}
