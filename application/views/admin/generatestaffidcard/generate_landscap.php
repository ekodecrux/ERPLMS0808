<!DOCTYPE html>
<html>

<head>
    <title>I CARD</title>
    <style>
        /* Styles for the landscape layout */
        @page {
            size: landscape;
            margin: 0;
        }

        /* Styles for the content */
        body {
            font-size: 12px;
        }

        .card_area {padding-left: 20px; padding-bottom: 10px; padding-top: 40px; }  
        .landscape-card {height: 2.1in; width: 3.3in; background-color: #ffffff;  border: 1px solid #000000;  text-align: center; position: relative;background-color: red; } 
        </style> 
        
        <style type="text/css"> 

            table {font-family: 'arial'; margin: 0; padding: 0; font-size: 12px; color: #000; } .tc-container {width: 100%; position: relative; text-align: center; margin-bottom: 60px; padding-bottom: 10px; } .tcmybg {background: top center; background-size: contain; position: absolute; left: 0; bottom: 10px; width: 160px; height: 160px; margin-left: auto; margin-right: auto; right: 0; opacity: 0.10; } /*begin students id card*/ .studentmain {background: #efefef; width: 100%; margin-bottom: 30px; } .studenttop img {vertical-align: top; } .studenttop {background: #453278; color: #fff; overflow: hidden; position: relative; z-index: 1; } .stgray {background: #efefef; padding-top: 5px; padding-bottom: 10px; } .staddress {margin-bottom: 0; padding-top: 2px; } .stdivider {border-bottom: 2px solid #000; margin-top: 5px; margin-bottom: 5px; } .stlist {padding: 0; margin: 0; list-style: none; } .stlist li {text-align: left; display: inline-block; width: 100%; padding: 0px 5px; } .stlist li span {width: 65%; float: right; } .staround {position: relative; overflow: hidden; } .staround2 {position: relative; z-index: 9; } .stbottom {background: #453278; height: 20px; width: 100%; clear: both; margin-bottom: 5px; } .principal {margin-top: -40px; margin-right: 10px; float: right; } .stred {color: #000; } .spanlr {padding-left: 5px; padding-right: 5px; } .cardleft {} .cardright {} .width32 {width: 2.1in; height: 3.3in; } li {text-decoration: none; } 
                .studenttop .school-name-container {display: flex;align-items: center;justify-content: center !important;}
        </style>

</head>

<body>
    
    <?php $school = $sch_setting[0];
    $i = 0; ?>
    <!-- Content of the landscape card -->
    <table>
        <?php
        foreach ($staffs as $staff_value) {
            if ($i % 3 == 0) {
                if ($i > 0 && $i % 9 == 0)
                    echo "<tr style='page-break-before: always;'>";
                else
                    echo "<tr>";
            }
            $i++;
            ?>
            <td class="card_area">
                <div class="landscape-card" <?php if($id_card[0]->background != "") { ?> style="background:url('<?php echo base_url('uploads/staff_id_card/background/' . $id_card[0]->background); ?>');background-repeat: no-repeat;background-size: cover;" <?php } ?>>

                    <table cellspacing="0">
                        
                        <?php if ($id_card[0]->enable_header == 1) { ?>
                        
                        <tr>
                            <td style="background: #efefef;">
                                <div class="studenttop" style="background: #1b3663; display: flex;">
                                    <div class="col-md-6">
                                        <img style="height:35px;width:50px;padding-left:3px;border-radius:50%;" src="<?php echo base_url('uploads/staff_id_card/logo/' . $id_card[0]->logo); ?>" />
                                    </div>
                                    <div class="col-md-6 school-name-container" style="padding:2px 0 0 38px;">
                                        <center><?php echo $id_card[0]->school_name; ?></center>
                                    </div>
                                </div>
                                <div style="background: #1b3663; color: #fff; padding-top: 2px; text-align: center;">
                                    <?php echo $id_card[0]->school_address; ?>
                                </div>
                            </td>
                        </tr>

                        <?php } else { ?>
                        
                        <tr>
                            <td style="height:45px"></td>
                        </tr>
                        
                        <?php } ?>
                        
                        <tr>
                            <td>
                                <div>
                                    <div style="font-weight: bold;font-size:13px;width:100%;border-bottom:1px solid #000;text-align:center;">
                                        <?php echo $id_card[0]->title . " (" . $school['current_session']['session'] . ")" ?>
                                    </div>
                                    <div style="display: flex;padding-top:2px;">
                                        
                                        <div class="left-box" style="text-align: center;padding: 10px;">
                                            <img style="height: 50px; width: 50px; border-radius: 50%;" src="<?php echo base_url(); ?>uploads/staff_images/<?php echo $staff_value->image; ?>" />
                                            <br/> <br>
                                            <img src="<?php echo base_url('uploads/staff_id_card/signature/' . $id_card[0]->sign_image); ?>" width="30" height="15" style="margin-top: 10px;" />
                                            
                                            <?php if ($id_card[0]->enable_header == 0) { ?> <br> <?php } ?>
                                            <span style="border-top: 1px solid #000; font-size: 11px;"><b>Principal</b></span>
                                        </div>

                                        <div class="right-box">
                                            <div style="padding-left:25px;text-align: center;">
                                                <ul class="stlist">
                                                    <li> Name<span style="color:#b51821;font-weight:bold;font-size:10px;">: <?php echo $staff_value->name; ?> <?php echo $staff_value->surname; ?></span></li>
                                                    <li>Phone<span style="color:#b51821;font-weight:bold;font-size:10px;">: <?php echo $staff_value->contact_no; ?></span></li>
                                                    <li>Joining Date<span style="color:#000000;font-weight:bold;font-size:10px;">: <?php echo date("d-m-Y", strtotime($staff_value->date_of_joining)); ?></span></li>
                                                    <li>Designation<span style="color:#000000;font-weight:bold;font-size:10px;">: <?php echo $staff_value->designation; ?></span></li>
                                                    <li>Father Name<span style="color:#000000;font-weight:bold;font-size:10px;">: <?php echo $staff_value->father_name; ?></span></li>
                                                    <li>Address<span style="color:#000000;font-weight:bold;font-size:10px;">: <?php echo $staff_value->local_address; ?></span></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php if ($id_card[0]->enable_footer == 1) { ?>
                        <tr>
                            <td style="background:#b51821;height:20px;position: absolute;width:99.3%;bottom:0;" valign="center">
                                <div style="text-align: center;">
                                    <span style="color:#ffffff;font-weight:bold;text-align:center;font-size:10px;"><?php echo $sch_settingdata->email ?>|<?php echo $sch_settingdata->phone ?></span>
                                </div>
                            </td>
                        </tr>
                        <?php } else { ?>
                        <tr>
                            <td style="height:20px;"></td>
                        </tr>
                        <?php
                        } ?>
                    </table>
                </div>
            </td>
            <?php
            if ($i % 3 == 0) {
                echo "</tr>";
            }
        }
        
        ?>
    </table>

</body>

</html>
