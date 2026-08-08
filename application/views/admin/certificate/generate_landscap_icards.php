<!DOCTYPE html>
<html>
<head>
  <title>I CARD</title>
  <style>
    /* Styles for the landscape layout */
    @page {
      size: landscape;
      margin:0;
    }

    /* Styles for the content */
    body {
      font-size: 12px;
    }

    .card_area{
      padding-left: 20px;
      padding-bottom: 10px;
      padding-top:40px;
    }
    /* Styles for the landscape card */
    .landscape-card {
      height: 2.1in;
      width: 3.3in;
      background-color: #ffffff; /* You can change the background color as per your preference */
      border: 1px solid #000000; /* Add a border to the card */
      text-align: center;
      position: relative;
    }
  </style>
  <style type="text/css">
   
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
   .studenttop{background: #453278;color: #fff;overflow: hidden;
   position: relative;z-index: 1;}
   .stgray{background: #efefef;padding-top: 5px; padding-bottom: 10px;}
   .staddress{margin-bottom: 0; padding-top: 2px;}
   .stdivider{border-bottom: 2px solid #000;margin-top: 5px; margin-bottom: 5px;}
   .stlist{padding: 0; margin:0; list-style: none;}
   .stlist li{text-align: left;display: inline-block;width: 100%;padding: 0px 5px;}
   .stlist li span{width:65%;float: right;}
   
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
   .width32{width:2.1in;height:3.3in;}
   /*END students id card*/
   li{
    text-decoration: none;
   }
</style>
</head>
<body>
    <?php
    $school = $sch_setting[0];
    $i = 0;
  ?>
  <!-- Content of the landscape card -->
  <table>
       <?php 

        foreach ($students as $student) {
            if($i % 3 == 0){
                if($i > 0 && $i % 9 == 0)
                    echo "<tr style='page-break-before: always;'>";
                else
                    echo "<tr>";
            }
            $i++;
            ?>
       <td class="card_area" > 
        <div class="landscape-card" <?php if($id_card[0]->background != "") { ?> style="background:url('<?php echo base_url('uploads/student_id_card/background/' . $id_card[0]->background); ?>');background-repeat: no-repeat;background-size: cover;" <?php } ?>>
          <table  cellspacing="0" >
            <?php if ($id_card[0]->enable_header == 1) { ?>
            <tr>
              <td>
                 <div class="" style="display:flex; justify-content: center; align-items: center;">
    <div>
        <img style="height: 35px; width: 100%; padding-left: 5px; padding-top: 5px;" src="<?php echo base_url('uploads/student_id_card/logo/' . $id_card[0]->logo); ?>" />
    </div>
    <div style="padding-left: 20px; padding-top: 18px; color: white; text-align: center;">
        <span style="font-weight:bold;"><?php echo $id_card[0]->school_name ?></span>
    </div>
</div>

                    <div style="color:#fff;padding-top:2px;  text-align: center;" ><span  ><?php echo $id_card[0]->school_address ?> </span></div>

              </td>
            </tr>
          <?php } else { ?> <tr><td style="height:45px" ></td></tr> <?php } ?>
            <tr>
              <td>
                <div  >
                        
                            <div style="font-weight: bold;font-size:13px;width:100%;border-bottom:1px solid #000;" >Student ID Card ( <?php echo $school['current_session']['session'] ?> )</div>
                            
                           
                        <div style="display: flex;padding-top:5px; padding-left: 5px; " >
                          <div>
                            <img style="height: 50px; width: 50px;"  src="<?php echo base_url($student->image); ?>" />
    
                           <?php if ($id_card[0]->enable_header == 0) { ?> <br><br><br>   <?php }  ?>
                           <img    src="<?php echo base_url('uploads/student_id_card/signature/' . $id_card[0]->sign_image); ?>" width="30" height="15" />
                               
                        <span  style="border-top:1px solid #000;font-size:11px;"><b>Principal</b>  </span>

                           

                          </div>
                          <div   >
                       
                            <div style="padding-left:25px;text-align: center;">
                                <ul class="stlist">
                                    <li> Name<span style="color:#b51821;font-weight:bold;font-size:10px;">: <?php echo $this->customlib->getFullName($student->firstname,$student->middlename,$student->lastname,$sch_settingdata->middlename,$sch_settingdata->lastname); ?></span></li>

                                    <?php if ($id_card[0]->enable_phone == 1) { ?>

                                    <li>Phone<span style="color:#b51821;font-weight:bold;font-size:10px;">: <?php echo $student->mobileno; ?></span></li>

                                    <?php } if ($id_card[0]->enable_dob == 1) { ?>

                                    <li>Dob<span style="color:#b51821;font-weight:bold;font-size:10px;">: <?php echo $student->dob; ?></span></li>
                                    
                                    <?php } if ($id_card[0]->enable_blood_group == 1) { ?>
                                    
                                    <li>Blood group<span style="color:#b51821;font-weight:bold;font-size:10px;">: <?php echo $student->blood_group; ?></span></li>
                                    
                                    <?php } if ($id_card[0]->enable_admission_no == 1) { ?>
                                    
                                    <li>Admission No<span style="color:#000000;font-weight:bold;font-size:10px;">:  <?php echo $student->admission_no; ?></span></li>

                                    <?php } if ($id_card[0]->enable_class == 1) { ?>
                                   
                                    <li>Class<span style="color:#000000;font-weight:bold;font-size:10px;">: <?php echo $student->class . ' - ' . $student->section; ?></span></li>

                                    <?php } ?>

                                    <?php if ($id_card[0]->enable_fathers_name == 1){ ?>

                                    <li>Father Name<span style="color:#000000;font-weight:bold;font-size:10px;">: <?php echo $student->father_name; ?></span></li>
                                
                                    <?php } ?>

                                    <li>Address<span style="color:#000000;font-weight:bold;font-size:10px;">: <?php echo $student->current_address; ?></span></li>
                                  
                                    </li>
                                </ul>

                             </div>
                        
                          

                        </div>
                        </div>
                       
                     </div>
              </td>
            </tr>
                <?php if ($id_card[0]->enable_footer == 1) { ?>
            <tr>
              <td style="background-color: 00FFFFFF; height:20px;position: absolute;width:99.3%;bottom:0;" valign="center">
                  <div style="text-align: center;">
                     <span style="color:#ffffff;font-weight:bold;text-align:center;font-size:10px;">Phone No. <?php echo $sch_settingdata->phone ?>  |  Email: <?php echo $sch_settingdata->email ?> </span>
                  </div>
              </td>
            </tr>
          <?php }else{
            ?>
            <tr><td style="height:20px;" ></td></tr>
            <?php
          } ?>
          </table>
        </div>
      </td>
       
    <?php 
            if($i % 3 == 0){
                echo "</tr>";
            }
            } 
        ?>
  </table>
  

  
</body>
</html>
