<style type="text/css">
    *{ margin:0; padding: 0;}

    table{ font-family: 'arial'; margin:0; padding: 0;font-size: 12px; color: #000;}
    .tc-container{width: 100%;position: relative; text-align: center;margin-bottom:60px;padding-bottom: 10px;}
    .tcmybg {
        background: top center;
        background-size: contain;
        position: absolute;
        left: 0;
        bottom: 10px;
        width: 160px;
        height: 160px;
        margin-left: auto;
        margin-right: auto;
        right: 0;
        opacity: 0.10;
    }
    /*begin students id card*/
    .studentmain{background: #efefef;width: 100%; margin-bottom: 30px;}
    .studenttop img{vertical-align: top;}
    .studenttop{background: #453278;padding:2px;color: #fff;overflow: hidden;
                position: relative;z-index: 1;}
    
    .stgray{background: #efefef;padding-top: 5px; padding-bottom: 10px;}
    .staddress{margin-bottom: 0; padding-top: 2px;}
    .stdivider{border-bottom: 2px solid #000;margin-top: 5px; margin-bottom: 5px;}
    .stlist{padding: 0; margin:0; list-style: none;}
    .stlist li{text-align: left;display: inline-block;width: 100%;padding: 0px 5px;}
    .stlist li span{width:65%;float: right;}
    .stimg{
        /*margin-top: 5px;*/
        width: 80px;
        height: auto;
        /*margin: 0 auto;*/
    }
    .stimg img{width: 100%;height: auto;border-radius: 2px;display: block;}
    .staround{position: relative;overflow: hidden;}
    .staround2{position: relative; z-index: 9;}
    .stbottom{background: #453278;height: 20px;width: 100%;clear: both;margin-bottom: 5px;}
    /*.stidcard{margin-top: 0px;
        color: #fff;font-size: 16px; line-height: 16px;
        padding: 2px 0 0; position: relative; z-index: 1;
        background: #453277;
        text-transform: uppercase;}*/
    .principal{margin-top: -40px;margin-right:10px; float:right;}
    .stred{color: #000;}
    .spanlr{padding-left: 5px; padding-right: 5px;}
    .cardleft{}
    .cardright{ }
    /* .pt15{padding-top: 15px;}
     .p10tb{padding-bottom: 10px; padding-top: 10px;}*/
    .width32{width:25%; padding: 3px; float: left;}
    /*END students id card*/
</style>

<?php
$school = $sch_setting[0];
$i = 0;
?>

<table cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <?php
        foreach ($students as $student) {
            $i++;
            ?>
            <td valign="top" class="width32">

<div style="width:100%;" >
<div style="width:60%;margin:auto">
                <table cellpadding="0" cellspacing="0" width="100%" class="tc-container" style="background: #efefef;">
                    <tr>
                        <td valign="top">
                            <img src="<?php echo base_url('uploads/student_id_card/background/' . $id_card[0]->background); ?>" class="tcmybg" /></td>
                    </tr>
                    <tr>
                        <td valign="top">


    











                            <div class="studenttop" style="background:#1b3663;display:flex;width:100%;border-radius: 30px 30px 0 0; <?php echo $id_card[0]->header_color ?>">
                



                <div style="width:15%;margin:5px 0 0 20px;"><img style="height:62px;width:60px;" src="<?php echo base_url('uploads/student_id_card/logo/' . $id_card[0]->logo); ?>"  /></div>
                                    
                
                    
                                
                                   <div align="center" style="width:85%; padding:10px 0 2px 0;"> <span style="font-weight:bold; font-size:14px;"><?php echo $id_card[0]->school_name ?></span><br>
                 <span valign="top" align="center" style="padding:5px 0 0 0;line-height: 2.5; position: relative; z-index: 1;font-size:14px; " > <?php echo $id_card[0]->school_address ?> </span>
                </div>


                            </div>
                        </td>
                    </tr>
                    




                  


                    <tr>
                        <td valign="top">
                            <div class="staround" style="padding:3px 10px 0px 0;width:100%;background:#ffffff;">
                                <div class="cardleft" style="width: 30%;float: left;">

                                    <div class="stimg" style="margin:5px 0 0 20px;">
                                        <img style="height: 75px; width: 75px;" src="<?php echo base_url($student->image); ?>" />
                    <img style="margin: 5px 0 0 0px;" src="<?php echo base_url('uploads/student_id_card/signature/' . $id_card[0]->sign_image); ?>" width="40" height="40" />
                    <hr style="width:80px;">
                    <p style="padding:5px 0 5px 10px;">Principal</p>
                                    </div>
                                </div><!--./cardleft-->
                                <div class="cardright" style="width: 70%;float: right;">
                    <span valign="top" style="color: #1b3663; font-size: 16px;font-weight:bold;padding: 1px 0 0 0px; position: relative; z-index: 1;<?php echo $id_card[0]->header_color ?>;text-transform: uppercase;"><p style="text-align:left;padding: 0 0 0 50px"><?php echo $id_card[0]->title ?></p><hr style="width: 140px;margin: 0 0 0 50px"></span>
                                    <ul class="stlist">

                                       
                                        <?php if ($id_card[0]->enable_student_name == 1) { ?><li><?php echo $this->lang->line('student_name'); ?><span style="color:#b51821;font-weight:bold;">: <?php echo $this->customlib->getFullName($student->firstname,$student->middlename,$student->lastname,$sch_settingdata->middlename,$sch_settingdata->lastname); ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_admission_no == 1) { ?><li><?php echo $this->lang->line('admission_no'); ?><span style="color:#000000;font-weight:bold;">: <?php echo $student->admission_no; ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_roll_no == 1) { ?><li>Card Number<span style="color:#000000;font-weight:bold;">    <?php echo $student->admission_no; ?></span>  </li>:<?php } ?>
                                        <?php if ($id_card[0]->enable_class == 1) { ?><li><?php echo $this->lang->line('class'); ?><span style="color:#000000;font-weight:bold;">:<?php echo $student->class . ' - ' . $student->section . " (" . $school['current_session']['session'] . ")"; ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_fathers_name == 1) { ?><li><?php echo $this->lang->line('father_name'); ?><span style="color:#000000;font-weight:bold;">:<?php echo $student->father_name; ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_mothers_name == 1) { ?><li><?php echo $this->lang->line('mother_name')?><span style="color:#000000;font-weight:bold;">:<?php echo $student->mother_name; ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_address == 1) { ?><li><?php echo $this->lang->line('address')?><span style="color:#000000;font-weight:bold;">:<?php echo $student->current_address; ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_phone == 1) { ?><li>Phone<span style="color:#000000;font-weight:bold;">:<?php echo $student->mobileno; ?></span></li><?php } ?>
                                        <?php
                                        if ($id_card[0]->enable_dob == 1) {
                                            ?>
                                            <li><?php echo $this->lang->line('d_o_b');?>
                                                <span style="color:#000000;font-weight:bold;">:


                                                    <?php
                                                    echo $dob = "";
                                                    if ($student->dob != "0000-00-00") {
                                                        $dob = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($student->dob));
                                                    }


                                                    echo $dob;
                                                    ?>
                                                </span></li>
                                            <?php
                                        }
                                        ?>

                                        <?php if ($id_card[0]->enable_blood_group == 1) { ?><li class="stred"><?php echo $this->lang->line('blood_group'); ?><span><?php echo $student->blood_group; ?></span></li><?php } ?>
                                    </ul>
                                </div><!--./cardright-->
                            </div><!--./staround-->
<div style="background:#b51821;padding: 10px 0 10px 0; border-radius: 0px 0px 30px 30px;">
<p style="color:#ffffff;font-weight:bold;text-align:center;">VILSATECH@GMAIL.COM|9784435350</p>
</div>
                        </td>
                    </tr>
            
                   
                </table>

            </td>

            <?php
            if ($i == 1) {
                // three items in a row. Edit this to get more or less items on a row
                ?></tr><tr><?php
                $i = 0;
            }
        }
        ?>
    </tr>

</div>
</table>
