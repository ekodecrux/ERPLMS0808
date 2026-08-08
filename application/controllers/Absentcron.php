<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Absentcron extends Public_Controller
{
    
    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->load->database();
    }

    public function update_cronjob()
    {
      
        $defaultconfig = [
            'dsn'      => '',
            'username' => 'u517617940_schoolstcqp',
            'password' => '?u1J(h6F@mY:J',
            'database' => 'u517617940_schoolstcqp',
            'dbdriver' => 'mysqli',
            'dbprefix' => '',
            'pconnect' => false,
            'db_debug' => (ENVIRONMENT !== 'production'),
            'cache_on' => false,
            'cachedir' => '',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'swap_pre' => '',
            'encrypt'  => false,
            'compress' => false,
            'stricton' => false,
            'failover' => [],
            'save_queries' => true,
        ];

        // Connect to the main database to fetch all DBs
        $main_db = $this->load->database($defaultconfig, true);
        $all_dbs_query = $main_db->query("SELECT db_user_name, db_password, db_user, wa_sms FROM all_dbs WHERE wa_sms = 'Yes'");

        if (!$all_dbs_query || $all_dbs_query->num_rows() <= 0) {
            echo "No databases found with WA_SMS enabled.\n";
            return;
        }

        foreach ($all_dbs_query->result_array() as $row) {
            $db_user_name = $row['db_user_name'];
            $db_password  = $row['db_password'];
            $db_user      = $row['db_user'];

            $config = [
                'dsn'      => '',
                'hostname' => 'localhost',
                'username' => $db_user_name,
                'password' => $db_password,
                'database' => $db_user,
                'dbdriver' => 'mysqli',
                'dbprefix' => '',
                'pconnect' => false,
                'db_debug' => (ENVIRONMENT !== 'production'),
                'cache_on' => false,
                'cachedir' => '',
                'char_set' => 'utf8',
                'dbcollat' => 'utf8_general_ci',
                'swap_pre' => '',
                'encrypt'  => false,
                'compress' => false,
                'stricton' => false,
                'failover' => [],
                'save_queries' => true,
            ];

            $db_conn = $this->load->database($config, true);

            if (!$db_conn->conn_id) {
                echo "Failed to connect to database: $db_user\n";
                continue;
            }

            $today = date('Y-m-d');

            // Fetch students with no attendance marked and last entry check
           $absent_students_query = "
            INSERT INTO student_attendences (student_session_id, date, attendence_type_id)
    SELECT s.id, '$today', 4
    FROM student_session s
    LEFT JOIN student_attendences a 
        ON s.id = a.student_session_id AND a.date = '$today'
    WHERE s.session_id = '$this->current_session'
        AND a.student_session_id IS NULL;
        ";


            if (!$db_conn->query($absent_students_query)) {
                echo "Error executing attendance update for $db_user: " . $db_conn->error()['message'] . "\n";
            } else {
                echo "Attendance updated for $db_user.\n";
            }

            $db_conn->close();
        }
    }
}
?>
