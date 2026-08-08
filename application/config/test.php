<?php
$params   = json_decode(file_get_contents('php://input'), true);


if(isset($params['school_id'])){
    $con = mysqli_connect('localhost','u311111288_schoolvilsamd',')~q(6;d$dzG2;xZ@f','u311111288_schoolvilsamd');
    $q = "select * from all_dbs where id = ".$params['school_id'];
    $r = mysqli_query($con,$q);
    $rs = mysqli_fetch_array($r);
    if($rs['id']){
        $config['db'] = $rs['db_user_name'];
        $config['user'] = $rs['db_user'];
        $config['pwd'] = $rs['db_password'];
    }
}
 
?>