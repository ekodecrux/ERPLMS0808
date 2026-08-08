<?php $conn = mysqli_connect('localhost','u311111288_schoolvilsamd',')~q(6;d$dzG2;xZ@f','u311111288_schoolvilsamd');

$result = mysqli_query($conn,"select * from all_db");

if (mysqli_num_rows($result) > 0) {
  
    // output data of each row
    while($row = mysqli_fetch_assoc($result)) {
  
      $db['database_'.$row['id']] = array(
                                'dsn' => '',
                                'hostname' => 'localhost',
                                'username' => $row['db_user_name'],
                                'password' => $row['db_password'],
                                'database' => $row['db_user'],
                                'dbdriver' => 'mysqli',
                                'dbprefix' => '',
                                'pconnect' => FALSE,
                                'db_debug' => (ENVIRONMENT !== 'prodcution'),
                                'cache_on' => FALSE,
                                'cachedir' => '',
                                'char_set' => 'utf8',
                                'dbcollat' => 'utf8_general_ci',
                                'swap_pre' => '',
                                'encrypt'  => FALSE,
                                'compress' => FALSE,
                                'stricton' => FALSE,
                                'failover' => array(),
                                'save_queries' => TRUE
                            );
  
    }

}

?>