<style type="text/css">
     .page-break	{ display: block; page-break-before: always; }
    @media print {
         .page-break	{ display: block; page-break-before: always; }
        .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {
            float: left;
        }
        .col-sm-12 {
            width: 100%;
        }
        .col-sm-11 {
            width: 91.66666667%;
        }
        .col-sm-10 {
            width: 83.33333333%;
        }
        .col-sm-9 {
            width: 75%;
        }
        .col-sm-8 {
            width: 66.66666667%;
        }
        .col-sm-7 {
            width: 58.33333333%;
        }
        .col-sm-6 {
            width: 50%;
        }
        .col-sm-5 {
            width: 41.66666667%;
        }
        .col-sm-4 {
            width: 33.33333333%;
        }
        .col-sm-3 {
            width: 25%;
        }
        .col-sm-2 {
            width: 16.66666667%;
        }
        .col-sm-1 {
            width: 8.33333333%;
        }
        .col-sm-pull-12 {
            right: 100%;
        }
        .col-sm-pull-11 {
            right: 91.66666667%;
        }
        .col-sm-pull-10 {
            right: 83.33333333%;
        }
        .col-sm-pull-9 {
            right: 75%;
        }
        .col-sm-pull-8 {
            right: 66.66666667%;
        }
        .col-sm-pull-7 {
            right: 58.33333333%;
        }
        .col-sm-pull-6 {
            right: 50%;
        }
        .col-sm-pull-5 {
            right: 41.66666667%;
        }
        .col-sm-pull-4 {
            right: 33.33333333%;
        }
        .col-sm-pull-3 {
            right: 25%;
        }
        .col-sm-pull-2 {
            right: 16.66666667%;
        }
        .col-sm-pull-1 {
            right: 8.33333333%;
        }
        .col-sm-pull-0 {
            right: auto;
        }
        .col-sm-push-12 {
            left: 100%;
        }
        .col-sm-push-11 {
            left: 91.66666667%;
        }
        .col-sm-push-10 {
            left: 83.33333333%;
        }
        .col-sm-push-9 {
            left: 75%;
        }
        .col-sm-push-8 {
            left: 66.66666667%;
        }
        .col-sm-push-7 {
            left: 58.33333333%;
        }
        .col-sm-push-6 {
            left: 50%;
        }
        .col-sm-push-5 {
            left: 41.66666667%;
        }
        .col-sm-push-4 {
            left: 33.33333333%;
        }
        .col-sm-push-3 {
            left: 25%;
        }
        .col-sm-push-2 {
            left: 16.66666667%;
        }
        .col-sm-push-1 {
            left: 8.33333333%;
        }
        .col-sm-push-0 {
            left: auto;
        }
        .col-sm-offset-12 {
            margin-left: 100%;
        }
        .col-sm-offset-11 {
            margin-left: 91.66666667%;
        }
        .col-sm-offset-10 {
            margin-left: 83.33333333%;
        }
        .col-sm-offset-9 {
            margin-left: 75%;
        }
        .col-sm-offset-8 {
            margin-left: 66.66666667%;
        }
        .col-sm-offset-7 {
            margin-left: 58.33333333%;
        }
        .col-sm-offset-6 {
            margin-left: 50%;
        }
        .col-sm-offset-5 {
            margin-left: 41.66666667%;
        }
        .col-sm-offset-4 {
            margin-left: 33.33333333%;
        }
        .col-sm-offset-3 {
            margin-left: 25%;
        }
        .col-sm-offset-2 {
            margin-left: 16.66666667%;
        }
        .col-sm-offset-1 {
            margin-left: 8.33333333%;
        }
        .col-sm-offset-0 {
            margin-left: 0%;
        }
        .visible-xs {
            display: none !important;
        }
        .hidden-xs {
            display: block !important;
        }
        th, td {
        padding: 5px;
        font-size:16px;
        }
         td {
           border: 1px solid black; 
        }


       
        body   {
            color: white;
            background-image: linear-gradient(to left, #e97b1a ,#fbfbbe);
        }
    }
</style>

<html lang="en">
    <head>
        <title>Holiday List</title>
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css"> 
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/AdminLTE.min.css">
    </head>
    <body>       
        <div class="row header ">
            <div class="col-sm-12 header-col"  style="text-align: center;">
                <br/>
                  <h1><?php echo $setting['name'] ?></h1>  
                  <h4><?php echo $setting['address'] ?></h4>  
        
                  <h3><?php echo "Session : ".$this->setting_model->getCurrentSessionName(); ?></h3>  
            </div>
            <div style="background-color: #542073;text-align: center; ">
                <!-- <h4 style="font-family: freeserif;">नगर तथा ग्रामीण स्केटर के सभी परिषदीय एवं मान्यता प्राप्र्त जूनियर थता सीनियर बेसिक विद्यालाय के लिए </h4> -->
                  <h4 style="font-family: freeserif;">Holiday Calendar for All Recognized & Affiliated Schools</h4>
            </div>
            <br/>
            <div style="text-align:center;margin-left:15px;margin-right: 15px;">
                <table style="width:100%;text-align: center;color:#c42820;background-color:#ffffff;" >
                        <tr>
                            <th style="text-align:center;background-color:#72c2eb;right:100px;">
                                <h4 style="width:50%;" >Name of Festival</h4>
                            </th>
                            <th style="background-color:#d6241f;color:#ffffff;text-align:center;" ><h4>Holiday</h4></th>
                            <th style="background-color: #0773bb;color: #ffffff;text-align: center;" ><h4>Date</h4></th>
                            <th style="background-color: #79c120;color: #ffffff;text-align: center;" ><h4>Day</h4></th>
                        </tr>
                        <tbody style="">
                            <?php
                            foreach ($holiday as $value) {
                                 ?>
                                 <tr >
                                     <td style="font-family: freeserif;color:#88120a;font-weight:bold;" ><?php echo $value['name'] ?></td>
                                     <td style="font-weight:bold;"><?php echo $value['total_offdays'];  ?></td>
                                     <!-- adding data commented old code 27/11/25 -->
                                     <!-- <td style="font-weight:bold;color:#261a6c;font-family: freeserif;"><?php $l = explode(',',$value['off_date'] ); 
                                     $z = 0;
                                     $c = count($z);
                                     $comma = '';
                                      foreach ($l as  $v) {
                                        $z++;
                                        if($z > 1 && $c != $z ){
                                            $comma = ',';
                                        }
                                        $monthNo = date("m", strtotime($v));
                                        $date = date("d", strtotime($v));
                                        $year = date("y", strtotime($v));

                                     

                                        $d = '';
                                        if($monthNo == 1){
                                            $d = 'जनवरी';
                                        }
                                        if($monthNo == 2){
                                            $d = 'फ़रवरी';
                                        }
                                        if($monthNo == 3){
                                            $d = 'मार्च';
                                        }
                                        if($monthNo == 4){
                                            $d = 'अप्रैल';
                                        }
                                         if($monthNo == 5){
                                            $d = 'मई';
                                        }
                                        if($monthNo == 6){
                                            $d = 'जून';
                                        }
                                        if($monthNo == 7){
                                            $d = 'जुलाई';
                                        }
                                        if($monthNo == 8){
                                            $d = 'अगस्त';
                                        }
                                        if($monthNo == 9){
                                            $d = 'सितंबर';
                                        }
                                        if($monthNo == 10){
                                            $d = 'अक्टूबर';
                                        }
                                        if($monthNo == 11){
                                            $d = 'नवंबर';
                                        }
                                        if($monthNo == 12){
                                            $d = 'दिसंबर';
                                        }
                                        


                                         echo $comma." ".$date." ".$d." ".$year;
                                     }   ?></td>
                                     <td style="font-weight:bold;color:#108a3f;font-family: freeserif;" ><?php  $p = explode(',',$value['day'] ); 
                                       $z = 0;
                                     $c = count($z);
                                     $comma = '';
                                      foreach ($p as  $p1) {
                                        $d1 = '';
                                         $z++;
                                        if($z > 1 && $c != $z ){
                                            $comma = ',';
                                        }
                                        if($p1 == "Monday"){
                                            $d1 = 'सोमवार';
                                        }
                                        if($p1 == "Tuesday"){
                                            $d1 = 'मंगलवार';
                                        }
                                        if($p1 == "Wednesday"){
                                            $d1 = 'बुधवार';
                                        }
                                        if($p1 == "Thursday"){
                                            $d1 = 'गुरूवार';
                                        }
                                        if($p1 == "Friday"){
                                            $d1 = 'शुक्रवार';
                                        }
                                        if($p1 == "Saturday"){
                                            $d1 = 'शनिवार';
                                        }
                                     
                                         echo $comma." ".$d1;
                                        
                                     } 
                                    ?></td> -->
                                     <td style="font-weight:bold;color:#261a6c;">
<?php
$l = explode(',', $value['off_date']);
$comma = '';
foreach ($l as $v) {
    echo $comma . " " . date("d-m-Y", strtotime($v));
    $comma = ',';
}
?>
</td>                 <td style="font-weight:bold;color:#108a3f;">
<?php
$p = explode(',', $value['day']);
$comma = '';
foreach ($p as $p1) {
    echo $comma . " " . $p1;
    $comma = ',';
}
?>
</td>    
<!-- end -->
                                 </tr>
                                 <?php
                             } 
                            ?>
                        </tbody>
                </table>
            </div>
                            
        </div> 
        <div class="clearfix"></div>
        <footer>           
        </footer>
    </body>
</html>
