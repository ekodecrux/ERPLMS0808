<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<style type="text/css">
    .borderwhite{border-top-color: #fff !important;}
    .box-header>.box-tools {display: none;}
    .sidebar-collapse #barChart{height: 100% !important;}
    .sidebar-collapse #lineChart{height: 100% !important;}
</style>
<div class="content-wrapper" style="min-height: 946px;">
    <section class="content">
        <div class="">

            <?php if ($mysqlVersion && $sqlMode && strpos($sqlMode->mode, 'ONLY_FULL_GROUP_BY') !== FALSE) { ?>
                <div class="alert alert-danger">
                    Vilsa School may not work properly because ONLY_FULL_GROUP_BY is enabled, consult with your hosting provider to disable ONLY_FULL_GROUP_BY in sql_mode configuration.
                </div>
            <?php } ?>

            <?php
            $show = false;
            $role = $this->customlib->getStaffRole();
            $role_id = json_decode($role)->id;

            if(!empty($notifications)){

                foreach ($notifications as $notice_key => $notice_value) {

                    if ($role_id == 7) {
                       
                        $show = true;
                    
                    } elseif (date($this->customlib->getSchoolDateFormat()) >= date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($notice_value->publish_date))) {
                        
                        $show = true;
                    }
                    
                    if ($show) {  ?>

                        <div class="dashalert alert alert-success alert-dismissible" role="alert">
                            <button type="button" class="alertclose close close_notice" data-dismiss="alert" aria-label="Close" data-noticeid="<?php echo $notice_value->id; ?>"><span aria-hidden="true">&times;</span></button>

                            <a href="<?php echo site_url('admin/notification') ?>"><?php echo $notice_value->title; ?></a>
                        </div>

                        <?php
                    }
                }
            }
            
            ?>

        </div> 

<?php 


$feecollect = $this->studentfeemaster_model->getFeeCollectionReport_detailed();

if(isset($feecollect['category'])){
    
    $tutioncat = $feecollect['category'];
    
    unset($feecollect['category']);
    
    $fee = array(
        'due' => array(),
        'tution' => 0 // Assuming 'tution' should be initialized as a number
        // Add other keys in $fee if necessary
    );
    
    foreach($feecollect as $feecoll){
        
        foreach($tutioncat as $tution){
            
            if(!isset($fee['due']['tution'])) $fee['due']['tution'] = 0; // Initialize if not set
            
            $fee['due']['tution'] += $feecoll['due'][$tution];
            
            unset($feecoll['due'][$tution]);
        }
        
        foreach($feecoll['due'] as $kk => $feecol){
            
            if(!isset($fee['due'][$kk])) $fee['due'][$kk] = 0; // Initialize if not set
            
            $fee['due'][$kk] += $feecol; 
        }
        
        unset($feecoll['due']);
        
        foreach($tutioncat as $tution){
            
            if(!isset($fee['tution'])) $fee['tution'] = 0; // Initialize if not set
            
            $fee['tution'] += $feecoll[$tution];
            
            unset($feecoll[$tution]);
        }
        
        foreach($feecoll as $kk => $feecol){
            
            if(!isset($fee[$kk])) $fee[$kk] = 0; // Initialize if not set

            $fee[$kk] += $feecol; 
        }
    }
    
    unset($feecollect);
}
   

if ($this->module_lib->hasActive('fees_collection') &&  isset($fee['due']) ) {
                if ($this->rbac->hasPrivilege('fees_awaiting_payment_widegts', 'can_view')) {?>
        <div class="row">
                    <div class="col-md-3">
                        <div class="topprograssstart">
                           <div style="position: relative; border: 0px solid #e0e0e0; padding: 15px 15px 15px 15px; border-radius: 8px; width: 100%; max-width: 350px; font-family: Arial, sans-serif; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
    <!-- Icon in top right -->
    <div style="position: absolute; top: 15px; right: 15px; background: #1fa8f5; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#fff" height="20" width="20" viewBox="0 0 24 24">
            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zM8 11c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V20h14v-3.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 2.01 1.97 3.45V20h6v-3.5c0-2.33-4.67-3.5-7-3.5z"/>
        </svg>
    </div>

    <!-- Fee Info -->
    <div style="font-size: 14px; text-transform: uppercase; color: #555;">Total Fee</div>
    <div style="font-size: 24px; font-weight: bold; color: #1fa8f5; margin-bottom: 10px;">
        ₹<?php
            echo number_format(array_sum($fee['due']) + $fee['tution'] + $fee['transport'] + $fee['hostel']);
        ?>
    </div>
    <div style="font-size: 16px; display: flex; justify-content: space-between;">
         <span>
            <strong style="color: #45b369;"> Paid: </strong> <strong>₹<?php
                echo number_format($fee['tution'] + $fee['transport'] + $fee['hostel']);
            ?></strong>
        </span>
        <span>
           <strong style="color: red;">Due:</strong> <strong> ₹<?php echo number_format(array_sum($fee['due'])); ?> </strong>
        </span>
    </div>
</div>

                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-aqua" style="width: <?php if(isset($fee['tution'])) { echo round(100*($fee['tution']+$fee['transport']+$fee['hostel'])/(array_sum(  $fee['due'])+$fee['tution']+$fee['transport']+$fee['hostel']),2); } ?>%"></div>
                                </div>
                            </div>
                        </div><!--./topprograssstart-->
                    </div><!--./col-md-3-->

                            <div class="col-md-3">
                            <div class="topprograssstart">
                            <div style="position: relative; border: 0px solid #e0e0e0; padding: 15px; border-radius: 8px; width: 100%; max-width: 350px; font-family: Arial, sans-serif; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
    <!-- Icon in top right -->
    <div style="position: absolute; top: 15px; right: 15px; background: #ff5d9f; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#fff" height="20" width="20" viewBox="0 0 24 24">
            <path d="M12 12c2.21 0 4-1.79 4-4S14.21 4 12 4 8 5.79 8 8s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
        </svg>
    </div>

    <!-- Fee Info -->
    <div style="font-size: 14px; text-transform: uppercase; color: #555;">Tution Fee</div>
    <div style="font-size: 24px; font-weight: bold; color: #ff5d9f; margin-bottom: 10px;">
        ₹<?php echo number_format($fee['tution'] + $fee['due']['tution']); ?>
    </div>
    <div style="font-size: 16px; display: flex; justify-content: space-between;">
                <span>
            <strong style="color: #45b369;"> Paid: </strong> <strong>₹<?php echo number_format($fee['tution']); ?></strong>
        </span>
        <span>
           <strong style="color: red;">Due:</strong> <strong> ₹<?php echo number_format($fee['due']['tution']); ?> </strong>
        </span>
    </div>
</div>

                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-red" style="width: <?php echo round(100*($fee['tution']/($fee['tution']+$fee['due']['tution'])),2); ?>%"></div>
                                </div>
                            </div>
                        </div><!--./topprograssstart-->
                    </div><!--./col-md-3--> 
                    <div class="col-md-3">
                    <div class="topprograssstart">
                     <div style="position: relative; border: 0px solid #e0e0e0; padding: 15px; border-radius: 8px; width: 100%; max-width: 350px; font-family: Arial, sans-serif; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
    <!-- Icon in top right -->
    <div style="position: absolute; top: 15px; right: 15px; background: #f55729; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#fff" height="20" width="20" viewBox="0 0 24 24">
            <path d="M4 16c0 .88.39 1.67 1 2.22V20a1 1 0 0 0 2 0v-1h10v1a1 1 0 0 0 2 0v-1.78c.61-.55 1-1.34 1-2.22V6c0-2.21-1.79-4-4-4H8C5.79 2 4 3.79 4 6v10zm2-2V6c0-1.1.9-2 2-2h8c1.1 0 2 .9 2 2v8H6z"/>
        </svg>
    </div>

    <!-- Fee Info -->
    <div style="font-size: 14px; text-transform: uppercase; color: #555;">Transport Fee</div>
    <div style="font-size: 24px; font-weight: bold; color: #f55729; margin-bottom: 10px;">
        ₹<?php echo number_format($fee['transport'] + $fee['due']['transport']); ?>
    </div>
    <div style="font-size: 16px; display: flex; justify-content: space-between;">
        <span>
            <strong style="color: #45b369;"> Paid: </strong> <strong>₹<?php echo number_format($fee['transport']); ?></strong>
        </span>
        <span>
           <strong style="color: red;">Due:</strong> <strong> ₹<?php echo number_format($fee['due']['transport']); ?> </strong>
        </span>
    </div>
</div>

                        <div class="progress-group">
                            <div class="progress progress-minibar">
                                <div class="progress-bar progress-bar-green" style="width: <?php echo round(100*($fee['transport']/($fee['transport']+$fee['due']['transport'])),2); ?>%"></div> 
                            </div>
                        </div>
                    </div><!--./topprograssstart-->
                </div><!--./col-md-3-->
                    <div class="col-md-3">
                    <div class="topprograssstart">
                     <div style="position: relative; border: 0px solid #e0e0e0; padding: 15px; border-radius: 8px; width: 100%; max-width: 350px; font-family: Arial, sans-serif; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
    <!-- Icon in top right -->
    <div style="position: absolute; top: 15px; right: 15px; background: #412780; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#fff" height="20" width="20" viewBox="0 0 24 24">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-4 14v-4h2v4H8zm4 0v-6h2v6h-2zm4 0v-2h2v2h-2z"/>
        </svg>
    </div>

    <!-- Fee Info -->
    <div style="font-size: 14px; text-transform: uppercase; color: #555;">Hostel Fee</div>
    <div style="font-size: 24px; font-weight: bold; color: #412780; margin-bottom: 10px;">
        ₹<?php echo number_format($fee['hostel'] + $fee['due']['hostel']); ?>
    </div>
    <div style="font-size: 16px; display: flex; justify-content: space-between;">
        <span>
            <strong style="color: #45b369;"> Paid: </strong> <strong>₹<?php echo number_format($fee['hostel']); ?></strong>
        </span>
        <span>
           <strong style="color: red;">Due:</strong> <strong> ₹<?php echo number_format($fee['due']['hostel']); ?> </strong>
        </span>
    </div>
</div>

                        <div class="progress-group">
                            <div class="progress progress-minibar">
                                <div class="progress-bar progress-bar-green" style="width: <?php echo round(100*($fee['hostel']/($fee['hostel']+$fee['due']['hostel'])),2); ?>%"></div> 
                            </div>
                        </div>
                    </div><!--./topprograssstart-->
                </div><!--./col-md-3-->
 
       </div><!--./row-->
        <?php }}?>
      
        <div class="row">
            <?php
            if ($this->module_lib->hasActive('fees_collection')) {
                if ($this->rbac->hasPrivilege('fees_awaiting_payment_widegts', 'can_view')) {
                    ?>
                    <div class="<?php echo $std_graphclass; ?>">
                        <div class="topprograssstart">
                            <p class="text-uppercase mt5 clearfix"><i class="fa fa-money ftlayer"></i><?php echo $this->lang->line('fees') . " " . $this->lang->line('awaiting') . " " . $this->lang->line('payment'); ?><span class="pull-right"><?php echo $total_paid; ?>/<?php echo $total_fees ?></span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-aqua" style="width: <?php echo $fessprogressbar; ?>%"></div>
                                </div>
                            </div>
                        </div><!--./topprograssstart-->
                    </div><!--./col-md-3-->

                    <?php
                }
            }
            ?>
 
            <?php
            if ($this->module_lib->hasActive('front_office')) {
                if ($this->rbac->hasPrivilege('conveted_leads_widegts', 'can_view')) {
                    ?>
                    <div class="<?php echo $std_graphclass; ?>">
                        <div class="topprograssstart">
                            <p class="text-uppercase mt5 clearfix"><i class="fa fa-ioxhost ftlayer"></i> <?php echo $this->lang->line('converted') . " " . $this->lang->line('leads') ?><span class="pull-right"><?php echo $total_complete + 0; ?>/<?php echo $total_enquiry; ?></span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-red" style="width: <?php echo $fenquiryprogressbar; ?>%"></div>
                                </div>
                            </div>
                        </div><!--./topprograssstart-->
                    </div><!--./col-md-3--> 
                    <?php
                }
            }
            if ($this->rbac->hasPrivilege('staff_present_today_widegts', 'can_view')) {
                ?>
                <div class="<?php echo $std_graphclass; ?>">
                    <div class="topprograssstart">
                        <p class="text-uppercase mt5 clearfix"><i class="fa fa-calendar-check-o ftlayer"></i><?php echo $this->lang->line('staff') . ' ' . $this->lang->line('present') . ' ' . $this->lang->line('today'); ?><span class="pull-right"><?php echo $Staffattendence_data + 0; ?>/<?php echo $getTotalStaff_data; ?></span>
                        </p> 
                        <div class="progress-group">
                            <div class="progress progress-minibar">
                                <div class="progress-bar progress-bar-green" style="width: <?php echo $percentTotalStaff_data; ?>%"></div> 
                            </div>
                        </div>
                    </div><!--./topprograssstart-->
                </div><!--./col-md-3-->
                <?php 
            } 
            if ($this->module_lib->hasActive('student_attendance') && $sch_setting->attendence_type==0) {
                if ($this->rbac->hasPrivilege('student_present_today_widegts', 'can_view')) {
                    ?>


                    <div class="<?php echo $std_graphclass; ?>">
                        <div class="topprograssstart">
                            <p class="text-uppercase mt5 clearfix"><i class="fa fa-calendar-check-o ftlayer"></i><?php echo $this->lang->line('student') . ' ' . $this->lang->line('present') . ' ' . $this->lang->line('today'); ?><span class="pull-right"> <?php echo 0 + $attendence_data['total_half_day'] + $attendence_data['total_late'] + $attendence_data['total_present']; ?>/<?php echo $total_students; ?></span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-yellow" style="width: <?php echo (0 + $attendence_data['total_half_day'] + $attendence_data['total_late'] + $attendence_data['total_present']/$total_students*100); ?>%"></div>
                                </div>
                            </div>
                        </div><!--./topprograssstart-->
                    </div><!--./col-md-3--> 
                <?php }
            }
            ?>
        </div><!--./row--> 
     <div class="row">    


<?php
if ($this->module_lib->hasActive('fees_collection')) {
    if ($this->rbac->hasPrivilege('fees_overview_widegts', 'can_view')) {
        ?>
                    <div class="col-md-3 col-sm-6">

                        <div class="topprograssstart">
                            <h5 class="pro-border pb10"><?php echo $this->lang->line('fees') . " " . $this->lang->line('overview') ?></h5>
                            <p class="text-uppercase mt10 clearfix"><?php echo $fees_overview['total_unpaid']; ?> <?php echo $this->lang->line('unpaid'); ?><span class="pull-right"><?php echo round($fees_overview['unpaid_progress'], 2); ?>%</span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar" style="width: <?php echo $fees_overview['unpaid_progress']; ?>%"></div>
                                </div>
                            </div>

                            <p class="text-uppercase mt10 clearfix"><?php echo $fees_overview['total_partial']; ?> <?php echo $this->lang->line('partial'); ?><span class="pull-right"><?php echo round($fees_overview['partial_progress'], 2); ?>%</span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-aqua" style="width: <?php echo $fees_overview['partial_progress']; ?>%"></div>
                                </div>
                            </div>

                            <p class="text-uppercase mt10 clearfix"><?php echo $fees_overview['total_paid']; ?> <?php echo $this->lang->line('paid'); ?><span class="pull-right"><?php echo round($fees_overview['paid_progress'], 2); ?>%</span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-aqua" style="width: <?php echo $fees_overview['paid_progress']; ?>%"></div>
                                </div>
                            </div>
                        </div><!--./topprograssstart-->

                    </div><!--./col-md-3-->
        <?php
    }
}
if ($this->module_lib->hasActive('front_office')) {
    if ($this->rbac->hasPrivilege('enquiry_overview_widegts', 'can_view')) {
        ?>
                    <div class="col-md-3 col-sm-6">

                        <div class="topprograssstart">
                            <h5 class="pro-border pb10"> <?php echo $this->lang->line('enquiry') . " " . $this->lang->line('overview'); ?></h5>
                            <p class="text-uppercase mt10 clearfix"><?php echo $enquiry_overview['active']; ?> <?php echo $this->lang->line('active') ?><span class="pull-right"><?php echo round($enquiry_overview['active_progress'], 2); ?>%</span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-red" style="width: <?php echo $enquiry_overview['active_progress']; ?>%"></div>
                                </div>
                            </div>

                            <p class="text-uppercase mt10 clearfix"><?php echo $enquiry_overview['won']; ?> <?php echo $this->lang->line('won') ?><span class="pull-right"><?php echo round($enquiry_overview['won_progress'], 2); ?>%</span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-yellow" style="width: <?php echo $enquiry_overview['won_progress']; ?>%"></div>
                                </div>
                            </div>

                            <p class="text-uppercase mt10 clearfix"><?php echo $enquiry_overview['passive']; ?> <?php echo $this->lang->line('passive') ?><span class="pull-right"><?php echo round($enquiry_overview['passive_progress'], 2); ?>%</span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-yellow" style="width: <?php echo $enquiry_overview['passive_progress']; ?>%"></div>
                                </div>
                            </div>

                            <p class="text-uppercase mt10 clearfix"><?php echo $enquiry_overview['lost']; ?> <?php echo $this->lang->line('lost') ?><span class="pull-right"><?php echo round($enquiry_overview['lost_progress'], 2); ?>%</span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-yellow" style="width: <?php echo $enquiry_overview['lost_progress']; ?>%"></div>
                                </div>
                            </div>
                            <p class="text-uppercase mt10 clearfix"><?php echo $enquiry_overview['dead']; ?> <?php echo $this->lang->line('dead') ?><span class="pull-right"><?php echo round($enquiry_overview['dead_progress'], 2); ?>%</span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-yellow" style="width: <?php echo $enquiry_overview['dead_progress']; ?>%"></div>
                                </div>
                            </div>
                        </div><!--./topprograssstart-->

                    </div><!--./col-md-3-->

        <?php
    }
}

if ($this->module_lib->hasActive('library')) {
    if ($this->rbac->hasPrivilege('book_overview_widegts', 'can_view')) {
        ?>


                    <div class="col-md-3 col-sm-6">

                        <div class="topprograssstart">
                            <h5 class="pro-border pb10"> <?php echo $this->lang->line('library') . " " . $this->lang->line('overview'); ?></h5>
                            <p class="text-uppercase mt10 clearfix"><?php echo $book_overview['dueforreturn']; ?> <?php echo $this->lang->line('due') . " " . $this->lang->line('for') . " " . $this->lang->line('return'); ?><span class="pull-right"></span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-green" style="width: <?php echo $book_overview['dueforreturn']; ?>%"></div>
                                </div>
                            </div>

                            <p class="text-uppercase mt10 clearfix"><?php echo $book_overview['forreturn']; ?> <?php echo $this->lang->line('returned') ?><span class="pull-right"></span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-green" style="width: <?php echo $book_overview['forreturn']; ?>%"></div>
                                </div>
                            </div>

                            <p class="text-uppercase mt10 clearfix"><?php echo $book_overview['total_issued']; ?> <?php echo $this->lang->line('issued_out_of'); ?> <?php echo $book_overview['total'] ?><span class="pull-right"><?php echo $book_overview['issued_progress']; ?>%</span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-green" style="width: <?php echo $book_overview['issued_progress']; ?>%"></div>
                                </div>
                            </div>

                            <p class="text-uppercase mt10 clearfix"><?php echo $book_overview['availble']; ?> <?php echo $this->lang->line('available_out_of') ?> <?php echo $book_overview['total']; ?><span class="pull-right"><?php echo $book_overview['availble_progress']; ?>%</span>
                            </p>
                            <div class="progress-group">
                                <div class="progress progress-minibar">
                                    <div class="progress-bar progress-bar-green" style="width: <?php echo $book_overview['availble_progress']; ?>%"></div>
                                </div>
                            </div>
                        </div><!--./topprograssstart-->

                    </div><!--./col-md-3-->


        <?php
    }
}
if ($this->module_lib->hasActive('student_attendance')) {
    if ($this->rbac->hasPrivilege('today_attendance_widegts', 'can_view')) {
        ?>
                    <div class="col-md-3 col-sm-12">
    <div style="background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); font-family: 'Segoe UI', sans-serif;">
        <h5 style="font-weight: 600; font-size: 16px; margin-bottom: 20px;"><?php echo $this->lang->line('student') . " " . $this->lang->line('today') . " " . $this->lang->line('attendance'); ?></h5>
        
        <table style="width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid #ecedf0; border-radius: 8px; overflow: hidden;">
    <thead>
        <tr style="text-align: left; font-size: 14px; color: #555; background: #f5f5f5;">
            <th style="padding: 10px 12px; border-bottom: 1px solid #ecedf0;">&nbsp;</th>
            <th style="padding: 10px 12px; border-bottom: 1px solid #ecedf0;">Students</th>
            <th style="padding: 10px 12px; border-bottom: 1px solid #ecedf0;">Percentage</th>
        </tr>
    </thead>
    <tbody style="font-size: 14px; color: #333;">
        <?php
        $present = $attendence_data['total_present'];
        $late = $attendence_data['total_late'];
        $halfday = $attendence_data['total_half_day'];
        $absent = $attendence_data['total_absent'];
        $total = $present + $late + $halfday + $absent;

        function attendanceRow($label, $count, $total, $color) {
            $percent = $total > 0 ? round(($count / $total) * 100) : 0;
            echo '
            <tr style="height: 50px;">
                <td style="padding: 10px 12px; border-top: 1px solid #ecedf0;">' . $label . '</td>
                <td style="padding: 10px 12px; border-top: 1px solid #ecedf0;">' . $count . '</td>
                <td style="padding: 10px 12px; border-top: 1px solid #ecedf0;">
                    <div style="display: flex; align-items: center;">
                        <div style="flex: 1; height: 6px; background: #eee; border-radius: 10px; margin-right: 8px;">
                            <div style="width: ' . $percent . '%; height: 6px; background: ' . $color . '; border-radius: 10px;"></div>
                        </div>
                        <span style="font-size: 13px; color: #666;">' . $percent . '%</span>
                    </div>
                </td>
            </tr>';
        }

        attendanceRow($this->lang->line('present'), $present, $total, '#00bcd4');     // Cyan
        attendanceRow($this->lang->line('late'), $late, $total, '#e91e63');           // Pink
        attendanceRow($this->lang->line('absent'), $absent, $total, '#ff5722');       // Orange
        attendanceRow($this->lang->line('half_day'), $halfday, $total, '#673ab7');    // Purple
        ?>
    </tbody>
</table>

    </div>
</div>

                    <?php
                }
            }


            $currency_symbol = $this->customlib->getSchoolCurrencyFormat();

            $div_col = 12;
            $div_rol = 12;
            $bar_chart = true;
            $line_chart = true;

            if ($this->rbac->hasPrivilege('staff_role_count_widget', 'can_view')) {
                
                $div_col = 9;
                $div_rol = 12;
            }

            $widget_col = array();
            
            if ($this->rbac->hasPrivilege('Monthly fees_collection_widget', 'can_view')) {

                $widget_col[0] = 1;
                $div_rol = 3;
            }

            if ($this->rbac->hasPrivilege('monthly_expense_widget', 'can_view')) {
                $widget_col[1] = 2;
                $div_rol = 3;
            }

            if ($this->rbac->hasPrivilege('student_count_widget', 'can_view')) {
                $widget_col[2] = 3;
                $div_rol = 3;
            }
            $div = sizeof($widget_col);
            if (!empty($widget_col)) {
                $widget = 12 / $div;
            } else {

                $widget = 12;
            }
            ?> 
            
                    
        </div><!--./row-->

        <div class="row">
<?php
if ($this->module_lib->hasActive('fees_collection')) {
    if ($this->rbac->hasPrivilege('Monthly fees_collection_widget', 'can_view')) {
        ?>
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box">
                                        <a href="<?php echo site_url('studentfee') ?>">
                                            <span class="info-box-icon bg-green"><i class="fa fa-money"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><?php echo $this->lang->line('monthly_fees_collection'); ?></span>
                                                <span class="info-box-number"><?php echo $currency_symbol . $month_collection; ?></span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
    <?php }
}
?>
<?php
if ($this->module_lib->hasActive('expense')) {
    if ($this->rbac->hasPrivilege('monthly_expense_widget', 'can_view')) {
        ?>

                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box">
                                        <a href="<?php echo site_url('admin/expense') ?>">
                                            <span class="info-box-icon bg-red"><i class="fa fa-credit-card"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><?php echo $this->lang->line('monthly_expenses'); ?></span>
                                                <span class="info-box-number"><?php echo $currency_symbol . $month_expense; ?></span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
    <?php
    }
}

if ($this->rbac->hasPrivilege('student_count_widget', 'can_view')) {
    ?>


                         

                    <div class="col-md-3">
                        <div class="topprograssstart">
                            <span class="info-box-icon bg-aqua"><i class="fa fa-money"></i></span>
                            <div class="info-box-content">
                                            <span class="info-box-text">Total Discount</span>
                                            <span class="info-box-number"><?php echo $currency_symbol; ?><?php echo $fee['discount'] ?></span>
                                        </div>

                        </div><!--./topprograssstart-->
                    </div><!--./col-md-3--> 
   <div class="col-md-3 col-sm-6">
                                <div class="info-box">
                                    <a href="<?php echo site_url('student/search') ?>">
                                        <span class="info-box-icon bg-aqua"><i class="fa fa-user"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text"><?php echo $this->lang->line('student'); ?></span>
                                            <span class="info-box-number"><?php echo $total_students; ?></span>
                                        </div>
                                    </a>
                                </div>
                            </div>
<?php } ?>
                    </div> 
                    <!-- //adding data  -->
                      <!-- //need logic add this
                    application/language/english/app_files/system_lang.php)

                        Add this line:

                        $lang['monthly_income'] = "Monthly Income"; -->
                         <!-- //adding data monthnly income add in backend
//====================== Current Month Income ==============================
$month_income = 0;
$income = $this->income_model->getTotalIncomeBwdate($first_day_this_month, $current_date);
if (!empty($income)) {
    $month_income = $month_income + $income->amount;
}

$data['month_income'] = $month_income;
//end  -->
                     <!-- <div class="row">
     <?php
if ($this->module_lib->hasActive('income')) {
    if ($this->rbac->hasPrivilege('monthly_income_widget', 'can_view')) {
        ?>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <a href="<?php echo site_url('admin/income') ?>">
                    <span class="info-box-icon bg-blue"><i class="fa fa-line-chart"></i></span>
                   
                    <div class="info-box-content">
                        <span class="info-box-text">Monthly Income</span>
                        <span class="info-box-text"><?php echo $this->lang->line('monthly_income'); ?></span>
                        <span class="info-box-number"><?php echo $currency_symbol . $month_income; ?></span>
                    </div>
                </a>
            </div>
        </div>
<?php
    }
}
?>

</div> -->
                    <!-- //end -->
                     <!-- //adding 10-9-25 -->
                     <div class="row">
                        <?php
if ($this->module_lib->hasActive('income')) {
    if ($this->rbac->hasPrivilege('monthly_income_widget', 'can_view')) {
        ?>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <a href="<?php echo site_url('admin/income') ?>">
                    <span class="info-box-icon bg-blue"><i class="fa fa-line-chart"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text"><?php echo $this->lang->line('monthly_income'); ?></span>
                       <span class="info-box-number">
    <?php echo $currency_symbol . $month_income; ?>
</span>

                    </div>
                </a>
            </div>
        </div>
<?php
    }
}
?>
<div class="col-md-3 col-sm-6">
    <div class="info-box">
        <a href="<?php echo site_url('admin/income') ?>">
            <span class="info-box-icon bg-green"><i class="fa fa-calendar-check-o"></i></span>
            <div class="info-box-content">
                <span class="info-box-text"><?php echo $this->lang->line('daily_income'); ?></span>
                <span class="info-box-number"><?php echo $currency_symbol . $daily_income; ?></span>
            </div>
        </a>
    </div>
</div>


<?php

if ($this->module_lib->hasActive('fees_collection')) {
    if ($this->rbac->hasPrivilege('Daily fees_collection_widget', 'can_view')) {
        ?>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <a href="<?php echo site_url('studentfee') ?>">
                    <span class="info-box-icon bg-blue"><i class="fa fa-money"></i></span>
                    <div class="info-box-content">
                                                <span class="info-box-text">Daily Fees Collection</span>
                        <span class="info-box-text"><?php echo $this->lang->line('daily_fees_collection'); ?></span>
                        <span class="info-box-number"><?php echo $currency_symbol . $daily_fee_collection; ?></span>
                    </div>
                </a>
            </div>
        </div>
        <?php 
    }
}
?>




                     </div>
                     <!-- //end -->
        <div class="row">
            <?php
            $bar_chart = true;

            if (($this->module_lib->hasActive('fees_collection')) || ($this->module_lib->hasActive('expense'))) {
                if ($this->rbac->hasPrivilege('fees_collection_and_expense_monthly_chart', 'can_view')) {

                    $div_rol = 3;
                    $userdata = $this->customlib->getUserData();
                    ?>  
                    <div class="col-lg-7 col-md-7 col-sm-12 col60">

                        <div class="box box-primary borderwhite">
                            <div class="box-header with-border">
                                <h3 class="box-title"><?php echo $this->lang->line('fees_collection_&_expenses_for'); ?><?php echo $this->lang->line('_expenses_for') ?> <?php echo $this->lang->line(strtolower(date('F'))) . " " . date('Y');
                            ;
                            ?></h3>
                                <div class="box-tools pull-right">
                                    <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                                </div>
                            </div>

                            <div class="box-body">
                                <div class="chart">
                                    <canvas id="barChart" height="95"></canvas>
                                </div>  
                            </div>

                        </div>

                    </div><!--./col-lg-7-->
                <?php }
            }
            ?>
            <?php
            if ($this->module_lib->hasActive('income')) {
                if ($this->rbac->hasPrivilege('income_donut_graph', 'can_view')) {
                    ?>
                    <div class="col-lg-5 col-md-5 col-sm-12 col40">

                        <div class="box box-primary borderwhite">
                            <div class="box-header with-border"><h3 class="box-title"><?php echo $this->lang->line('income') . " - " . $this->lang->line(strtolower(date('F'))) . " " . date('Y');
                    ;
                    ?></h3></div>


                            <div class="box-body">
                                <div class="chart-responsive">
                                    <canvas id="doughnut-chart" class="" height="148"></canvas>
                                </div>  
                            </div>

                        </div><!--./col-md-6-->

                    </div><!--./col-lg-5-->
    <?php
    }
}
?>
        </div><!--./row--> 

        <div class="row">
            <?php
            $line_chart = true;
            if (($this->module_lib->hasActive('fees_collection')) || ($this->module_lib->hasActive('expense'))) {
                if ($this->rbac->hasPrivilege('fees_collection_and_expense_yearly_chart', 'can_view')) {
                    $div_rol = 3;
                    ?>
                    <div class="col-lg-7 col-md-7 col-sm-12 col60">

                        <div class="box box-info borderwhite">
                            <div class="box-header with-border">
                                <h3 class="box-title"><?php echo $this->lang->line('fees_collection_&_expenses_for_session'); ?> <?php echo $this->setting_model->getCurrentSessionName(); ?></h3>
                                <div class="box-tools pull-right">
                                    <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                            <div class="box-body">
                                <div class="chart">
                                    <canvas id="lineChart" height="95"></canvas>
                                </div>  
                            </div>  

                            <!--  <div class="box-body">
                                 <div class="chart">
                                     <canvas id="lineChart" style="height: 233px; width: 100%; white-space: nowrap;"></canvas>
                                 </div>
                             </div> -->
                        </div>

                    </div><!--./col-lg-7-->
                    <?php
                }
            }
            if ($this->module_lib->hasActive('expense')) {
                ?>
    <?php if ($this->rbac->hasPrivilege('expense_donut_graph', 'can_view')) { ?>
                    <div class="col-lg-5 col-md-5 col-sm-12 col40">
                        <div class="box box-primary borderwhite">
                            <div class="box-header with-border"><h3 class="box-title"><?php echo $this->lang->line('expense') . " - " . $this->lang->line(strtolower(date('F'))) . " " . date('Y');
        ;
        ?></h3>
                            </div><!--./info-box--> 

                            <div class="box-body">
                                <div class="chart-responsive">
                                    <canvas id="doughnut-chart1" class="" height="148"></canvas>
                                </div>  
                            </div>
                         <!--  <div class="full-width-chart"><canvas id="doughnut-chart1" style="height: 340px; width: 100%; white-space: nowrap;"></canvas></div> -->

                        </div>  
                    </div><!--./col-lg-5-->
    <?php }
}
?>
        </div><!--./row-->

        <div class="row">

                <div class="col-lg-9 col-md-9 col-sm-12 col80">
  

<?php
if ($this->rbac->hasPrivilege('calendar_to_do_list', 'can_view')) {
    $div_rol = 3;
    ?>
                        <div class="box box-primary borderwhite">
                            <div class="box-body">
                                <!-- THE CALENDAR -->
                                <div id="calendar"></div>
                            </div>
                            <!-- /.box-body -->
                        </div>
                        <!-- /. box -->
                    <?php } ?> 

                </div><!--./col-lg-9-->
<?php
if ($this->rbac->hasPrivilege('staff_role_count_widget', 'can_view')) {
    // print_r($roles);
    ?>

                    <div class="col-lg-3 col-md-3 col-sm-12 col20">

    <?php foreach ($roles as $key => $value) {
        ?>
                            <div class="info-box">
                                <a href="#">
                                    <span class="info-box-icon bg-yellow"><i class="fa fa-user-secret"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text"><?php echo $key; ?></span>
                                        <span class="info-box-number"><?php echo $value; ?></span>
                                    </div>
                                </a>
                            </div>     
    <?php } ?>



                    </div><!--./col-lg-3-->
<?php } ?>
            </div><!--./row-->










  



   

</div>
<div id="newEventModal" class="modal fade " role="dialog">
    <div class="modal-dialog modal-dialog2 modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line("add_new_event"); ?></h4>
            </div>
            <div class="modal-body">

                <div class="row">
                    <form role="form"  id="addevent_form" method="post" enctype="multipart/form-data" action="">
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event'); ?> <?php echo $this->lang->line('title'); ?></label><small class="req"> *</small>
                            <input class="form-control" name="title" id="input-field"> 
                            <span class="text-danger"><?php echo form_error('title'); ?></span>

                        </div>

                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('description'); ?></label>
                            <textarea name="description" class="form-control" id="desc-field"></textarea></div>
                     <div class="row">
                                
                        <div class="form-group col-md-6">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event')." ".$this->lang->line('from')?></label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" autocomplete="off" name="event_from" class="form-control pull-right event_from">
                            </div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event')." ".$this->lang->line('to')?></label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" autocomplete="off" name="event_to" class="form-control pull-right event_to">
                            </div>
                        </div>
                            </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event'); ?> <?php echo $this->lang->line('color'); ?></label>
                            <input type="hidden" name="eventcolor" autocomplete="off" id="eventcolor" class="form-control">
                        </div>
                        <div class="form-group col-md-12">
                            <?php //print_r($event_colors)   ?>

                            <?php
                            $i = 0;
                            $colors = '';
                            foreach ($event_colors as $color) {
                                $color_selected_class = 'cpicker-small';
                                if ($i == 0) {
                                    $color_selected_class = 'cpicker-big';
                                }
                                $colors .= "<div class='calendar-cpicker cpicker " . $color_selected_class . "' data-color='" . $color . "' style='background:" . $color . ";border:1px solid " . $color . "; border-radius:100px'></div>";
                                //   echo $colors ;
                                $i++;
                            }
                            echo '<div class="cpicker-wrapper">';
                            echo $colors;
                            echo '</div>';
                            ?>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event'); ?> <?php echo $this->lang->line('type'); ?></label>
                            <br/>
                            <label class="radio-inline">

                                <input type="radio" name="event_type" value="public" id="public"><?php echo $this->lang->line('public'); ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="event_type" value="private" checked id="private"><?php echo $this->lang->line('private'); ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="event_type" value="sameforall" id="public"><?php echo $this->lang->line('all'); ?> <?php echo json_decode($role)->name; ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="event_type" value="protected" id="public"><?php echo $this->lang->line('protected'); ?>
                            </label> </div>

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <input type="submit" class="btn btn-primary submit_addevent pull-right" value="<?php echo $this->lang->line('save'); ?>"></div> </form>
                </div>

            </div>
        </div>
    </div>
</div>  
<div id="viewEventModal" class="modal fade " role="dialog">
    <div class="modal-dialog modal-dialog2 modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('edit') ?> <?php echo $this->lang->line('event') ?></h4>
            </div>
            <div class="modal-body">

                <div class="row">
                    <form role="form"   method="post" id="updateevent_form"  enctype="multipart/form-data" action="" >
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event') ?><?php echo $this->lang->line('title') ?></label>
                            <input class="form-control" name="title" placeholder="" id="event_title"> 
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('description') ?></label>
                            <textarea name="description" class="form-control" placeholder="" id="event_desc"></textarea></div>
                      <div class="row">
                                
                        <div class="form-group col-md-6">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event')." ".$this->lang->line('from')?></label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" autocomplete="off" name="event_from" class="form-control pull-right event_from">
                            </div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event')." ".$this->lang->line('to')?></label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" autocomplete="off" name="event_to" class="form-control pull-right event_to">
                            </div>
                        </div>
                            </div>
                        <input type="hidden" name="eventid" id="eventid">
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event') ?><?php echo $this->lang->line('color') ?></label>
                            <input type="hidden" name="eventcolor" autocomplete="off" placeholder="Event Color" id="event_color" class="form-control">
                        </div>
                        <div class="form-group col-md-12">
                            <?php //print_r($event_colors)  ?>

                            <?php
                            $i = 0;
                            $colors = '';
                            foreach ($event_colors as $color) {
                                $colorid = trim($color, "#");
                                // print_r($colorid);
                                $color_selected_class = 'cpicker-small';
                                if ($i == 0) {
                                    $color_selected_class = 'cpicker-big';
                                }
                                $colors .= "<div id=" . $colorid . " class='calendar-cpicker cpicker " . $color_selected_class . "' data-color='" . $color . "' style='background:" . $color . ";border:1px solid " . $color . "; border-radius:100px'></div>";
                                //   echo $colors ;
                                $i++;
                            }
                            echo '<div class="cpicker-wrapper selectevent">';
                            echo $colors;
                            echo '</div>';
                            ?>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event') ?><?php echo $this->lang->line('type') ?></label>
                            <label class="radio-inline">

                                <input type="radio" name="eventtype" value="public" id="public"><?php echo $this->lang->line('public') ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="eventtype" value="private" id="private"><?php echo $this->lang->line('private') ?> 
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="eventtype" value="sameforall" id="public"><?php echo $this->lang->line('all') ?> <?php echo json_decode($role)->name; ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="eventtype" value="protected" id="public"><?php echo $this->lang->line('protected') ?> 
                            </label>
                        </div>

                        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11">

                            <input type="submit" class="btn btn-primary submit_update pull-right" value="<?php echo $this->lang->line('save'); ?>">
                        </div>
                        <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
<?php if ($this->rbac->hasPrivilege('calendar_to_do_list', 'can_delete')) { ?>
                                <input type="button" id="delete_event" class="btn btn-primary submit_delete pull-right" value="<?php echo $this->lang->line('delete'); ?>">
<?php } ?>
                        </div>       
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
<style>
    canvas {
        -moz-user-select: none;
        -webkit-user-select: none;
        -ms-user-select: none;
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
<!-- <script src="<?php echo base_url() ?>backend/js/Chart.min.js"></script>
<script src="<?php echo base_url() ?>backend/js/utils.js"></script> -->
<script type="text/javascript">

    new Chart(document.getElementById("doughnut-chart"), {
    type: 'doughnut',
            data: {
            labels: [<?php foreach ($incomegraph as $value) { ?>"<?php echo $value['income_category']; ?>", <?php } ?> ],
                    datasets: [
                    {
                    label: "Income",
                            backgroundColor: [<?php $s = 1;
foreach ($incomegraph as $value) {
    ?>"<?php echo incomegraphColors($s++); ?>", <?php
    if ($s == 8) {
        $s = 1;
    }
}
?> ],
                            data: [<?php $s = 1;
foreach ($incomegraph as $value) {
    ?><?php echo $value['total']; ?>, <?php } ?>]
                    }
                    ]
            },
            options: {
            responsive: true,
                    circumference: Math.PI,
                    rotation: - Math.PI,
                    legend: {
                    position: 'top',
                    },
                    title: {
                    display: true,
                    },
                    animation: {
                    animateScale: true,
                            animateRotate: true
                    }
            }
    });
    new Chart(document.getElementById("doughnut-chart1"), {
    type: 'doughnut',
            data: {
            labels: [<?php foreach ($expensegraph as $value) { ?>"<?php echo $value['exp_category']; ?>", <?php } ?>],
                    datasets: [
                    {
                    label: "Population (millions)",
                            backgroundColor: [<?php $ss = 1;
foreach ($expensegraph as $value) {
    ?>"<?php echo expensegraphColors($ss++); ?>", <?php
    if ($ss == 8) {
        $ss = 1;
    }
}
?>],
                            data: [<?php foreach ($expensegraph as $value) { ?><?php echo $value['total']; ?>, <?php } ?>]
                    }
                    ]
            },
            options: {
            responsive: true,
                    circumference: Math.PI,
                    rotation: - Math.PI,
                    legend: {
                    position: 'top',
                    },
                    title: {
                    display: true,
                    },
                    animation: {
                    animateScale: true,
                            animateRotate: true
                    }
            }
    });
<?php
if (($this->module_lib->hasActive('fees_collection')) || ($this->module_lib->hasActive('expense'))) {
    ?>
        $(function () {
        var areaChartOptions = {
        showScale: true,
                scaleShowGridLines: false,
                scaleGridLineColor: "rgba(0,0,0,.05)",
                scaleGridLineWidth: 1,
                scaleShowHorizontalLines: true,
                scaleShowVerticalLines: true,
                bezierCurve: true,
                bezierCurveTension: 0.3,
                pointDot: false,
                pointDotRadius: 4,
                pointDotStrokeWidth: 1,
                pointHitDetectionRadius: 20,
                datasetStroke: true,
                datasetStrokeWidth: 2,
                datasetFill: true,
                maintainAspectRatio: true,
                responsive: true
        };
        var bar_chart = "<?php echo $bar_chart ?>";
        var line_chart = "<?php echo $line_chart ?>";
        if (line_chart) {


        var lineChartCanvas = $("#lineChart").get(0).getContext("2d");
        var lineChart = new Chart(lineChartCanvas);
        var lineChartOptions = areaChartOptions;
        lineChartOptions.datasetFill = false;
        var yearly_collection_array = <?php echo json_encode($yearly_collection) ?>;
        var yearly_expense_array = <?php echo json_encode($yearly_expense) ?>;
        var total_month = <?php echo json_encode($total_month) ?>;
        var areaChartData_expense_Income = {
        labels: total_month,
                datasets: [
                {
                label: "Expense",
                        fillColor: "rgba(215, 44, 44, 0.7)",
                        strokeColor: "rgba(215, 44, 44, 0.7)",
                        pointColor: "rgba(233, 30, 99, 0.9)",
                        pointStrokeColor: "#c1c7d1",
                        pointHighlightFill: "#fff",
                        pointHighlightStroke: "rgba(220,220,220,1)",
                        data: yearly_expense_array
                },
                {
                label: "Collection",
                        fillColor: "rgba(102, 170, 24, 0.6)",
                        strokeColor: "rgba(102, 170, 24, 0.6)",
                        pointColor: "rgba(102, 170, 24, 0.9)",
                        pointStrokeColor: "rgba(102, 170, 24, 0.6)",
                        pointHighlightFill: "#fff",
                        pointHighlightStroke: "rgba(60,141,188,1)",
                        data: yearly_collection_array
                }
                ]
        };
        lineChart.Line(areaChartData_expense_Income, lineChartOptions);
        }

        var current_month_days = <?php echo json_encode($current_month_days) ?>;
        var days_collection = <?php echo json_encode($days_collection) ?>;
        var days_expense = <?php echo json_encode($days_expense) ?>;
        var areaChartData_classAttendence = {
        labels: current_month_days,
                datasets: [
                {
                label: "Electronics",
                        fillColor: "rgba(102, 170, 24, 0.6)",
                        strokeColor: "rgba(102, 170, 24, 0.6)",
                        pointColor: "rgba(102, 170, 24, 0.6)",
                        pointStrokeColor: "#c1c7d1",
                        pointHighlightFill: "#fff",
                        pointHighlightStroke: "rgba(220,220,220,1)",
                        data: days_collection
                },
                {
                label: "Digital Goods",
                        fillColor: "rgba(233, 30, 99, 0.9)",
                        strokeColor: "rgba(233, 30, 99, 0.9)",
                        pointColor: "rgba(233, 30, 99, 0.9)",
                        pointStrokeColor: "rgba(233, 30, 99, 0.9)",
                        pointHighlightFill: "rgba(233, 30, 99, 0.9)",
                        pointHighlightStroke: "rgba(60,141,188,1)",
                        data: days_expense
                }
                ]
        };
        if (bar_chart) {
        var barChartCanvas = $("#barChart").get(0).getContext("2d");
        var barChart = new Chart(barChartCanvas);
        var barChartData = areaChartData_classAttendence;
        barChartData.datasets[1].fillColor = "rgba(233, 30, 99, 0.9)";
        barChartData.datasets[1].strokeColor = "rgba(233, 30, 99, 0.9)";
        barChartData.datasets[1].pointColor = "rgba(233, 30, 99, 0.9)";
        var barChartOptions = {
        scaleBeginAtZero: true,
                scaleShowGridLines: true,
                scaleGridLineColor: "rgba(0,0,0,.05)",
                scaleGridLineWidth: 1,
                scaleShowHorizontalLines: false,
                scaleShowVerticalLines: false,
                barShowStroke: true,
                barStrokeWidth: 2,
                barValueSpacing: 5,
                barDatasetSpacing: 1,
                responsive: true,
                maintainAspectRatio: true
        };
        barChartOptions.datasetFill = false;
        barChart.Bar(barChartData, barChartOptions);
        }
        });
    <?php
}
?>


    $(document).ready(function () {

    $(document).on('click', '.close_notice', function () {
    var data = $(this).data();
    $.ajax({
    type: "POST",
            url: base_url + "admin/notification/read",
            data: {'notice': data.noticeid},
            dataType: "json",
            success: function (data) {
            if (data.status == "fail") {

            errorMsg(data.msg);
            } else {
            successMsg(data.msg);
            }

            }
    });
    });
    });
</script>