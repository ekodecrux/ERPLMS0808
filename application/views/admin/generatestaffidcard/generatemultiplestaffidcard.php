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
    .studenttop img{width:40px;vertical-align: top;}
    .studenttop{background: #1b3663;padding:2px;color: #fff;overflow: hidden;
                position: relative;z-index: 1;}
    .sttext1{font-size: 24px;font-weight: bold;line-height: 30px;}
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
    .staround{padding:3px 10px 3px 0;position: relative;overflow: hidden;}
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
    .cardleft{width: 30%;float: left;}
    .cardright{width: 70%;float: right; }
    /* .pt15{padding-top: 15px;}
     .p10tb{padding-bottom: 10px; padding-top: 10px;}*/
    .width32{width: 100%; padding: 3px;}
    /*END students id card*/
</style>
<?php $i=0; ?>
<table cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <?php
        foreach ($staffs as $staff_value) {
            $i++;
            ?>
            <td valign="top" class="width32">
<div style="width:100%;">
<div style="width:55%;margin:auto;">
                <table cellpadding="0" cellspacing="0" width="100%" class="tc-container" style="background: #efefef;">
                    <tr>
                        <td valign="top">
                            <img src="<?php echo base_url('uploads/staff_id_card/background/' . $id_card[0]->background); ?>" class="tcmybg" /></td>
                    </tr>
                    <tr>
                        <td valign="top">
                            <div class="studenttop" style="display:flex;width:100%;border-radius:30px 30px 0 0;" ><?php echo $id_card[0]->header_color ?>
                            <div class="sttext1" style="width:15%;"><img style="width:40px; height:50px;margin:10px 0 5px 15px;" src="<?php echo base_url('uploads/staff_id_card/logo/' . $id_card[0]->logo); ?>" />
                                    
				</div>
				<div style="font-size: 24px;font-weight: bold;line-height: 20px;padding:10px 0 5px 0;width:85%">
                                    <?php echo $id_card[0]->school_name ?><br>
					<span style="font-size:14px">  <?php echo $id_card[0]->school_address ?></span>
					
				</div>
										
                            </div>
                        </td>
                    </tr>
                    
                   




                    <tr>
                        <td valign="top">
                            <div class="staround" style="background:#fff;">
                                <div class="cardleft">
                                    <div class="stimg" style="margin:0 0 40px 30px;height:80px;width:80px;">
                                        <?php if(!empty($staff_value->image)){ ?>
                                        <img style="width:80px;height:80px;margin:5px 0 0 0;" src="<?php echo base_url(); ?>uploads/staff_images/<?php echo $staff_value->image ?>" class="img-responsive" />
                                        <?php }else{ ?>
                                        <img style="width:50px;height:50px"; src="<?php echo base_url(); ?>uploads/student_images/no_image.png" class="img-responsive" />
                                        <?php } ?>
					<span>
					<img style="height:20px;width:30px;" src="<?php echo base_url('uploads/staff_id_card/signature/' . $id_card[0]->sign_image); ?>"/></span>
					<hr>
					<p>Principal</p>
                                    </div>
                                </div><!--./cardleft-->
                                <div class="cardright" style="margin:0 0 0 0px">
					<p style="text-align:center;color: #1b3663;font-size:16px;" >STAFF ID CARD</p>
                                    <ul class="stlist" style="padding:5px 0 20px 50px;line-height:1.3;">
					
						
                                        <?php if ($id_card[0]->enable_name == 1) { ?><li><?php echo $this->lang->line('staff'); ?> <?php echo $this->lang->line('name'); ?><span  style="color:#b51821;font-weight:bold;">: <?php echo $staff_value->name; ?> <?php echo $staff_value->surname; ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_staff_id == 1) { ?><li><?php echo $this->lang->line('staff_id'); ?><span style="color:#000000;font-weight:bold;"> :<?php echo $staff_value->employee_id; ?></span></li><?php } ?>
                                         <?php if ($id_card[0]->enable_designation == 1) { ?><li><?php echo $this->lang->line('designation'); ?><span style="color:#000000;font-weight:bold;">:<?php echo $staff_value->designation; ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_staff_department == 1) { ?><li><?php echo $this->lang->line('department'); ?><span style="color:#000000;font-weight:bold;"> :<?php echo $staff_value->department; ?></span></li><?php } ?>
                                         <?php if ($id_card[0]->enable_fathers_name == 1) { ?><li><?php echo $this->lang->line('father_name'); ?><span style="color:#000000;font-weight:bold;">:<?php echo $staff_value->father_name; ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_mothers_name == 1) { ?><li><?php echo $this->lang->line('mother_name'); ?><span style="color:#000000;font-weight:bold;">:<?php echo $staff_value->mother_name; ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_date_of_joining == 1) { ?><li><?php echo $this->lang->line('date_of_joining'); ?><span style="color:#000000;font-weight:bold;">:<?php if(!empty($staff_value->date_of_joining) && $staff_value->date_of_joining !='0000-00-00'){echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($staff_value->date_of_joining));} ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_permanent_address == 1) { ?><li class="stred"><?php echo $this->lang->line('address'); ?><span style="color:#000000;font-weight:bold;">:<?php echo $staff_value->local_address; ?></span></li><?php } ?>
                                        <?php if ($id_card[0]->enable_staff_phone == 1) { ?><li><?php echo $this->lang->line('phone'); ?><span style="color:#000000;font-weight:bold;">:<?php echo $staff_value->contact_no; ?></span></li><?php } ?>
                                        <?php
                                        if ($id_card[0]->enable_staff_dob == 1) {
                                            ?>
                                            <li><?php echo $this->lang->line('date_of_birth'); ?>
                                                <span style="color:#000000;font-weight:bold;">:
                                                    <?php
                                                    echo $dob = "";
                                                    if ($staff_value->dob != "0000-00-00") {
                                                        $dob = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($staff_value->dob));
                                                    }
                                                    echo $dob;
                                                    ?>
                                                </span></li>
                                            <?php
                                        }
                                        ?>
                                    </ul>
                                </div><!--./cardright-->
                            </div><!--./staround-->
<div style="background:#b51821;padding: 10px 0 10px 0; border-radius: 0px 0px 30px 30px;">
<p style="color:#ffffff;font-weight:bold;text-align:center;">info@eduacademy.in | 9784435350</p>
</div>
                        </td>

                    </tr>
                    
		</div>
</div>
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
</table>
