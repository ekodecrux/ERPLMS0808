<!DOCTYPE html>
<html>
<head>
  <title>I CARD</title>
  <style>
    /* Styles for the landscape layout */
    @page {
      size: portrait;
      margin:0;
    }

    /* Styles for the content */
    body {
      font-size: 12px;
    }

    .card_area{
      padding-left: 40px;
      padding-bottom: 10px;
      padding-top:10px;
    }
    /* Styles for the landscape card */
    .landscape-card {
      width: 2.1in;
      height: 3.3in;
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
  <table >
   
        <?php
        foreach ($staffs as $staff_value) {
            if($i % 3 == 0){
                if($i > 0 && $i % 9 == 0)
                    echo "<tr style='page-break-before: always;'>";
                else
                    echo "<tr>";
            }
            $i++;
            ?>
                   <td class="card_area" > 
                    <div class="landscape-card" <?php if($id_card[0]->background != "") { ?> style="background:url('<?php echo base_url('uploads/staff_id_card/background/' . $id_card[0]->background); ?>');background-repeat: no-repeat;background-size: cover;" <?php } ?> >
                      <table cellspacing="0">
                         <?php if ($id_card[0]->enable_header == 1) { ?>
                        <tr>
                          <td style="background: #efefef;" >
                             <div class="studenttop" style="background:#1b3663;display:flex;">
                                 <div ><img style="height:35px;width:50px;border-radius:50%" src="<?php echo base_url('uploads/staff_id_card/logo/' . $id_card[0]->logo); ?>"  /></div>
                                 <div align="center" style="padding:5px 0 2px 0;"> <span style="font-weight:bold;">
                                     <?php echo $id_card[0]->school_name ?>
                                 </span><br>
                                    
                                 </div>
                              </div>
                                <div style="background:#1b3663;color:#fff;padding-top:2px;text-align:center;" ><span  > <?php echo $id_card[0]->school_address ?>  </span></div>

                          </td>
                        </tr>
                        <?php } else { ?> <tr><td style="height:45px" ></td></tr> <?php } ?>

                        <tr    >
                          <td>
                            <div  >
                                    
                                        <div style="font-weight: bold;padding-top:2px;font-size:14px;text-align: center;" ><?php echo $id_card[0]->title. " (" . $school['current_session']['session'] . ")" ?></div>
                                        <hr>
                                       
                                    <div style="display: flex;" >
                                      <div>
                                        <img  style="height: 65px; width: 65px;border-radius:50%" src="<?php echo base_url(); ?>uploads/staff_images/<?php echo $staff_value->image ?>" />
                                       
                                       
                                      </div>
                                      <div style="text-align: center;" >
                                   
                                         <div style="padding-left:25px;">
                                           <span style="color:#b51821;font-weight:bold;"> <?php echo $staff_value->name; ?> <?php echo $staff_value->surname; ?></span>
                                             <br/><span style="color:#000000;font-weight:bold;"> <?php echo $staff_value->designation; ?> </span>
                                             <br/>
                                             <span style="color:#b51821;font-weight:bold;"><?php echo $staff_value->contact_no; ?></span>
                                             <br/>
                                            

                                            
                                             <br/>
                                           

                                         </div>
                                    
                                      

                                    </div>
                                    </div>
                                    <div style="font-size:10px;padding-left:4px;">
                                        <div style="display:flex;" >
                                             <span  > Joining Date: </span><span  style="color:#000000;font-weight:bold;">  <?php echo date("d-m-Y", strtotime($staff_value->date_of_joining));  ?></span>
                                        </div>
                                      
                                        <div style="display:flex;padding-top:2px;" >
                                            <span >Father Name: </span> 
                                       <span style="color:#000000;font-weight:bold;">  <?php echo $staff_value->father_name; ?></span>
                                        </div>
                                       
                                        <div style="display:flex;padding-top:2px;" >
                                             <span  >  Address: </span>  <span style="color:#000000;font-weight:bold;">  <?php echo $staff_value->local_address; ?></span>
                                        </div>
                                              
                                             
                                         
                                    </div>
                                    <hr>
                                      <br/>
                                      <div  >
                                          <img style="float:left;" src="<?php echo base_url('uploads/staff_id_card/signature/' . $id_card[0]->sign_image); ?>" width="50" height="20" />
                                          <span style="float: right;font-weight: bold;padding-top:10px;">Principal</span>
                                      </div>
                                       
                                 </div>
                          </td>
                        </tr>
                         <?php if ($id_card[0]->enable_footer == 1) { ?>
                        <tr>
                          <td style="background:#b51821;height:20px;position: absolute;bottom:0;width:99%;text-align:center;" valign="center">
                                <div style="margin-top:3px;">

                                 <span style="color:#ffffff;font-weight:bold;font-size:10px;"><?php echo $sch_settingdata->email ?>|<?php echo $sch_settingdata->phone ?></span>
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
