<!DOCTYPE html> 
<html <?php echo $this->customlib->getRTL(); ?>>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title><?php echo $this->customlib->getAppName(); ?></title>
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <meta http-equiv="Cache-control" content="no-cache">
        <meta name="theme-color" content="#424242" />
       <link href="<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo();?>" rel="shortcut icon" type="image/x-icon">
        
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/jquery.mCustomScrollbar.min.css">
        
        <?php $this->load->view('layout/theme'); ?>
       
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/ionicons.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/iCheck/flat/blue.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/morris/morris.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/datepicker/datepicker3.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/colorpicker/bootstrap-colorpicker.css">

        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/daterangepicker/daterangepicker-bs3.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">

        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/custom_style.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/datepicker/css/bootstrap-datetimepicker.css">
        <!--file dropify-->
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/dropify.min.css">
        <!--file nprogress-->
        <link href="<?php echo base_url(); ?>backend/dist/css/nprogress.css" rel="stylesheet">

        <!--print table-->
        <link href="<?php echo base_url(); ?>backend/dist/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>backend/dist/datatables/css/buttons.dataTables.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>backend/dist/datatables/css/dataTables.bootstrap.min.css" rel="stylesheet">
        <!--print table mobile support-->
        <link href="<?php echo base_url(); ?>backend/dist/datatables/css/responsive.dataTables.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>backend/dist/datatables/css/rowReorder.dataTables.min.css" rel="stylesheet">
        <!--language css-->
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/0.8.2/css/flag-icon.min.css">
        <!-- font awesome -->
          <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/solid.css" integrity="sha384-Tv5i09RULyHKMwX0E8wJUqSOaXlyu3SQxORObAI08iUwIalMmN5L6AvlPX2LMoSE" crossorigin="anonymous"/>
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/fontawesome.css" integrity="sha384-jLKHWM3JRmfMU0A5x5AkjWkw/EYfGUAGagvnfryNV3F9VqM98XiIH7VBGVoxVSc7" crossorigin="anonymous"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>backend/dist/css/bootstrap-select.min.css">
        <script src="<?php echo base_url(); ?>backend/custom/jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/dist/js/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/datepicker/js/bootstrap-datetimepicker.js"></script>
        <script src="<?php echo base_url(); ?>backend/plugins/colorpicker/bootstrap-colorpicker.js"></script>
        <script src="<?php echo base_url(); ?>backend/datepicker/date.js"></script>
        <script src="<?php echo base_url(); ?>backend/dist/js/jquery-ui.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/js/school-custom.js"></script>
        <script src="<?php echo base_url(); ?>backend/js/school-admin-custom.js"></script>
        <script src="<?php echo base_url(); ?>backend/js/sstoast.js"></script>         
        <!-- fullCalendar -->
        <link rel="stylesheet" href="<?php echo base_url() ?>backend/fullcalendar/dist/fullcalendar.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
        <link rel="stylesheet" href="<?php echo base_url() ?>backend/fullcalendar/dist/fullcalendar.print.min.css" media="print"> 
        <style type="text/css">
            .sidebar-collapse .sessionul li.removehover a span {
                display: block !important;
            }
            .sidebar-collapse .sessionul {
                width: 85px;
            }

                                    .branch-switch-btn{
    padding:15px 14px !important;
    display:flex !important;
    align-items:center;
    gap:8px;
    font-weight:600;
}

.branch-switch-btn i.fa-random{
    color:#4e73df;
}

.branch-dropdown{
    width:280px;
    padding:0;
    border:none;
    border-radius:12px;
    overflow:hidden;
}

.branch-dropdown-title{
    padding:14px 18px;
    background:#f8f9fc;
    font-weight:700;
    font-size:15px;
    border-bottom:1px solid #eee;
}

.branch-item{
    display:flex !important;
    align-items:center;
    padding:14px 16px !important;
    transition:0.2s;
    text-decoration:none !important;
}

.branch-item:hover{
    background:#f5f7ff;
}

.branch-icon{
    width:42px;
    height:42px;
    border-radius:10px;
    background:#eef2ff;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-right:12px;
    color:#4e73df;
    font-size:16px;
}

.branch-info{
    flex:1;
}

.branch-name{
    display:block;
    font-weight:600;
    color:#333;
}

.branch-info small{
    color:#888;
}

.branch-arrow{
    color:#bbb;
    font-size:18px;
}

.switch-branch-modal{
    border-radius:18px;
    border:none;
    overflow:hidden;
}

.switch-branch-modal .modal-body{
    padding:35px 25px;
}

.switch-icon{
    width:75px;
    height:75px;
    margin:auto;
    border-radius:50%;
    background:#eef2ff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    color:#4e73df;
    margin-bottom:20px;
}

.switch-title{
    font-size:24px;
    margin-bottom:12px;
    font-weight:700;
}

.switch-text{
    color:#666;
    font-size:15px;
    margin-bottom:30px;
}

.switch-actions{
    display:flex;
    justify-content:center;
    gap:12px;
}

.switch-cancel-btn{
    min-width:110px;
    border-radius:10px;
    padding:10px 18px;
}

.switch-confirm-btn{
    min-width:120px;
    border-radius:10px;
    padding:10px 18px;
    background:#4e73df;
    border-color:#4e73df;
}

        </style>
        <script type="text/javascript">
            var baseurl = "<?php echo base_url(); ?>";
            var start_week=<?php echo $this->customlib->getStartWeek();?>;
            var chk_validate="aabcd";
        </script>
     
        <style type="text/css">
            span.flag-icon.flag-icon-us{text-orientation: mixed;}
        </style>
    </head>
    <body class="hold-transition skin-blue fixed sidebar-mini sidebar-collapse">

<script>

    function collapseSidebar() {

        if (Boolean(sessionStorage.getItem('sidebar-toggle-collapsed'))) {
        sessionStorage.setItem('sidebar-toggle-collapsed', '');
        } else {
        sessionStorage.setItem('sidebar-toggle-collapsed', '1');
        }

        }

    function checksidebar() {
        if (Boolean(sessionStorage.getItem('sidebar-toggle-collapsed'))) {
        var body = document.getElementsByTagName('body')[0];
        body.className = body.className + ' sidebar-mini';
        }
    }

    checksidebar();

</script> 


<script type="text/javascript">
    window.addEventListener("resize", function() {
        //"use strict"; window.location.reload(); 
    });

    document.addEventListener("DOMContentLoaded", function(){
         // make it as accordion for smaller screens
        if (window.innerWidth < 992) {

            document.querySelectorAll('.sidebar .nav-link').forEach(function(element){
                
                element.addEventListener('click', function (e) {

                    let nextEl = element.nextElementSibling;
                    let parentEl  = element.parentElement;
                    let allSubmenus_array = parentEl.querySelectorAll('.submenu');

                    if(nextEl && nextEl.classList.contains('submenu')) {    
                        e.preventDefault(); 
                        if(nextEl.style.display == 'block'){
                            nextEl.style.display = 'none';

                        } else {
                            nextEl.style.display = 'block';
                        }

                    }
                });
            })
        }
        // end if innerWidth

    }); 
    // DOMContentLoaded  end
</script>

       
<div class="content-wrapper header_content">


    <!-- Main content -->
    <section class="content">
        <nav class="header_top_custom navbar">
          <div class="container-fluid">
            <div class="navbar-header">
              <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>                        
              </button>
              
            </div>
            <div class="collapse navbar-collapse" id="myNavbar" style="margin: 31px;">
                <ul class="nav navbar-nav">
                            <?php 
                            $isDashboard = ($this->uri->segment(3) == 'dashboard');
                            $activeStyle = 'background-color: #3f5287; color: #fff;'; // Replace with your actual hover styles ?>
                    <li>
                        <a href="<?php echo base_url(); ?>admin/admin/dashboard" 
                           class="transition_animatin" 
                           style="<?php echo $isDashboard ? $activeStyle : ''; ?>">
                            <i class="fa fa-tachometer" aria-hidden="true"></i> Dashboard 
                            <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i>
                        </a>
                    </li>


                        <?php
                        if ($this->module_lib->hasActive('student_information')) {
                            if (($this->rbac->hasPrivilege('student', 'can_view') ||
                                $this->rbac->hasPrivilege('student', 'can_add') ||
                                $this->rbac->hasPrivilege('student_history', 'can_view') ||
                                $this->rbac->hasPrivilege('student_categories', 'can_view') ||
                                $this->rbac->hasPrivilege('student_houses', 'can_view') ||
                                $this->rbac->hasPrivilege('disable_student', 'can_view') || 
                                $this->rbac->hasPrivilege('disable_reason', 'can_view') || 
                                $this->rbac->hasPrivilege('online_admission', 'can_view') || 
                                $this->rbac->hasPrivilege('multiclass_student', 'can_view') || 
                                $this->rbac->hasPrivilege('disable_reason', 'can_view'))) {
                        ?>
                    <?php
// Detect current URI segment for active submenu matching
$current_uri = $this->uri->uri_string(); // full URI after base_url()

// Array of URLs related to Student Module submenu (relative to base_url)
$student_module_urls = [
    'student/search',
    'student/create',
    'admin/certificate/generate_scholar_register',
    'report/rte_report',
    'admin/onlinestudent',
    'student/disablestudentslist',
    'student/bulkdelete',
    'student/multiclass',
    'category',
    'admin/schoolhouse',
    'admin/disable_reason',
    'admin/alumni/alumnilist',
    'admin/alumni/events',
    'report/alumnireport',
    'student/studentreport',
    'student/activestudentreport',
    'student/agewisestudentreport',
    'student/agewisestudentreport_total',
    'admin/users/logindetailreport',
    'report/class_subject',
    'report/sibling_report',
    'report/admission_report',
    'report/student_profile',
    'report/boys_girls_ratio',
    'student/guardianreport',
    'admin/users/admissionreport',
    'report/student_teacher_ratio',
];

// Check if current URI is in Student Module submenu URLs
$isStudentModuleActive = false;
foreach ($student_module_urls as $url) {
    if (strpos($current_uri, $url) === 0) {
        $isStudentModuleActive = true;
        break;
    }
}

// Style for active menu/submenu
$activeStyle = 'background-color: #3f5287; color: #fff;';

?>

<li class="dropdown" <?php echo $isStudentModuleActive ? 'style="'.$activeStyle.'"' : ''; ?>>
    <a class="dropdown-toggle" data-toggle="dropdown" href="#" style="<?php echo $isStudentModuleActive ? $activeStyle : ''; ?>">
        <i class="fa fa-graduation-cap" aria-hidden="true"></i> Student Module
        <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i>
    </a>

    <ul class="dropdown-menu">
        <h2>Student Module</h2>
        <div class="ul_columns">
            <div class="ulbox_shadow_layout">
                <div class="heading_h3">
                    <h3>Student Details</h3>
                    <div class="main_inner">
                        <ul>
                            <?php if ($this->rbac->hasPrivilege('student', 'can_view')) { ?>
                            <li>
                                <a href="<?php echo base_url(); ?>student/search"
                                   style="<?php echo (strpos($current_uri, 'student/search') === 0) ? $activeStyle : ''; ?>">
                                   <span><i class="fa fa-info-circle" aria-hidden="true"></i></span>Student Details
                                </a>
                            </li>
                            <?php } ?>

                            <?php if ($this->rbac->hasPrivilege('student', 'can_add')) { ?>
                            <li>
                                <a href="<?php echo base_url(); ?>student/create"
                                   style="<?php echo (strpos($current_uri, 'student/create') === 0) ? $activeStyle : ''; ?>">
                                   <span><i class="fa fa-file-text-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('student_admission'); ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('admin/certificate/generate_scholar_register/'); ?>"
                                   style="<?php echo (strpos($current_uri, 'admin/certificate/generate_scholar_register') === 0) ? $activeStyle : ''; ?>">
                                   <span><i class="fa fa-check-square-o" aria-hidden="true"></i></span>Renew From
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>report/rte_report" target="_blank"
                                   style="<?php echo (strpos($current_uri, 'report/rte_report') === 0) ? $activeStyle : ''; ?>">
                                   <span><i class="fa fa-list" aria-hidden="true"></i></span>RTE Student List
                                </a>
                            </li>
                            <?php } ?>

                            <?php if ($this->module_lib->hasActive('online_admission') && $this->rbac->hasPrivilege('online_admission', 'can_view')) { ?>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/onlinestudent"
                                   style="<?php echo (strpos($current_uri, 'admin/onlinestudent') === 0) ? $activeStyle : ''; ?>">
                                   <span><i class="fa fa-university" aria-hidden="true"></i></span>Online Admission
                                </a>
                            </li>
                            <?php } 

                     } ?>

                                                <?php
                                              if ($this->rbac->hasPrivilege('disable_student', 'can_view')) {
                                              ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>student/disablestudentslist"><span><i class="fa fa-ban" aria-hidden="true"></i></span><?php echo $this->lang->line('disabled_students'); ?></a>
                                        </li>
                                  
                                           <?php
                                                }
                                             
                                            if ($this->rbac->hasPrivilege('student', 'can_delete')) {
                                            ?>
                                        <li>
                                            <a href="<?php echo site_url('student/bulkdelete'); ?>"><span><i class="fa fa-minus-square-o" aria-hidden="true"></i></span><?php echo $this->lang->line('bulk') . " " . $this->lang->line('delete'); ?></a>
                                        </li>
                                          <?php
                                            } ?>
                                    </ul>
                                    <ul>
                                         <?php
                                            if ($this->module_lib->hasActive('multi_class')) {
                                                if ($this->rbac->hasPrivilege('multi_class_student', 'can_view')) {
                                                ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>student/multiclass"><span><i class="fa fa-users" aria-hidden="true"></i></span><?php echo $this->lang->line('multiclass') . " " . $this->lang->line('student'); ?></a>
                                        </li>
                                                    <?php }
                    				            }
                    				            ?>
                                                <?php 
                                                if ($this->rbac->hasPrivilege('student_categories', 'can_view')) {
                                                    ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>category"><span><i class="fa fa-user" aria-hidden="true"></i></span><?php echo $this->lang->line('student_categories'); ?></a>
                                        </li>
                                                  <?php 
                                                }
                                                    ?>
                                                <?php
                                                if ($this->rbac->hasPrivilege('student_houses', 'can_view')) {
                                                        ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>admin/schoolhouse"><span><i class="fa fa-home" aria-hidden="true"></i></span><?php echo $this->lang->line('house'); ?></a>
                                        </li>
                                               <?php
                                                } ?>
                                                <?php
                                              if ($this->rbac->hasPrivilege('disable_reason', 'can_view')) {
                                                    ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>admin/disable_reason"><span><i class="fa fa-ban" aria-hidden="true"></i></span> <?php echo $this->lang->line('disable') . " " . $this->lang->line('reason'); ?></a>
                                        </li>
                                              <?php
                                                }
                                                ?>

                                                <?php
                    							if ($this->module_lib->hasActive('alumni')) {
                    							    if (($this->rbac->hasPrivilege('manage_alumni', 'can_view')) || ($this->rbac->hasPrivilege('events', 'can_view'))) {
                    							        ?>
                                                <?php if ($this->rbac->hasPrivilege('manage_alumni', 'can_view')) { ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>admin/alumni/alumnilist"><span><i class="fa fa-home" aria-hidden="true"></i></span><?php echo $this->lang->line('alumni'); ?></a>
                                        </li>
                                            <?php } ?>

                                            <?php if ($this->rbac->hasPrivilege('events', 'can_view')) { ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>admin/alumni/events"><span><i class="fa fa-home" aria-hidden="true"></i></span>Events for Passout</a>
                                        </li>
                                            <?php } ?>

                                            <?php if ($this->module_lib->hasActive('alumni')) {
                                                if ($this->rbac->hasPrivilege('alumni_report', 'can_view')) {
                                                    ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>report/alumnireport"><span><i class="fa fa-home" aria-hidden="true"></i></span>Passout Report</a>
                                        </li>
                                             <?php
                                                }
                                            }
                                            }
                                            ?>
                                    </ul>
                               </div>
                           </div>
                               <?php
                                if (($this->rbac->hasPrivilege('student_report', 'can_view') ||
                                        $this->rbac->hasPrivilege('guardian_report', 'can_view') ||
                                        $this->rbac->hasPrivilege('student_history', 'can_view') ||
                                        $this->rbac->hasPrivilege('student_login_credential_report', 'can_view') ||
                                        $this->rbac->hasPrivilege('class_subject_report', 'can_view') ||
                                        $this->rbac->hasPrivilege('admission_report', 'can_view') ||
                                        $this->rbac->hasPrivilege('sibling_report', 'can_view') ||
                                        $this->rbac->hasPrivilege('evaluation_report', 'can_view') ||
                                        $this->rbac->hasPrivilege('student_profile', 'can_view'))) {
                                    ?>
                                   
                                  
                            <div class="heading_h3">
                               <h3>Student Reports</h3>
        	                       <div class="main_inner">
                                        <ul>
                                            <?php
                                            if ($this->rbac->hasPrivilege('student_report', 'can_view')) {?>
                                            <li>
                                                <a href="<?php echo base_url(); ?>student/studentreport"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('student_report'); ?></a>
                                            </li>
                                                    <?php
                                                    } ?>
                                                    <?php
                                                    if ($this->rbac->hasPrivilege('student_report', 'can_view')) {
                                                        ?>
                                            <li>
                                                <a href="<?php echo base_url(); ?>student/activestudentreport"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('student_category_report'); ?></a>
                                            </li>
                                                    <?php
                                                 } ?>

                                                 <?php if ($this->rbac->hasPrivilege('student_gender_ratio_report', 'can_view')) {
                                                    ?>
                                            <li>
                                                <a href="<?php echo base_url(); ?>student/agewisestudentreport"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('age_wise_report'); ?></a>
                                            </li>
                                            <li>
                                                <a href="<?php echo base_url(); ?>student/agewisestudentreport_total"><span><i class="fa fa-file-text-o"></i></span> Age wise report total</a>
                                            </li>
                                                  <?php } ?> 

                                                   <?php if ($this->rbac->hasPrivilege('student_login_credential_report', 'can_view')) { ?>
                                            <li>
                                                <a href="<?php echo base_url(); ?>admin/users/logindetailreport"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('student') . " " . $this->lang->line('login_credential'); ?></a>
                                            </li>
                                                <?php } ?> 
                                                     <?php if ($this->rbac->hasPrivilege('class_subject_report', 'can_view')) {
                                                    ?>
                                            <li>
                                                <a href="<?php echo base_url(); ?>report/class_subject"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('class') . " " . $this->lang->line('subject') . " " . $this->lang->line('report'); ?></a>
                                            </li>
                                                  <?php } 
                                                   if ($this->rbac->hasPrivilege('sibling_report', 'can_view')) { ?>

                                            <li >
                                                <a href="<?php echo base_url(); ?>report/sibling_report"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('sibling') . " " . $this->lang->line('report'); ?></a>
                                            </li>
                                                <?php
                                                }?>
                                        </ul>
                                        <ul>
                                
                                            <?php  if ($this->rbac->hasPrivilege('admission_report', 'can_view')) { ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>report/admission_report"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('admission') . " " . $this->lang->line('report'); ?></a>
                                        </li>
                                            <?php }
                                            if ($this->rbac->hasPrivilege('student_profile', 'can_view')) {
                                                ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>report/student_profile"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('new_admission_report'); ?></a>
                                        </li>
                                              <?php } ?>
                                              <?php if ($this->rbac->hasPrivilege('student_gender_ratio_report', 'can_view')) {
                                                ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>report/boys_girls_ratio"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('gender') . " " . $this->lang->line('ratio') . " " . $this->lang->line('report'); ?></a>
                                        </li>
                                            <?php } ?>
                                                <?php
                                                if ($this->rbac->hasPrivilege('guardian_report', 'can_view')) {
                                                    ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>student/guardianreport"><span><i class="fa fa-file-text-o"></i></span>
                                            <?php echo $this->lang->line('guardian_report'); ?></a>
                                        </li>
                                                    <?php
                                                } ?>
                                                <?php
                                                if ($this->rbac->hasPrivilege('student_history', 'can_view')) {
                                                    ?>
                                        <li>
                                            <a href="<?php echo base_url() ?>admin/users/admissionreport"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('student_history'); ?></a>
                                        </li>
                                            <?php } ?>
                                            <?php if ($this->rbac->hasPrivilege('student_teacher_ratio_report', 'can_view')) { ?>
                                        <li>
                                            <a href="<?php echo base_url(); ?>report/student_teacher_ratio"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('student') . " " . $this->lang->line('teacher') . " " . $this->lang->line('ratio') . " " . $this->lang->line('report'); ?></a>
                                        </li>
                                            <?php } ?>
                                    </ul>
                                </div>
                          </div>
                                <?php
                                    }
                                ?>
                          </div>
                        </div>
                      </ul>
                    </li>

                        <?php } } ?>

                        <?php
            
                        if ($this->module_lib->hasActive('fees_collection')) {
                            
                            if (($this->rbac->hasPrivilege('collect_fees', 'can_view') ||
                                    $this->rbac->hasPrivilege('search_fees_payment', 'can_view') ||
                                    $this->rbac->hasPrivilege('search_due_fees', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_statement', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_carry_forward', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_master', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_group', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_type', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_discount', 'can_view') ||
                                    $this->rbac->hasPrivilege('accountants', 'can_view'))) {
                                ?>
                                
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-bar-chart" aria-hidden="true"></i> Fee Module <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                        <ul class="dropdown-menu">
                        <h2>Fee Module</h2>
                            <div class="ul_columns">
                              <div class="ulbox_shadow_layout">
                                <div class="heading_h3">
                                  <h3>Fees Details</h3>
                                <div class="main_inner">
                                <ul>
                                  <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>studentfee"><span><i class="fa fa-money" aria-hidden="true"></i></span><?php echo $this->lang->line('collect_fees'); ?></a></li>
                          <li><a href="<?php echo base_url(); ?>studentfee/canceltransactions"><span><i class="bi bi-receipt"></i></span>Cancelled Receipt</a></li>
                          <?php
                            }

                            if ($this->rbac->hasPrivilege('search_fees_payment', 'can_view')) {
                            ?>
                          <li><a href="<?php echo base_url(); ?>studentfee/searchpayment"><span><i class="fa fa-search" aria-hidden="true"></i></span>Search Receipt No*</a></li>
                          <?php
                            } ?>
                            <?php
                            

                            if ($this->rbac->hasPrivilege('fees_discount', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/feediscount"> <span><i class="fa fa-percent" aria-hidden="true"></i></span><?php echo $this->lang->line('fees_discount'); ?></a></li>
                        <?php } ?>
                            
                            <?php

                              if ($this->rbac->hasPrivilege('search_due_fees', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>studentfee/feesearch_full"><span><i class="fa fa-caret-square-o-left" aria-hidden="true"></i></span>Previous  Due fees</a></li>
                          <?php
                            } ?>
                        </ul>
                        <ul>
                          <?php 
                          if ($this->rbac->hasPrivilege('fees_master', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/feemaster"><span><i class="fa fa-cc-mastercard" aria-hidden="true"></i></span> <?php echo $this->lang->line('fees_master'); ?></a></li>
                          <?php
                            }

                            if ($this->rbac->hasPrivilege('fees_group', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/feegroup"><span><i class="fa fa-users" aria-hidden="true"></i></span> <?php echo $this->lang->line('fees_group'); ?></a></li>
                          <?php
                            }?>
                           
                            <?php
                            if ($this->rbac->hasPrivilege('fees_type', 'can_view')) {
                          ?>
                          <li><a href="<?php echo base_url(); ?>admin/feetype"><span><i class="fa fa-keyboard-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('fees_type'); ?></a></li>
                           <?php
                            } ?>
                             <?php
                            if ($this->rbac->hasPrivilege('search_due_fees', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>studentfee/feesearch"><span><i class="fa fa-paper-plane" aria-hidden="true"></i></span>Send Due Fee SMS </a></li>
                          <?php
                            } ?>
                            <?php
                             if ($this->rbac->hasPrivilege('fees_reminder', 'can_view')) {
                                ?>
                          <li><a href="<?php echo site_url('admin/feereminder/setting'); ?>"><span><i class="fa fa-bell-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('fees') . " " . $this->lang->line('reminder'); ?></a></li>
                          <?php
                            }
                            ?>
                            
                        </ul>
                      </div>
                    </div>
                       <?php
                    
                    if (($this->rbac->hasPrivilege('fees_statement', 'can_view') ||
                                    $this->rbac->hasPrivilege('balance_fees_report', 'can_view') ||
                                    $this->rbac->hasPrivilege('fees_collection_report', 'can_view') ||
                                    $this->rbac->hasPrivilege('online_fees_collection_report', 'can_view') ||
                                    $this->rbac->hasPrivilege('income_report', 'can_view') ||
                                    $this->rbac->hasPrivilege('expense_report', 'can_view') ||
                                    $this->rbac->hasPrivilege('payroll_report', 'can_view') ||
                                    $this->rbac->hasPrivilege('income_group_report', 'can_view') ||
                                    $this->rbac->hasPrivilege('expense_group_report', 'can_view'))) {
                        ?>
						<div class="heading_h3">
                          <h3>Fees Reports</h3>
                        <div class="main_inner">
                        <ul>
                       
                        <li><a href="<?php echo base_url(); ?>studentfee/collection_report"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report'); ?></a></li>

                        <?php
                    }?>
                    <?php
                    if($this->rbac->hasPrivilege('income_report','can_view')){ ?>

                         <li><a href="<?php echo base_url(); ?>report/combinedincome"><span><i class="fa fa-file-text-o"></i></span> Date Wise Transactions</a></li>

                     <?php } ?>

                     <?php
                                  if ($this->rbac->hasPrivilege('expense_group_report', 'can_view')) {
                            ?> 
                        <li><a href="<?php echo base_url(); ?>studentfee/collection_report_month"><span><i class="fa fa-file-text-o"></i></span> Month Wise Collection <?php echo  $this->lang->line('report'); ?> </a></li>

                    <?php } ?> 
                    <?php       
                        if ($this->rbac->hasPrivilege('expense_group_report', 'can_view')) {
                            ?> 
                         <li><a href="<?php echo base_url(); ?>studentfee/detailed_report_group"><span><i class="fa fa-file-text-o"></i></span> Paid Due Head Wise <?php echo " " . $this->lang->line('report'); ?></a></li>

						<?php } ?>
                           <?php
                    if ($this->rbac->hasPrivilege('balance_fees_report', 'can_view')) {
                        ?>

                        <li><a href="<?php echo base_url(); ?>admin/transaction/studentacademicreport"><span><i class="fa fa-file-text-o"></i></span>
                                <?php echo $this->lang->line('balance_fees_report'); ?></a></li>
                        <?php
                    } ?>
                          

                           
                        </ul>
                        <ul>
                          <?php
                                if ($this->rbac->hasPrivilege('fees_group', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/feegroup/challan"><span><i class="fa fa-print" aria-hidden="true"></i></span> <?php echo "Print Challan " ?> </a></li>
                           
                          <?php
                            if ($this->rbac->hasPrivilege('fees_carry_forward', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url('admin/feesforward'); ?>"><span><i class="fa fa-forward" aria-hidden="true"></i></span> <?php echo $this->lang->line('fees_carry_forward'); ?></a></li>
                          <?php
                            } ?>
                            <?php 
                    if ($this->rbac->hasPrivilege('fees_statement', 'can_view')) {
                        ?>
                        <li><a href="<?php echo base_url(); ?>studentfee/reportbyname"><span><i class="fa fa-forward" aria-hidden="true"></i></span> <?php echo $this->lang->line('fees_statement'); ?></a></li>
                   
                        <li><a href="<?php echo base_url(); ?>studentfee/discount_collection_report"><span><i class="fa fa-forward" aria-hidden="true"></i></span> Discount <?php echo " " . $this->lang->line('report'); ?></a></li>

 
			             <?php
			                        } ?>
			                        <?php 
			          if ($this->rbac->hasPrivilege('online_fees_collection_report', 'can_view')) { ?>
		                        <li><a href="<?php echo base_url(); ?>report/onlinefees_report"><span><i class="fa fa-forward" aria-hidden="true"></i></span> <?php echo $this->lang->line('online') . " " . $this->lang->line('fees') . " " . $this->lang->line('collection') . " " . $this->lang->line('report'); ?></a></li>
                    <?php
                    }
                    }
                 ?>
                        </ul>
                      </div>
                    </div>
                      </div>
                    </div>
                  </ul>
                </li>
            
            <?php } } ?>

            <?php 
            
                if ($this->module_lib->hasActive('student_attendance')) {
                    if (($this->rbac->hasPrivilege('student_attendance', 'can_view') ||
                        $this->rbac->hasPrivilege('student_attendance_report', 'can_view') ||
                        $this->rbac->hasPrivilege('attendance_report', 'can_view'))) {
                    ?>
                
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-gift" aria-hidden="true"></i> <?php echo $this->lang->line('attendance'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu attendance_menu">
                    <h2>Attendance</h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                          <h3>Student Attendance</h3>
                        <div class="main_inner">
                        <ul>
                          <?php
                            if (!is_subAttendence()) {
                                if ($this->rbac->hasPrivilege('student_attendance', 'can_view')) {
                                    ?>
                          <li><a href="<?php echo base_url(); ?>admin/stuattendence"><span><i class="fa fa-clock-o" aria-hidden="true"></i></span> </i> Mark Attendance</a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('attendance_by_date', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/stuattendence/attendencereport"><span><i class="fa fa-calendar" aria-hidden="true"></i></span> Date Wise Report</a></li>
                           <?php
                                }
                            } else {
                                if ($this->rbac->hasPrivilege('student_attendance', 'can_view')) {
                                    ?>
                          <li><a href="<?php echo base_url(); ?>admin/subjectattendence"><span><i class="fa fa-sign-out" aria-hidden="true"></i></span> </i> <?php echo $this->lang->line('period') . " " . $this->lang->line('attendance'); ?></a></li>
                          <?php
                                }
                                if ($this->rbac->hasPrivilege('attendance_by_date', 'can_view')) {
                                    ?>
                          <li><a href="<?php echo site_url('admin/subjectattendence/reportbydate'); ?>"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span> <?php echo $this->lang->line('period') . " " . $this->lang->line('attendance') . " " . $this->lang->line('by') . " " . $this->lang->line('date'); ?></a></li>
                          <?php
                                }
                            }
                             ?>
                              <?php
                    if (!is_subAttendence()) {


                        
                            if ($this->rbac->hasPrivilege('attendance_report', 'can_view')) {
                            ?> 
                            <li><a href="<?php echo base_url(); ?>admin/stuattendence/classattendencereport"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span> Month Wise Report</a></li>
                            <?php
                        }
                        if ($this->rbac->hasPrivilege('student_attendance_type_report', 'can_view')) {
                            ?>
                            <li><a href="<?php echo base_url() ?>report/attendancereport"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span> Type Wise Report</a></li>
                            <?php
                        }
                    } ?>
                    <?php
                    if (is_subAttendence()) {
                        if (($this->rbac->hasPrivilege('student_period_attendance_report', 'can_view'))) {
                            ?>

                            <li><a href="<?php echo site_url('admin/subjectattendence/reportbymonth'); ?>"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span> <?php ?> <?php echo $this->lang->line('period') . " " . $this->lang->line('attendance') . " " . $this->lang->line('report'); ?></a></li>
                            <li><a href="<?php echo site_url('admin/subjectattendence/reportbymonthstudent'); ?>"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span></a> <?php echo $this->lang->line('student') . " " . $this->lang->line('period') . " " . $this->lang->line('attendance'); ?></a></li>
                            <?php
                        }
                    }
                    if ($this->customlib->is_biometricAttendence()) {
                        if ($this->rbac->hasPrivilege('biometric_attendance_log', 'can_view')) {
                            ?>
                            <li><a href="<?php echo site_url('report/biometric_attlog'); ?>"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span> <?php echo $this->lang->line('biometric') . " " . $this->lang->line('attendance') . " " . $this->lang->line('log'); ?></a></li>
                            <?php
                        }
                    } if ($this->rbac->hasPrivilege('daily_attendance_report', 'can_view')) {
                        ?>

                        <li ><a href="<?php echo site_url('report/daily_attendance_report'); ?>"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span> Absent/Present Counting</a></li>

                    <?php } 
                    if ($this->rbac->hasPrivilege('approve_leave', 'can_view')) {
                                ?>
                            <li><a href="<?php echo base_url(); ?>admin/approve_leave"><span><i class="fa fa-clock-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('approve') . " " . $this->lang->line('leave'); ?></a></li>
                             <?php }
                             ?>
                        </ul>
                      </div>
                    </div>
                     <?php
                            if ($this->rbac->hasPrivilege('staff_attendance', 'can_view')) {
                                ?>
                       <div class="heading_h3">
                          <h3>Staff Attendance</h3>
                        <div class="main_inner">
                          <ul>
                                <?php
                            if ($this->rbac->hasPrivilege('staff_attendance', 'can_view')) {
                                ?>
                     
                                <li><a href="<?php echo base_url(); ?>admin/staffattendance"><span><i class="fa fa-file-text-o"></i></span>  Mark Staff Attendance</a></li>
                                <?php
                                }

                            if ($this->rbac->hasPrivilege('staff_attendance_report', 'can_view')) {
                        ?>

                        <li><a href="<?php echo base_url() ?>admin/staffattendance/attendancereport"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('staff_attendance_report'); ?></a></li>
                    <?php } ?>
                     <?php
                            if ($this->rbac->hasPrivilege('approve_leave_request', 'can_view')) {
                                ?>
                                <li><a href="<?php echo base_url(); ?>admin/leaverequest/leaverequest"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('approve_leave_request'); ?></a></li>

                                <?php
                            }
                            if ($this->rbac->hasPrivilege('apply_leave', 'can_view')) {
                                ?>
                                <li><a href="<?php echo base_url(); ?>admin/staff/leaverequest"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('apply_leave'); ?></a></li>
                                <?php
                            }
                            if ($this->rbac->hasPrivilege('leave_types', 'can_view')) {
                                ?>

                                <li><a href="<?php echo base_url(); ?>admin/leavetypes"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('leave_type'); ?></a></li>

                                <?php
                            } ?>
                          </ul>
                        </div>
                      </div>
                        <?php }
                        ?>
                    </div>
                  </ul>
                </li>
            
            <?php } } ?>

            <?php
            
            if ($this->module_lib->hasActive('examination')) {
                if (($this->rbac->hasPrivilege('exam_group', 'can_view') ||
                        $this->rbac->hasPrivilege('exam_result', 'can_view') ||
                        $this->rbac->hasPrivilege('design_admit_card', 'can_view') ||
                        $this->rbac->hasPrivilege('print_admit_card', 'can_view') ||
                        $this->rbac->hasPrivilege('print_admit_card', 'can_view') ||
                        $this->rbac->hasPrivilege('design_marksheet', 'can_view') ||
                        $this->rbac->hasPrivilege('print_marksheet', 'can_view') ||
                        $this->rbac->hasPrivilege('marks_grade', 'can_view')
                        )) {
                    ?>
            
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-book" aria-hidden="true"></i> <?php echo $this->lang->line('exam'); ?> Module <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu exam_module_menu">
                    <h2>Exam Master</h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                          <h3>Exam Card</h3>
                        <div class="main_inner">
                        <ul>
                          <?php if ($this->rbac->hasPrivilege('exam_group', 'can_view')) { ?>
                          <li><a href="<?php echo site_url('admin/examgroup'); ?>"><span><i class="fa fa-users" aria-hidden="true"></i></span><?php echo $this->lang->line('exam') . " " . $this->lang->line('group') ?></a></li>
                          <?php }
                            ?>
                          <li><a href="<?php echo site_url('admin/exam_schedule'); ?>"><span><i class="fa fa-table" aria-hidden="true"></i></span> Print <?php echo $this->lang->line('exam_timetable'); ?></a></li>
                          <?php
                             if ($this->rbac->hasPrivilege('design_marksheet', 'can_view')) {
                                ?>
                          <li><a href="<?php echo site_url('admin/marksheet'); ?>"><span><i class="fa fa-certificate" aria-hidden="true"></i></span> <?php echo $this->lang->line('design') . " " . $this->lang->line('marksheet') ?></a></li>
                          <?php
                            } 
                            if ($this->rbac->hasPrivilege('design_admit_card', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/admitcard"><span><i class="fa fa-id-card" aria-hidden="true"></i></span> <?php echo $this->lang->line('design') . " " . $this->lang->line('admit') . " " . $this->lang->line('card'); ?></a></li>
                          <?php
                            }
                            if ($this->rbac->hasPrivilege('print_admit_card', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/examresult/admitcard"><span><i class="fa fa-print" aria-hidden="true"></i></span> <?php echo $this->lang->line('print') . " " . $this->lang->line('admit') . " " . $this->lang->line('card'); ?> </a></li>
                          <?php
                            }if ($this->rbac->hasPrivilege('print_admit_card', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/examresult/generate_roll_no"><span><i class="fa fa-sort-numeric-asc" aria-hidden="true"></i></span> Generate Roll No</a></li>
                        <?php } ?>
                        <!--
                        <?php
                            
                         if ($this->rbac->hasPrivilege('print_admit_card', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/examresult/scholar_register_form"><span><i class="fa fa-graduation-cap" aria-hidden="true"></i></span> Scholar Entry</a></li>
                          <?php
                            }
                        ?>
                        -->
                        </ul>
                      </div>
                    </div>
                      <?php
                            if ($this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
                                ?>
                          <div class="heading_h3">
                          <h3>Exam Result</h3>
                        <div class="main_inner">
                        <ul>
                          
                          <li><a href="<?php echo base_url(); ?>admin/examresult/marksheet"><span><i class="fa fa-check-circle-o" aria-hidden="true"></i> </span> <?php echo $this->lang->line('exam') . " Wise " . $this->lang->line('marksheet'); ?></a></li>
                        
                          
                            <?php
                             if ($this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/examresult/final_marksheet"><span><i class="fa fa-calendar" aria-hidden="true"></i></span> Annual <?php echo $this->lang->line('marksheet'); ?></a></li>
                          <?php
                            }


                            if ($this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/examresult/marksheet_summary"><span><i class="fa fa-list-alt" aria-hidden="true"></i></span> Result Green Sheet</a></li>
                          <?php
                            } ?>
                             <?php if ($this->rbac->hasPrivilege('marks_grade', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/grade"><span><i class="fa fa-thumb-tack" aria-hidden="true"></i></span> Set Marks Grading</a></li>
                          <?php
                                 } 
                                 if ($this->rbac->hasPrivilege('exam_result', 'can_view')) {
                                ?>
                          <li><a href="<?php echo site_url('admin/examresult'); ?>"><span><i class="fa fa-list-alt" aria-hidden="true"></i></span> <?php echo $this->lang->line('exam') . " " . $this->lang->line('result'); ?></a></li>
                          <?php
                            }

                                if (($this->rbac->hasPrivilege('rank_report', 'can_view'))) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/examresult/rankreport"><span><i class="fa fa-trophy" aria-hidden="true"></i></span> Student Rank Report</a></li>
                          <?php
                            }

                            ?>
                        </ul>
                      </div>
                    </div>
                    <?php
                            } ?>
                    <div class="heading_h3">
                          <h3>Online Examinations</h3>
                        <div class="main_inner">
                        <ul>
                          <?php
                            if ($this->rbac->hasPrivilege('online_examination', 'can_view')) {
                                ?>
                                <li><a href="<?php echo base_url(); ?>admin/onlineexam"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('online') . " " . $this->lang->line('exam'); ?></a></li>
                                <?php
                            }
                            if ($this->rbac->hasPrivilege('question_bank', 'can_view')) {
                                ?>
                                <li><a href="<?php echo base_url(); ?>admin/question"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('question') . " " . $this->lang->line('bank'); ?></a></li>
                                <?php
                            }

                            if ($this->module_lib->hasActive('online_examination')) {
                                if (($this->rbac->hasPrivilege('online_exam_wise_report', 'can_view') ||
                                        $this->rbac->hasPrivilege('online_exams_report', 'can_view') ||
                                        $this->rbac->hasPrivilege('online_exams_attempt_report', 'can_view') ||
                                        $this->rbac->hasPrivilege('online_exams_rank_report', 'can_view')
                                        )) {
                                    ?>
                                    <li><a href="<?php echo base_url(); ?>admin/onlineexam/report"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('online') . " " . $this->lang->line('exam') . " " . $this->lang->line('result'); ?></a></li>
                                    <?php
                                }
                            }
                          if ($this->rbac->hasPrivilege('online_exams_report', 'can_view')) {
                        ?>
                        <li><a href="<?php echo base_url() ?>report/onlineexams"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('exams') . " " . $this->lang->line('report'); ?></a></li>
                        <?php
                    }
                     if ($this->rbac->hasPrivilege('online_exams_attempt_report', 'can_view')) {
                        ?>
                              <li><a href="<?php echo base_url() ?>report/onlineexamattend"><span><i class="fa fa-file-text-o"></i> </span><?php echo $this->lang->line('exams') . " " . $this->lang->line('attempt') . " " . $this->lang->line('report'); ?></a></li>
                                  <?php
                              }
                              if ($this->rbac->hasPrivilege('online_exams_rank_report', 'can_view')) {
                                  ?>
                                  <li><a href="<?php echo base_url() ?>report/onlineexamrank"><span><i class="fa fa-file-text-o"></i></span><?php echo $this->lang->line('exams') . " " . $this->lang->line('rank') . " " . $this->lang->line('report'); ?></a></li>
                                      <?php
                                  }

                            ?>  
                        </ul>
                      </div>
                    </div>
                    </div>
                  </div>
                  </ul>
                </li>

            <?php } } ?>

            <?php
                
                if ($this->module_lib->hasActive('certificate')) {
                    if (($this->rbac->hasPrivilege('student_certificate', 'can_view') ||
                        $this->rbac->hasPrivilege('generate_certificate', 'can_view') ||
                        $this->rbac->hasPrivilege('student_id_card', 'can_view') ||
                        $this->rbac->hasPrivilege('generate_id_card', 'can_view') ||
                        $this->rbac->hasPrivilege('staff_id_card', 'can_view') ||
                        $this->rbac->hasPrivilege('generate_staff_id_card', 'can_view'))) {
                    ?>
                <li class="dropdown ">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-certificate" aria-hidden="true"></i> <span><?php echo $this->lang->line('certificate'); ?> & <?php echo $this->lang->line('icard'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu certificate_card_menu  float_rightalin">
                    <h2> <?php echo $this->lang->line('certificate'); ?> & ID</h2>
                    <div class="ul_columns">
                       <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                          <h3>Certificate</h3>
                        <div class="main_inner">
                        <ul>
                          <?php
                            if ($this->rbac->hasPrivilege('student_certificate', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/certificate/"><span><i class="fa fa-certificate" aria-hidden="true"></i></span>  <?php echo $this->lang->line('design'); ?> <?php echo $this->lang->line('certificate'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('generate_certificate', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/generatecertificate/"><span><i class="fa fa-plus-circle" aria-hidden="true"></i></span>   <?php echo $this->lang->line('generate'); ?> TC & <?php echo $this->lang->line('certificate'); ?></a></li>
                           <?php
                            }

                            if ($this->rbac->hasPrivilege('generate_certificate', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/generatecertificate/genratedcerti/"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span>    TC & <?php echo $this->lang->line('certificate'); ?> Report</a></li>
                          <?php
                            } ?>
                          </ul>
                        </div>
                      </div>
                      <div class="heading_h3">
                          <h3>Print ID Card</h3>
                        <div class="main_inner">
                        <ul>
                           <?php
                            if ($this->rbac->hasPrivilege('generate_id_card', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url('admin/generateidcard/'); ?>"><span><i class="fa fa-print" aria-hidden="true"></i></span>    <?php echo $this->lang->line('print'); ?> Student <?php echo $this->lang->line('icard'); ?></a></li>
                        <?php  } ?>
                         <?php 
                            if ($this->rbac->hasPrivilege('generate_staff_id_card', 'can_view')) {
                               ?>
                          <li><a href="<?php echo base_url('admin/generatestaffidcard/'); ?>"><span><i class="fa fa-print" aria-hidden="true"></i></span>    <?php echo $this->lang->line('print'); ?> <?php echo $this->lang->line('staff'); ?> <?php echo $this->lang->line('icard'); ?></a></li>

                        <?php }  ?> 
                        <?php if ($this->rbac->hasPrivilege('student_id_card', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url('admin/studentidcard/'); ?>"><span><i class="fa fa-id-card-o" aria-hidden="true"></i></span>    Design <?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('icard'); ?></a></li>
                           <?php
                            } ?>
                           <?php
                            if ($this->rbac->hasPrivilege('staff_id_card', 'can_view')) {
                               ?>
                          <li><a href="<?php echo base_url('admin/staffidcard/'); ?>"><span><i class="fa fa-id-card-o" aria-hidden="true"></i></span>   Design <?php echo $this->lang->line('staff'); ?> <?php echo $this->lang->line('icard'); ?></a></li>
                          <?php 
                            } ?>
                        </ul>
                      </div>
                    </div>
                    </div>
                  </ul>
                </li>

            <?php } } ?>

           <?php
                
            if ($this->module_lib->hasActive('transport')) {
                    
                    if (($this->rbac->hasPrivilege('routes', 'can_view') ||
                        $this->rbac->hasPrivilege('vehicle', 'can_view') ||
                        $this->rbac->hasPrivilege('assign_vehicle', 'can_view') ||
                        $this->rbac->hasPrivilege('assign_vehicle', 'can_view'))) {
                    ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-truck" aria-hidden="true"></i> <?php echo $this->lang->line('transport'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu float_rightalin">
                    <h2> <?php echo $this->lang->line('transport'); ?></h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                          <?php
                                 if ($this->rbac->hasPrivilege('routes', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>student/search"><span><i class="fa fa-user-secret" aria-hidden="true"></i></span>    Assign Students</a></li>
                           <?php
                                     }
                         
                              if ($this->rbac->hasPrivilege('transport', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/vehroute/generate_transport_pass"><span><i class="fa fa-file-o" aria-hidden="true"></i></span>     Generate Transport Pass </a></li>
                          <?php
                            }

                          
                                if ($this->module_lib->hasActive('transport')) {
                                  if ($this->rbac->hasPrivilege('transport_report', 'can_view')) {
                                                        ?>
                          <li><a href="<?php echo base_url(); ?>report/station_wise_student"><span><i class="fa fa-calculator" aria-hidden="true"></i></span>     Route Wise Counting</a></li>
                           <?php
                                                    }
                                                }

                                                   if ($this->module_lib->hasActive('transport')) {
                                  if ($this->rbac->hasPrivilege('transport_report', 'can_view')) {
                                                        ?>
                          <li><a href="<?php echo base_url(); ?>admin/route/studenttransportdetails"><span><i class="fa fa-bus" aria-hidden="true"></i></span>     Route & Bus Wise List</a></li>
                           <?php
                                                    }
                                                }
                             if ($this->rbac->hasPrivilege('routes', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/pickuppoint"><span><i class="fa fa-location-arrow"></i></span> <?php echo $this->lang->line('pickup_point'); ?></a></li>
                        <?php } 
                             if ($this->rbac->hasPrivilege('routes', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/route"><span><i class="bi bi-router"></i></span> <?php echo $this->lang->line('routes'); ?></a></li>
                        <?php } ?>
                          <?php
                            
                            if ($this->rbac->hasPrivilege('vehicle', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/vehicle"><span><i class="fa fa-car" aria-hidden="true"></i></span> <?php echo $this->lang->line('vehicles'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('assign_vehicle', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/vehroute"><span><i class="fa fa-bus" aria-hidden="true"></i></span> <?php echo $this->lang->line('assign_vehicle'); ?></a></li>
                          <?php
                            }
                            if ($this->rbac->hasPrivilege('assign_vehicle', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/pickuppoint/assign"><span><i class="fa fa-road" aria-hidden="true"></i></span> <?php echo $this->lang->line('route_pickup_point'); ?></a></li>
                          <?php
                            }
                            ?>
                        </ul>
                      </div>
                    </div>
                  </div>
                    </div>
                  </ul>
                </li>
                
            <?php } } ?>

            <?php
            
            if ($this->module_lib->hasActive('hostel')) {
                
                if (($this->rbac->hasPrivilege('hostel_rooms', 'can_view') ||
                        $this->rbac->hasPrivilege('room_type', 'can_view') ||
                        $this->rbac->hasPrivilege('hostel', 'can_view'))) {
                    ?>
                
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-bed" aria-hidden="true"></i> <span><?php echo $this->lang->line('hostel'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu float_rightalin">
                    <h2> <span><?php echo $this->lang->line('hostel'); ?></h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                           <?php
                            if ($this->rbac->hasPrivilege('hostel_rooms', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>student/search"><span><i class="fa fa-tasks" aria-hidden="true"></i></span>   Assign Students</a></li>
                          <li><a href="<?php echo base_url(); ?>admin/hostelroom"><span><i class="fa fa-bed" aria-hidden="true"></i></span>    <?php echo $this->lang->line('hostel_rooms'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('room_type', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/roomtype"><span><i class="fa fa-keyboard-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('room_type'); ?></a></li>
                            <?php
                            } ?>
                            
                            <?php
                             if ($this->module_lib->hasActive('hostel')) {
                                  if ($this->rbac->hasPrivilege('hostel_report', 'can_view')) {
                                                        ?>
                          <li><a href="<?php echo base_url(); ?>admin/hostelroom/studenthosteldetails"><span><i class="fa fa-list" aria-hidden="true"></i></span>     Class & Room Wise List</a></li>
                           <?php
                                                    }
                                                }
                                              
            ?>              
                        <?php
                            if ($this->rbac->hasPrivilege('hostel', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/hostel"><span><i class="fa fa-bed" aria-hidden="true"></i></span> Manage <?php echo $this->lang->line('hostel'); ?></a></li>
                           <?php
                            } ?>
                        </ul>
                        
                    </div>
                  </ul>
                </li>
            
            <?php } } ?>

            <!-- added on 16/01/26 -->
              <?php
if ($this->module_lib->hasActive('extra_fee')) {
                if (
                        $this->rbac->hasPrivilege('extra_fee_type', 'can_view')
                        ) {
                    ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i style="color: #a95dff;" class="fa fa-money" aria-hidden="true"></i> <span>Extra Fee <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu float_rightalin">
                    <h2> <span>Extra Fee</h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                           <?php
                            if ($this->rbac->hasPrivilege('extra_fee_type', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/extrafeetype"><span><i class="fa fa-keyboard-o" aria-hidden="true"></i></span>Extra Fee Type</a></li>
                            <?php
                            } ?>
                        </ul>
                        
                    </div>
                  </ul>
                </li>
                 <?php
                }
            }
            ?>
            <!-- end -->

              
            <?php
            
            if ($this->module_lib->hasActive('homework')) {
                if (($this->rbac->hasPrivilege('homework', 'can_view'))) {
                    ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> <?php echo $this->lang->line('homework'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu float_rightalin">
                    <h2> <?php echo $this->lang->line('homework'); ?></h2>
                    <div class="ul_columns">
                        <ul>
                          <?php if ($this->rbac->hasPrivilege('homework', 'can_view')) { 
                          if ($this->rbac->hasPrivilege('homework', 'can_view')) { ?>
                                <li><a href="<?php echo base_url(); ?>homework"><span><i class="fa fa-angle-double-right"></i></span> Add/View Homework</a></li>
                    <?php }  


                           } 
                          

                          if ($this->rbac->hasPrivilege('homehork_evaluation_report', 'can_view')) {
                    ?>
                        <li><a href="<?php echo base_url(); ?>homework/evaluation_report"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('homework') . " " . $this->lang->line('evaluation_report'); ?></a></li>

                    <?php }
                    ?>
                        </ul>
                    </div>
                  </ul>
                </li>

            <?php } } ?>

            <?php 
                if ($this->module_lib->hasActive('system_settings')) {
                    if (($this->rbac->hasPrivilege('general_setting', 'can_edit') ||
                            $this->rbac->hasPrivilege('session_setting', 'can_view') ||
                            $this->rbac->hasPrivilege('notification_setting', 'can_edit') ||
                            $this->rbac->hasPrivilege('sms_setting', 'can_edit') ||
                            $this->rbac->hasPrivilege('email_setting', 'can_edit') ||
                            $this->rbac->hasPrivilege('payment_methods', 'can_edit') ||
                            $this->rbac->hasPrivilege('languages', 'can_view') ||
                            $this->rbac->hasPrivilege('languages', 'can_add') ||
                            $this->rbac->hasPrivilege('backup_restore', 'can_view') )) {
                    ?>
                
                <li class="dropdown">
                  <a class="dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" href="#"><i class="fa fa-cog" aria-hidden="true"></i>System Settings <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu float_rightalin">
                    <h2> Settings</h2>
                    <div class="ul_columns">
                       <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                         <?php
                            if ($this->rbac->hasPrivilege('general_setting', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>schsettings"><span><i class="fa fa-cog" aria-hidden="true"></i></span> <?php echo $this->lang->line('general_settings'); ?></a></li>
                           <?php
                            }

                            if ($this->rbac->hasPrivilege('session_setting', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>sessions"><span><i class="fa fa-cog" aria-hidden="true"></i></span>  <?php echo $this->lang->line('session_setting'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('notification_setting', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/notification/setting"><span><i class="fa fa-bell-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('notification_setting'); ?></a></li>
                          <?php
                            } ?>
                             <?php
                             if ($this->rbac->hasPrivilege('superadmin')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/roles"><span><i class="fa fa-users" aria-hidden="true"></i></span> <?php echo $this->lang->line('roles_permissions'); ?></a></li>
                          <?php
                            }
                            ?>


                           <?php if ($this->rbac->hasPrivilege('print_header_footer', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/print_headerfooter"><span><i class="fa fa-print" aria-hidden="true"></i></span> <?php echo $this->lang->line('print_headerfooter'); ?></a></li>
                          <?php
                            } ?>
                          <?php if ($this->rbac->hasPrivilege('ip_restriction', 'can_view')) { ?>
                            
                            <li><a href="<?php echo base_url(); ?>schsettings/ip_restriction"><span><i class="fa fa-ban" aria-hidden="true"></i></span> IP Restriction</a></li>
                          
                           <?php } ?>  
                          
                        </ul>
                      </div>
                    </div>
                     <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                           
                            <?php
                            if ($this->rbac->hasPrivilege('general_setting', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>schsettings/holiday_list"><span><i class="fa fa-list" aria-hidden="true"></i></span> Holiday List</a></li>
                          <?php
                            } ?>
                            <?php if ($this->rbac->hasPrivilege('notification_setting', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>schsettings/bank/"><span><i class="fa fa-university" aria-hidden="true"></i></span> Bank Accounts</a></li>
                          <?php
                            }
                            ?>
                            <?php
                            if ($this->rbac->hasPrivilege('email_setting', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>emailconfig"><span><i class="fa fa-envelope-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('email_setting'); ?></a></li>
                           <?php
                            } ?>
                         
                           
                           <?php

                            if ($this->rbac->hasPrivilege('payment_methods', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/paymentsettings"><span><i class="fa fa-credit-card-alt" aria-hidden="true"></i></span> <?php echo $this->lang->line('payment_methods'); ?></a></li>
                          <?php } ?>
                           
                             <?php
                             if ($this->rbac->hasPrivilege('student_profile_update', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>student/profilesetting"><span><i class="fa fa-user" aria-hidden="true"></i></span> Student Settings</a></li>
                           <?php
                                } ?>
                          
                        </ul>
                      </div>
                    </div>
                     <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                         <?php
                            if ($this->rbac->hasPrivilege('languages', 'can_add')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/language"><span><i class="fa fa-language" aria-hidden="true"></i></span> <?php echo $this->lang->line('languages'); ?></a></li>
                            <?php
                            }
                            if ($this->rbac->hasPrivilege('user_status')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/users"><span><i class="fa fa-user" aria-hidden="true"></i></span> <?php echo $this->lang->line('users'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('superadmin')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/module"><span><i class="fa fa-flag" aria-hidden="true"></i></span> <?php echo $this->lang->line('modules'); ?></a></li>
                           <?php
                            } 
                            if ($this->rbac->hasPrivilege('custom_fields', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/customfield"><span><i class="fa fa-columns" aria-hidden="true"></i></span>  <?php echo $this->lang->line('custom') . " " . $this->lang->line('fields'); ?></a></li>
                        <?php } ?>
                        <?php
                        if ($this->rbac->hasPrivilege('system_fields', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/systemfield"><span><i class="fa fa-assistive-listening-systems" aria-hidden="true"></i></span> <?php echo $this->lang->line('system') . " " . $this->lang->line('fields'); ?></a></li>
                          <?php } ?>
                        </ul>
                      </div>
                    </div>
                     <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                           <?php 
                           if ($this->rbac->hasPrivilege('user_log', 'can_view')) {
                                ?>
                                <li class="<?php echo set_Submenu('Reports/userlog'); ?>"><a href="<?php echo base_url(); ?>admin/userlog"><span><i class="fa fa-angle-double-right"></i></span> Login history</a></li>
                                        <?php
                            } ?>
                            <?php 
                             if ($this->rbac->hasPrivilege('superadmin')) {
                            ?>
                          <li><a href="<?php echo base_url(); ?>admin/captcha"><span><i class="fa fa-cog" aria-hidden="true"></i></span> <?php echo $this->lang->line('captcha_setting'); ?></a></li>
                           <?php } ?>
                            
                         <?php
                                     if ($this->rbac->hasPrivilege('superadmin')) {
                                    ?>
                          <li><a href="<?php echo site_url('admin/admin/filetype'); ?>"><span><i class="fa fa-file" aria-hidden="true"></i></span> <?php echo $this->lang->line('file_types'); ?></a></li>
                           <?php
                    }
                                if ($this->rbac->hasPrivilege('superadmin')) {
                                    ?>
                          <li><a href="<?php echo base_url(); ?>admin/updater"><span><i class="fa fa-pencil-square-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('system_update') ?></a></li>
                           <?php } ?>
                            <?php if ($this->rbac->hasPrivilege('backup', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/admin/backup"><span><i class="fa fa-window-restore" aria-hidden="true"></i></span> <?php echo $this->lang->line('backup / restore'); ?></a></li>
                           <?php
                            } ?> 
                            

                        </ul>
                      </div>
                    </div>
                      </div>
                    </div>
                  </ul>
                </li>

            <?php } } ?>

                  <?php
            if ($this->module_lib->hasActive('communicate')) {
                if (($this->rbac->hasPrivilege('notice_board', 'can_view') ||
                        $this->rbac->hasPrivilege('email', 'can_view') ||
                        $this->rbac->hasPrivilege('sms', 'can_view') ||
                        $this->rbac->hasPrivilege('email_sms_log', 'can_view'))) {
                    ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-comments-o" aria-hidden="true"></i> <?php echo $this->lang->line('communicate');
                    ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu">
                    <h2> <?php echo $this->lang->line('communicate');
                    ?></h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                           <?php
                            if ($this->rbac->hasPrivilege('notice_board', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/notification"><span><i class="fa fa-rocket" aria-hidden="true"></i></span>      Send SMS in App</a></li>
                           <?php
                            }
                                if ($this->rbac->hasPrivilege('sms', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/mailsms/compose_sms"><span><i class="fa fa-text-width" aria-hidden="true"></i></span> <?php echo $this->lang->line('send') . " Text " . $this->lang->line('sms') ?></a></li>
                           <?php
                            }
                         
                            if ($this->rbac->hasPrivilege('email', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/mailsms/add_msg_template"><span><i class="fa fa-commenting-o" aria-hidden="true"></i></span>      Add Message Template</a></li>

                                <?php
                            }
                                ?>
                                 <?php
                           if ($this->rbac->hasPrivilege('email_sms_log', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/mailsms/index"><span><i class="fa fa-history" aria-hidden="true"></i></span>      SMS History</a></li>
                          <?php } ?>
                          
                           <?php if ($this->rbac->hasPrivilege('sms_setting', 'can_view')) {
                                ?>
                                <li class="<?php echo set_Submenu('smsconfig/index'); ?>"><a href="<?php echo base_url(); ?>smsconfig"><span><i class="fa fa-cog" aria-hidden="true"></i></span> SMS API Setting</a></li>
                                <?php
                            } ?>
                        </ul>
                      </div>
                    </div>
                  </div>
                    </div>
                  </ul>
                </li>
                 <?php
                }
            }
            ?>

              <?php
            if ($this->module_lib->hasActive('academics')) {
                if (($this->rbac->hasPrivilege('class_timetable', 'can_view') ||
                        $this->rbac->hasPrivilege('teachers_timetable', 'can_view') ||
                        $this->rbac->hasPrivilege('assign_class_teacher', 'can_view') ||
                        $this->rbac->hasPrivilege('promote_student', 'can_view') ||
                        $this->rbac->hasPrivilege('subject_group', 'can_view') ||
                        $this->rbac->hasPrivilege('section', 'can_view') ||
                        $this->rbac->hasPrivilege('subject', 'can_view') ||
                        $this->rbac->hasPrivilege('class', 'can_view') ||
                        $this->rbac->hasPrivilege('section', 'can_view')
                        )) {
                    ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-file-text" aria-hidden="true"></i> Class & Subject <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu">
                    <h2> Class & Promote</h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                          <?php
                            if ($this->rbac->hasPrivilege('class', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>classes"><span><i class="fa fa-user-secret" aria-hidden="true"></i></span> <?php echo $this->lang->line('class'); ?></a></li>
                           <?php
                            }

                            if ($this->rbac->hasPrivilege('section', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>sections"><span><i class="fa fa-puzzle-piece" aria-hidden="true"></i></span> <?php echo $this->lang->line('sections'); ?></a></li>
                           <?php
                            }
                            ?>

                           <?php
                           
                            if ($this->rbac->hasPrivilege('subject', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/subject"><span><i class="fa fa-book" aria-hidden="true"></i></span>   <?php echo $this->lang->line('subjects'); ?></a></li> <?php }?>
                           
                           <?php if ($this->rbac->hasPrivilege('subject_group', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url('admin/subjectgroup'); ?>"><span><i class="fa fa-users" aria-hidden="true"></i></span> <?php echo $this->lang->line('subject') . " " . $this->lang->line('group') ?></a></li>
                        <?php } ?>
                        </ul>
                      </div>
                    </div>
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                          <?php
                           if ($this->rbac->hasPrivilege('assign_class_teacher', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/teacher/assign_class_teacher"><span><i class="fa fa-user-secret" aria-hidden="true"></i></span>   <?php echo $this->lang->line('assign_class_teacher'); ?></a></li>
                          <?php
                            } ?>

                            <?php if ($this->rbac->hasPrivilege('class_timetable', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/timetable/classreport"><span><i class="fa fa-table" aria-hidden="true"></i></span>  <?php echo $this->lang->line('class_timetable'); ?>e</a></li>
                     <?php
                      } ?>

                       <?php if ($this->rbac->hasPrivilege('teachers_time_table', 'can_view')) {
                          ?>
                          <li><a href="<?php echo base_url(); ?>admin/timetable/mytimetable"><span><i class="fa fa-male" aria-hidden="true"></i></span>   <?php echo $this->lang->line('teachers') . " " . $this->lang->line('timetable') ?></a></li>
                           <?php
                            } ?>

                           <?php if ($this->rbac->hasPrivilege('promote_student', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/stdtransfer"><span><i class="fa fa-user-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('promote_students'); ?></a></li>
                          <?php
                            } ?>
                        </ul>
                      </div>
                    </div>
                        </div>
                    </div>
                  </ul>
                </li>
                 <?php
                }
            }
            ?>


            <?php
            if ($this->module_lib->hasActive('lesson_plan')) {
                if (($this->rbac->hasPrivilege('manage_lesson_plan', 'can_view')) || ($this->rbac->hasPrivilege('manage_syllabus_status', 'can_view')) || ($this->rbac->hasPrivilege('lesson', 'can_view')) || ($this->rbac->hasPrivilege('topic', 'can_view'))) {
                    ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-video-camera" aria-hidden="true"></i> <?php echo $this->lang->line('lesson_plan'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu">
                    <h2> Video & Notes</h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                          <h3>Video</h3>
                        <div class="main_inner">
                        <ul>
                          <?php if ($this->rbac->hasPrivilege('manage_lesson_plan', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/syllabus"><span><i class="fa fa-sticky-note" aria-hidden="true"></i></span> <?php echo $this->lang->line('manage_lesson_plan'); ?></a></li>
                          <?php } ?>
                          <?php if ($this->rbac->hasPrivilege('manage_syllabus_status', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/syllabus/status"><span><i class="bi bi-kanban"></i></span>  <?php echo $this->lang->line('manage_syllabus_status'); ?></a></li>
                          <?php } if ($this->rbac->hasPrivilege('lesson', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/lessonplan/lesson"><span><i class="fa fa-list-alt" aria-hidden="true"></i></span> <?php echo $this->lang->line('lesson'); ?></a></li>
                          <?php } if ($this->rbac->hasPrivilege('topic', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/lessonplan/topic"><span><i class="fa fa-tasks" aria-hidden="true"></i></span> <?php echo $this->lang->line('topic'); ?></a></li>
                          <?php } 

                            if (($this->rbac->hasPrivilege('syllabus_status_report', 'can_view') || $this->rbac->hasPrivilege('teacher_syllabus_status_report', 'can_view'))) {
                                    ?>
                          <li><a href="<?php echo base_url(); ?>report/lesson_plan"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span> <?php echo $this->lang->line('reports'); ?></a></li>
                           <?php
                                }

                                ?>
                                
                        <?php
                    if ($this->rbac->hasPrivilege('teacher_syllabus_status_report', 'can_view')) {
                        ?>
                        <li><a href="<?php echo base_url(); ?>report/teachersyllabusstatus"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('subject_lesson_plan_report'); ?></a></li>
                        <?php } ?>
                        </ul>
                      </div>
                    </div>
                    <div class="heading_h3">
                          <h3>Notes & Paper</h3>
                        <div class="main_inner">
                          <ul>
                             <?php if ($this->rbac->hasPrivilege('upload_content', 'can_view')) { ?>
                                <li><a href="<?php echo base_url(); ?>admin/content"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('upload_content'); ?></a></li>
                    <?php } ?>
                            <li><a href="<?php echo base_url(); ?>admin/content/assignment"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('assignments'); ?></a></li>
                            <li><a href="<?php echo base_url(); ?>admin/content/studymaterial"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('study_material'); ?></a></li>
                            <li><a href="<?php echo base_url(); ?>admin/content/syllabus"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('syllabus'); ?></a></li>
                            <li><a href="<?php echo base_url(); ?>admin/content/other"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('other_downloads'); ?></a></li>
                          </ul>
                        </div>
                      </div>
                  </div>
                    </div>
                  </ul>
                </li>
                 <?php }
            }
            ?>

           
             <?php
            if($this->module_lib->hasModule('zoom_live_classes')){
              if($this->module_lib->hasActive('zoom_live_classes')){
                if(($this->rbac->hasPrivilege('setting','can_view')) || ($this->rbac->hasPrivilege('live_classes','can_view')) || ($this->rbac->hasPrivilege('live_meeting','can_view'))){ ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-diamond" aria-hidden="true"></i>Live Class <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu live_class_menu">
                    <h2> Live Class</h2>
                    <div class="ul_columns">
                       <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                          <h3>Zoom live</h3>
                        <div class="main_inner">
                        <ul>
                          <?php if($this->rbac->hasPrivilege('live_classes','can_view')){
                        ?>
                          <li><a href="<?php echo base_url('admin/conference/timetable'); ?>"><span><i class="fa fa-video-camera" aria-hidden="true"></i></span> <?php echo $this->lang->line('live_class'); ?></a></li>
                          <?php } ?>
                          <?php
                          if($this->rbac->hasPrivilege('live_classes_report','can_view')){
                                ?>
                          <li><a href="<?php echo base_url('admin/conference/class_report'); ?>"><span><i class="bi bi-camera-reels"></i></span> <?php echo $this->lang->line('live_class').' '.$this->lang->line('report'); ?></a></li>
                           <?php }

                            if($this->rbac->hasPrivilege('live_meeting','can_view')){
                                ?>
                          <li><a href="<?php echo base_url('admin/conference/meeting'); ?>"><span><i class="fa fa-file-video-o" aria-hidden="true"></i></span> Staff <?php echo $this->lang->line('live_meeting'); ?> </a></li>
                          <?php } ?>
                          <?php  

                           if($this->rbac->hasPrivilege('live_meeting_report','can_view')){
                            ?>
                          <li><a href="<?php echo base_url('admin/conference/meeting_report'); ?>"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span> Staff <?php echo $this->lang->line('live_meeting').' '.$this->lang->line('report'); ?></a></li>
                          <?php } ?>
                            <?php if($this->rbac->hasPrivilege('setting','can_view')){
                            ?>
                          <li><a href="<?php echo base_url('admin/conference'); ?>"><span><i class="fa fa-cog" aria-hidden="true"></i></span> Zoom Setting</a></li>
                          <?php
                            }?>
                        </ul>

                      </div>
                    </div>
                        <div class="heading_h3">
                          <h3>Team live</h3>
                        <div class="main_inner">
                          <ul>
                             <?php if ($this->rbac->hasPrivilege('gmeet_live_classes', 'can_view')  && $this->auth->addonchk('ssglc',false)) { ?>  
                              <li><a href="<?php echo site_url('admin/gmeet/timetable'); ?>"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('live_class') ?></a>
                              </li>
                                <?php }
                                 if ($this->rbac->hasPrivilege('gmeet_live_classes_report', 'can_view') && $this->auth->addonchk('ssglc',false)) { ?>
                                    <li><a href="<?php echo site_url('admin/gmeet/class_report'); ?>"><span><i class="fa fa-angle-double-right"></i></span> <?php echo $this->lang->line('live_class') . " " . $this->lang->line('report'); ?></a>
                                    </li>
                                <?php }
                                if ($this->rbac->hasPrivilege('gmeet_live_meeting', 'can_view')  && $this->auth->addonchk('ssglc',false)) { ?>
                                  <li><a href="<?php echo site_url('admin/gmeet/meeting'); ?>"><span><i class="fa fa-angle-double-right"></i></span> Staff <?php echo $this->lang->line('live_meeting') ?></a>
                                  </li>
                                <?php } 
                                
                                if ($this->rbac->hasPrivilege('gmeet_live_meeting_report', 'can_view')  && $this->auth->addonchk('ssglc',false)) { ?>
                                    <li><a href="<?php echo site_url('admin/gmeet/meeting_report'); ?>"><span><i class="fa fa-angle-double-right"></i></span> Staff <?php echo $this->lang->line('live_meeting') . " " . $this->lang->line('report') ?></a>
                                    </li>
                                <?php } 
                                if ($this->rbac->hasPrivilege('gmeet_setting', 'can_view')) {?>
                                <li><a href="<?php echo base_url('admin/gmeet/index'); ?>"><span><i class="fa fa-angle-double-right"></i></span> Meet <?php echo $this->lang->line('setting') ?></a></li>   
                            <?php } ?>
                                              </ul>
                        </div>
                      </div>
                  </div>
                    </div>
                  </ul>
                </li>
                 <?php
                }

            }
            }
            ?>
           

             <?php
            if ($this->module_lib->hasActive('human_resource')) {
                if (($this->rbac->hasPrivilege('staff', 'can_view') ||
                        $this->rbac->hasPrivilege('approve_leave_request', 'can_view') ||
                        $this->rbac->hasPrivilege('apply_leave', 'can_view') ||
                        $this->rbac->hasPrivilege('leave_types', 'can_view') ||
                        $this->rbac->hasPrivilege('teachers_rating', 'can_view') ||
                        $this->rbac->hasPrivilege('department', 'can_view') ||
                        $this->rbac->hasPrivilege('designation', 'can_view') ||
                        $this->rbac->hasPrivilege('disable_staff', 'can_view'))) {
                    ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-users" aria-hidden="true"></i> <?php echo $this->lang->line('human_resource'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu salery_staff_menu">
                    <h2> <?php echo $this->lang->line('human_resource'); ?></h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                          <?php if ($this->rbac->hasPrivilege('staff', 'can_view')) { ?>
                           <li class=""><a href="<?php echo base_url(); ?>admin/staff"><span><i class="fa fa-sitemap" aria-hidden="true"></i></span> Add/View Staff</a></li>
                            <?php }
                            ?>
                             <?php if ($this->rbac->hasPrivilege('staff_report', 'can_view')) { ?>
                        <li><a href="<?php echo base_url(); ?>report/staff_report"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('staff') . " " . $this->lang->line('report'); ?></a></li>
                        <?php
                    } ?>
                            <?php
                                 if ($this->rbac->hasPrivilege('audit_trail_report', 'can_view')) {
                                ?>
                            <li class=""><a href="<?php echo base_url(); ?>admin/audit"><span><i class="fa fa-building" aria-hidden="true"></i></span> <?php echo $this->lang->line('staff_work_history'); ?></a></li>
                            <?php } ?>

                                <?php if ($this->rbac->hasPrivilege('department', 'can_view')) {
                                ?>
                            <li class=""><a href="<?php echo base_url(); ?>admin/department/department"><span><i class="fa fa-building" aria-hidden="true"></i></span> <?php echo $this->lang->line('department'); ?></a></li>

                                <?php
                            }
                            if ($this->rbac->hasPrivilege('designation', 'can_view')) {
                                ?>
                            <li class=""><a href="<?php echo base_url(); ?>admin/designation/designation"><span><i class="fa fa-plane" aria-hidden="true"></i></span> <?php echo $this->lang->line('designation'); ?></a></li>
                                <?php
                            } ?>
                           
                        </ul> 
                      </div>
                    </div>
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul> 
                          <?php
                            if ($this->rbac->hasPrivilege('staff_payroll', 'can_view')) {
                                ?>
                            <li class=""><a href="<?php echo base_url(); ?>admin/payroll"><span><i class="fa fa-money" aria-hidden="true"></i></span> <?php echo $this->lang->line('salary'); ?></a></li>
                             <?php
                            } ?>
                           <?php if ($this->rbac->hasPrivilege('payroll_report', 'can_view')) {
                        ?>
                        <li><a href="<?php echo base_url(); ?>report/payroll"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('salary') . " Payment " . $this->lang->line('report'); ?></a></li>
                    <?php
                    } ?>
                           <?php if (($this->rbac->hasPrivilege('payroll_report', 'can_view'))) {
                        ?>
                        <li>
                            <a href="<?php echo base_url(); ?>admin/payroll/payrollreport"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('payroll') . " " . $this->lang->line('report'); ?></a>
                        </li>
                    <?php } ?>
                            <?php if ($this->rbac->hasPrivilege('disable_staff', 'can_view')) {
                                ?>
                            <li class=""><a href="<?php echo base_url(); ?>admin/staff/disablestafflist"><span><i class="fa fa-ban" aria-hidden="true"></i></span> Blocked Staff</a></li>
                          <?php } ?>
                          
                           
                        </ul>
                      </div>
                    </div>
                       
                       </div>
                    </div>
                  </ul>
                </li>
            
            <?php } } ?>

            <?php
            
            if ($this->module_lib->hasActive('front_office')) {
                if (($this->rbac->hasPrivilege('admission_enquiry', 'can_view') ||
                        $this->rbac->hasPrivilege('visitor_book', 'can_view') ||
                        $this->rbac->hasPrivilege('phon_call_log', 'can_view') ||
                        $this->rbac->hasPrivilege('postal_dispatch', 'can_view') ||
                        $this->rbac->hasPrivilege('postal_receive', 'can_view') ||
                        $this->rbac->hasPrivilege('complaint', 'can_view') ||
                        $this->rbac->hasPrivilege('setup_font_office', 'can_view'))) {
                    ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-briefcase" aria-hidden="true"></i> <?php echo $this->lang->line('front_office'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu front_office_menu float_rightalin">
                    <h2> <?php echo $this->lang->line('front_office'); ?></h2>
                    <div class="ul_columns">
                       <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                           <?php if ($this->rbac->hasPrivilege('admission_enquiry', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/enquiry"><span><i class="bi bi-ticket"></i></span> <?php echo $this->lang->line('admission_enquiry'); ?>  </a></li>

                                <?php
                            }
                            if ($this->rbac->hasPrivilege('visitor_book', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/visitors"><span><i class="fa fa-book" aria-hidden="true"></i></span> <?php echo $this->lang->line('visitor_book'); ?></a></li>
                            <?php
                            }
                            if ($this->rbac->hasPrivilege('phone_call_log', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/generalcall"><span><i class="fa fa-phone" aria-hidden="true"></i></span><?php echo $this->lang->line('phone_call_log'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('postal_dispatch', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/dispatch"><span><i class="bi bi-mailbox"></i></span> <?php echo $this->lang->line('postal_dispatch'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('postal_receive', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/receive"><span><i class="fa fa-download" aria-hidden="true"></i></span> <?php echo $this->lang->line('postal_receive'); ?></a></li>

                        <?php } ?>
                          <?php
                            if ($this->rbac->hasPrivilege('complaint', 'can_view')) {
                                ?>

                          <li><a href="<?php echo base_url(); ?>admin/complaint"><span><i class="fa fa-building" aria-hidden="true"></i></span> <?php echo $this->lang->line('complain'); ?> </a></li>

                                <?php
                            }
                            if ($this->rbac->hasPrivilege('setup_font_office', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/visitorspurpose"><span><i class="fa fa-briefcase" aria-hidden="true"></i></span> <?php echo $this->lang->line('setup_front_office'); ?></a></li>

                        <?php } ?>
                        </ul>
                      </div>
                    </div>
                  </div>
                    </div>
                  </ul>
                </li>

            <?php } } ?> 

            <?php

            if ($this->module_lib->hasActive('expense')) {
                if (($this->rbac->hasPrivilege('expense', 'can_view') ||
                        $this->rbac->hasPrivilege('search_expense', 'can_view') ||
                        $this->rbac->hasPrivilege('expense_head', 'can_view'))) { ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-money" aria-hidden="true"></i> <?php echo $this->lang->line('expenses'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu float_rightalin">
                   <h2> <?php echo $this->lang->line('expenses'); ?></h2>
                    <div class="ul_columns">
                       <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                          <?php if ($this->rbac->hasPrivilege('expense', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/expense"><span><i class="fa fa-plus-square-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('add_expense'); ?></a></li>
                          <?php
                            }
                            if ($this->rbac->hasPrivilege('search_expense', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/expense/expensesearch"><span><i class="fa fa-search" aria-hidden="true"></i></span> <?php echo $this->lang->line('search_expense'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('expense_head', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/expensehead"><span><i class="fa fa-user" aria-hidden="true"></i></span><?php echo $this->lang->line('expense_head'); ?></a></li>
                                                      <?php }
                                if ($this->rbac->hasPrivilege('search_expense', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>report/expense"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span>       Expense Report</a></li>

                        <?php } ?>
                        <?php
                        if ($this->rbac->hasPrivilege('expense_group_report', 'can_view')) {
                            ?> 
                        <li><a href="<?php echo base_url(); ?>report/expensegroup"><span><i class="fa fa-users" aria-hidden="true"></i></span> <?php echo $this->lang->line('expense') . " " . $this->lang->line('group') . " " . $this->lang->line('report'); ?></a></li>

                        <?php } ?>
                        
                        </ul>
                      
                      </div>
                    </div>
                  </div>
                    </div>
                  </ul>
                </li>

            <?php } } ?>

            <?php
            
            if ($this->module_lib->hasActive('income')) {
                if (($this->rbac->hasPrivilege('income', 'can_view') ||
                        $this->rbac->hasPrivilege('search_income', 'can_view') ||
                        $this->rbac->hasPrivilege('income_head', 'can_view'))) {
                    ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-credit-card" aria-hidden="true"></i> <?php echo $this->lang->line('income'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu float_rightalin">
                    <h2> <?php echo $this->lang->line('income'); ?></h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                          <?php if ($this->rbac->hasPrivilege('income', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/income"><span><i class="fa fa-plus-square-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('add_income'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('search_income', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/income/incomesearch"><span><i class="fa fa-search" aria-hidden="true"></i></span> <?php echo $this->lang->line('search_income'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('income_head', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/incomehead"><span><i class="fa fa-user" aria-hidden="true"></i></span> <?php echo $this->lang->line('income_head'); ?></a></li>
                          <?php } 
                                if ($this->rbac->hasPrivilege('search_income', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>report/income"><span><i class="fa fa-bar-chart" aria-hidden="true"></i></span>      Income Reports</a></li>
                          <?php
                            }
                       ?>
                       <?php
                       if ($this->rbac->hasPrivilege('income_group_report', 'can_view')) {
                        ?>
                        <li><a href="<?php echo base_url(); ?>report/incomegroup"><span><i class="fa fa-users" aria-hidden="true"></i></span> <?php echo $this->lang->line('income') . " " . $this->lang->line('group') . " " . $this->lang->line('report'); ?></a></li>
                     <?php }  ?>
                        </ul>
                      </div>
                    </div>
                  </div>
                    </div>
                  </ul>
                </li>
            
            <?php } } ?>
            
            <?php
            
            if ($this->module_lib->hasActive('inventory')) {
                if (($this->rbac->hasPrivilege('issue_item', 'can_view') ||
                        $this->rbac->hasPrivilege('item_stock', 'can_view') ||
                        $this->rbac->hasPrivilege('item', 'can_view') ||
                        $this->rbac->hasPrivilege('item_category', 'can_view') ||
                        $this->rbac->hasPrivilege('item_category', 'can_view') ||
                        $this->rbac->hasPrivilege('store', 'can_view') ||
                        $this->rbac->hasPrivilege('supplier', 'can_view'))) {
                    ?>
                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-archive" aria-hidden="true"></i> Store <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu float_rightalin">
                    <h2> Store</h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                          <h3>Store Details</h3>
                        <div class="main_inner">
                        <ul>
                          <?php if ($this->rbac->hasPrivilege('issue_item', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/issueitem"><span><i class="bi bi-diagram-2"></i></span> <?php echo $this->lang->line('issue_item'); ?></a></li>
                          <?php
                            }
                            if ($this->rbac->hasPrivilege('item_stock', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/itemstock"><span><i class="fa fa-graduation-cap" aria-hidden="true"></i></span> <?php echo $this->lang->line('add_item_stock'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('item', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/item"><span><i class="fa fa-plus" aria-hidden="true"></i></span> <?php echo $this->lang->line('add_item'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('item_category', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/itemcategory"><span><i class="bi bi-bookmark"></i></span> <?php echo $this->lang->line('item_category'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('store', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/itemstore"><span><i class="fa fa-hdd-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('item_store'); ?></a></li>
                        <?php } ?>
                        </ul>
                      </div>
                    </div>
                    <div class="heading_h3">
                          <h3>Store Details</h3>
                        <div class="main_inner">
                        <ul>
                           <?php
                            if ($this->rbac->hasPrivilege('supplier', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/itemsupplier"><span><i class="fa fa-industry" aria-hidden="true"></i></span> <?php echo $this->lang->line('item_supplier'); ?></a></li>
                        <?php } ?>

                        <?php if ($this->rbac->hasPrivilege('stock_report', 'can_view')) { ?>
                        <li><a href="<?php echo base_url() ?>report/inventorystock"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('stock') . " " . $this->lang->line('report'); ?></a></li>
                    <?php
                    }
                    if ($this->rbac->hasPrivilege('add_item_report', 'can_view')) {
                        ?>
                        <li><a href="<?php echo base_url() ?>report/additem"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('add') . " " . $this->lang->line('item') . " " . $this->lang->line('report'); ?></a></li>
                    <?php
                    }
                    if ($this->rbac->hasPrivilege('issue_item_report', 'can_view')) {
                        ?>
                        <li><a href="<?php echo base_url() ?>report/issueinventory"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('issue') . " " . $this->lang->line('item') . " " . $this->lang->line('report'); ?></a></li>
                        <?php } ?>
                        </ul>
                      </div>
                    </div>
                    </div>
                  </div>
                  </ul>
                </li>
                    <?php
                        }
                    }

                    ?>

               <?php
            if ($this->module_lib->hasActive('library')) {
                if (($this->rbac->hasPrivilege('books', 'can_view') ||
                        $this->rbac->hasPrivilege('issue_return', 'can_view') ||
                        $this->rbac->hasPrivilege('add_staff_member', 'can_view') ||
                        $this->rbac->hasPrivilege('add_student', 'can_view')
                        )) {
                    ?>

                <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-book" aria-hidden="true"></i> <?php echo $this->lang->line('library'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu float_rightalin">
                    <h2> Library</h2>
                    <div class="ul_columns">
                       <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                          <h3>Store Details</h3>
                        <div class="main_inner">
                    <ul>
                      <?php if ($this->rbac->hasPrivilege('books', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/book/getall"><span><i class="fa fa-list" aria-hidden="true"></i></span> <?php echo $this->lang->line('book_list'); ?></a></li>
                          <?php }if ($this->rbac->hasPrivilege('issue_return', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/member"><span><i class="bi bi-diagram-2"></i></span> <?php echo $this->lang->line('issue_return'); ?></a></li>
                           <?php } ?>
                            <?php if ($this->rbac->hasPrivilege('add_student', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/member/student"><span><i class="fa fa-plus-square-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('add_student'); ?></a></li>
                          <?php } ?>
                    <?php if ($this->rbac->hasPrivilege('add_staff_member', 'can_view')) { ?>
                        <li><a href="<?php echo base_url(); ?>admin/member/teacher"><span><i class="fa fa-users" aria-hidden="true"></i></span> <?php echo $this->lang->line('add_staff_member'); ?></a></li>
                           <?php }  ?>

                        </ul>
                      </div>
                    </div>
                     <div class="heading_h3">
                      <h3>Store Report</h3>
                    <div class="main_inner">
                        <ul>
                           <?php if ($this->rbac->hasPrivilege('book_issue_report', 'can_view')) { ?>
                        <li><a href="<?php echo base_url() ?>report/studentbookissuereport"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('book') . " " . $this->lang->line('issue') . " " . $this->lang->line('report'); ?></a></li>
                    <?php } if ($this->rbac->hasPrivilege('book_due_report', 'can_view')) { ?>
                        <li><a href="<?php echo base_url() ?>report/bookduereport"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('book') . " " . $this->lang->line('due') . " " . $this->lang->line('report'); ?></a></li>
                    <?php } if ($this->rbac->hasPrivilege('book_inventory_report', 'can_view')) { ?>
                        <li><a href="<?php echo base_url() ?>report/bookinventory"><span><i class="fa fa-file-text-o"></i></span> <?php echo $this->lang->line('book') . " " . $this->lang->line('inventory') . " " . $this->lang->line('report'); ?></a></li>
                        <?php
                    }
                    if ($this->rbac->hasPrivilege('book_issue_return_report', 'can_view')) {
                        ?>
                        <li><a href="<?php echo base_url(); ?>admin/book/issue_returnreport"><span><i class="fa fa-file-text-o"></i></span>
                                <?php echo $this->lang->line('book') . " " . $this->lang->line('issue_return') . " " . $this->lang->line('report'); ?>

                            </a></li>
                        <?php
                    }
                    ?>
                        </ul>
                      </div>
                    </div>
                  </div>
                    </div>
                  </ul>
                </li>
                 <?php
                }
            }
            ?>

            <?php 
                if ($this->module_lib->hasActive('front_cms')) {
                    if (($this->rbac->hasPrivilege('event', 'can_view') ||
                            $this->rbac->hasPrivilege('gallery', 'can_view') ||
                            $this->rbac->hasPrivilege('notice', 'can_view') ||
                            $this->rbac->hasPrivilege('media_manager', 'can_view') ||
                            $this->rbac->hasPrivilege('pages', 'can_view') ||
                            $this->rbac->hasPrivilege('menus', 'can_view') ||
                            $this->rbac->hasPrivilege('front_cms_setting', 'can_edit') ||
                            $this->rbac->hasPrivilege('banner_images', 'can_view'))) {
                        ?>
                
                    <li class="dropdown">
                  <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa fa-cog" aria-hidden="true"></i> <?php echo $this->lang->line('front_cms'); ?> <i class="fa fa-long-arrow-right right_arrow_icon" aria-hidden="true"></i></a>
                  <ul class="dropdown-menu float_rightalin">
                    <h2> <?php echo $this->lang->line('front_cms'); ?></h2>
                    <div class="ul_columns">
                      <div class="ulbox_shadow_layout">
                        <div class="heading_h3">
                        <div class="main_inner">
                        <ul>
                          <?php
                             if ($this->module_lib->hasActive('front_cms')) {
                                if ($this->rbac->hasPrivilege('front_cms_setting', 'can_view')) {
                                    ?>
                          <li><a href="<?php echo base_url(); ?>admin/frontcms"><span><i class="fa fa-cog" aria-hidden="true"></i></span> <?php echo $this->lang->line('general_setting'); ?> </a></li>
                          <?php
                                }
                            }
                            ?>
                            <?php if ($this->rbac->hasPrivilege('event', 'can_view')) { ?>
                          <li><a href="<?php echo base_url(); ?>admin/front/events"><span><i class="fa fa-calendar-o" aria-hidden="true"></i></span>          <?php echo $this->lang->line('event'); ?></a></li>
                          <?php
                            }
                            if ($this->rbac->hasPrivilege('gallery', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/front/gallery"><span><i class="fa fa-file-image-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('gallery'); ?></a></li>
                           <?php
                            }
                            if ($this->rbac->hasPrivilege('notice', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/front/notice"><span><i class="fa fa-newspaper-o" aria-hidden="true"></i></span> <?php echo $this->lang->line('notice'); ?></a></li>
                          <?php
                            }
                            if ($this->rbac->hasPrivilege('media_manager', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/front/media"><span><i class="fa fa-upload" aria-hidden="true"></i></span> <?php echo $this->lang->line('media_manager'); ?></a></li>
                          <?php
                            }
                            ?>
                           <?php
                            if ($this->rbac->hasPrivilege('pages', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/front/page"><span><i class="fa fa-file-text" aria-hidden="true"></i></span> <?php echo $this->lang->line('page'); ?></a></li>
                          <?php
                            }
                            if ($this->rbac->hasPrivilege('menus', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/front/menus"><span><i class="fa fa-bars" aria-hidden="true"></i></span> <?php echo $this->lang->line('menus'); ?></a></li>
                          <?php
                            }
                            if ($this->rbac->hasPrivilege('banner_images', 'can_view')) {
                                ?>
                          <li><a href="<?php echo base_url(); ?>admin/front/banner"><span><i class="fa fa-picture-o" aria-hidden="true"></i></span>  <?php echo $this->lang->line('banner_images'); ?></a></li>
                          <?php } ?>
                        </ul>
                        </div>
                      </div>
                    </div>
                    </div>
                  </ul>
                </li>

                <?php } } ?>
              
              </ul>
             
            </div>
          </div>
        </nav>

    </section>
</div>
<div class="wrapper main_wrapper_pages">
            <header class="main-header" id="alert">
                <a href="<?php echo base_url(); ?>admin/admin/dashboard" class="logo">
                    <span class="logo-mini"><img src="<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo();?>" alt="<?php echo $this->customlib->getAppName() ?>" /></span>
                    <span class="logo-lg"><img src="<?php echo base_url(); ?>uploads/school_content/admin_logo/1.png" alt="<?php echo $this->customlib->getAppName() ?>" /></span>
                </a>
                <nav class="navbar navbar-static-top" role="navigation">
                   <a onclick="collapseSidebar()" class="sidebar-toggle" data-toggle="offcanvas" role="button"
   style="background-color: #523a8d; border-radius: 50%; margin: 4px; width: 40px; height: 40px; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 5px;">
    <span class="sr-only">Toggle navigation</span>
    <span class="icon-bar" style="background-color: white; height: 3px; width: 20px; margin: 2px 0;"></span>
    <span class="icon-bar" style="background-color: white; height: 3px; width: 20px; margin: 2px 0;"></span>
    <span class="icon-bar" style="background-color: white; height: 3px; width: 20px; margin: 2px 0;"></span>
</a>

                    <div class="col-lg-6 col-md-3 col-sm-2 col-xs-6">
                        <span href="#"  class="sidebar-session">
                            <?php   $setting_result        = $this->setting_model->get();
                        if($setting_result[0]['expiry']<strtotime('+10 days')){?>
                    <marquee> Your software is going to expire on <?php echo date('d-m-Y',$setting_result[0]['expiry'])?>. Kindly renew it before</marquee>
              <?php  } 
              else echo $this->setting_model->getCurrentSchoolName(); ?>
                        </span>
                        
                    </div>
                    
                    <div class="col-lg-6 col-md-9 col-sm-10 col-xs-6">
                      <div class="topmenu_iconcode"><?php $this->load->view('layout/top_sidemenu'); ?> </div>
                      
                        <div class="pull-right">
                         
                            <?php if ($this->rbac->hasPrivilege('student', 'can_view')) {?>
                              
                                <form class="navbar-form navbar-left search-form" role="search" action="<?php echo site_url('admin/admin/search'); ?>" method="POST">
    <?php echo $this->customlib->getCSRF(); ?>
    <div class="input-group">
        <input type="text" 
               value="<?php echo set_value('search_text1');?>" 
               name="search_text1" 
               class="form-control search-form search-form3" 
               style="height: 40px;" 
               placeholder="<?php echo $this->lang->line('search_by_student_name'); ?>">
        <span class="input-group-btn">
            <button type="submit" 
                    name="search" 
                    id="search-btn" 
                    class="btn btn-flat topsidesearchbtn" 
                    style="height: 40px; line-height: 1.5;">
                <i class="fa fa-search"></i>
            </button>
        </span>
    </div>
</form>

                            <?php }?>
                            <div class="navbar-custom-menu">
    <?php if ($this->rbac->hasPrivilege('language_switcher', 'can_view')) { ?>
    <div class="langdiv" style="background: white; border-radius: 50%; padding: 0px 0px;
    margin-right: 9px;">
        <select class="languageselectpicker" onchange="set_languages(this.value)" id="languageSwitcher">
            <?php $this->load->view('admin/language/languageSwitcher') ?>
        </select>
    </div>
<?php } ?>

<ul class="nav navbar-nav headertopmenu" style="background: white; border-radius: 50%; padding: 0px 0px;
    margin-right: 9px;">
    <?php
    if ($this->module_lib->hasActive('chat') && $this->rbac->hasPrivilege('chat', 'can_view')) {
    ?>
        <li class="cal15">
            <a data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('chat') ?>" href="<?php echo base_url() ?>admin/chat" class="todoicon">
                <i class="fa fa-whatsapp"></i>
            </a>
        </li>
    <?php } ?>
</ul>

<ul class="nav navbar-nav headertopmenu" style="background: white; border-radius: 50%; padding: 0px 0px;
    margin-right: 9px;">
    <!-- Help Menu -->
    <li class="dropdown user-menu">
        <a class="dropdown-toggle" style="padding: 15px 13px;" data-toggle="dropdown" href="#" aria-expanded="false">
            <i class="fa fa-question-circle" aria-hidden="true"></i>
        </a>

        <ul class="dropdown-menu dropdown-user menuboxshadow">
            <li>
                <div class="sstopuser">
                    <div class="ssuserleft">
                        <a href="#"><img src="<?php echo base_url(); ?>uploads/school_content/admin_logo/vilsa_help.png" alt="User Image"></a>
                    </div>
                    <div class="sstopuser-test">
                        <h4 class="text-capitalize">Call / WhatsApp</h4>
                        <br><h5>+91 9281119070</h5>
                    </div>
                    <div class="divider"></div>
                    <div class="sspass">
                        <p><i class="fa fa-envelope"></i> info@eduacademy.in </p>
                    </div>
                </div>
            </li>
        </ul>
    </li>
    <?php if(!empty($_SESSION['branch_databases'])){ ?>

<li class="dropdown user-menu">

    <a class="dropdown-toggle branch-switch-btn"
       data-toggle="dropdown"
       href="#"
       aria-expanded="false">

        <i class="fa fa-random"></i>

        <span>
            <?php echo $_SESSION['school_id']; ?>
        </span>

        <i class="fa fa-caret-down"></i>

    </a>

    <ul class="dropdown-menu dropdown-user menuboxshadow branch-dropdown">

        <li class="branch-dropdown-title">
            <i class="fa fa-exchange"></i>
            Switch Branch
        </li>

        <?php foreach($_SESSION['branch_databases'] as $branch_id => $branch){ ?>

            <?php if($branch_id != $_SESSION['school_id']){ ?>

                <li>

                    <a href="javascript:void(0)"
                       class="branch-item"
                       onclick="switchBranch('<?php echo $branch_id; ?>')">

                        <div class="branch-icon">
                            <i class="fa fa-building"></i>
                        </div>

                        <div class="branch-info">

                            <span class="branch-name">
                                Branch ID :
                                <?php echo $branch_id; ?>
                            </span>

                            <small>
                                Click to switch branch
                            </small>

                        </div>

                        <div class="branch-arrow">
                            <i class="fa fa-angle-right"></i>
                        </div>

                    </a>

                </li>

            <?php } ?>

        <?php } ?>

    </ul>

</li>

<?php } ?>
</ul>

    <ul class="nav navbar-nav headertopmenu">
       <?php
        $user = $this->customlib->getUserData();
        $image = $user["image"];
        $role = $user["user_type"];
        $id = $user["id"];

        if (!empty($image)) {
            $file = "uploads/staff_images/" . $image;
        } else {
            $file = $user['gender'] == 'Female' ? "uploads/staff_images/default_female.jpg" : "uploads/staff_images/default_male.jpg";
        }
        ?>

      
        <!-- User Menu -->
        <li class="dropdown user-menu">
            <a class="dropdown-toggle" style="padding: 11px 13px; display: flex; align-items: center; gap: 10px;" data-toggle="dropdown" href="#" aria-expanded="false">
                <img src="<?php echo base_url() . $file; ?>" class="topuser-image" alt="User Image" style="width: 30px; height: 30px; border-radius: 33%;">
                <h6 class="text-capitalize" style="margin: 0; color: #000;"><?php echo $this->customlib->getAdminSessionUserName(); ?></h6>
            </a>
            <ul class="dropdown-menu dropdown-user menuboxshadow">
                <li>
                    <div class="sstopuser">
                        <div class="ssuserleft">
                            <a href="<?php echo base_url() . "admin/staff/profile/" . $id ?>">
                                <img src="<?php echo base_url() . $file; ?>" alt="User Image">
                            </a>
                        </div>
                        <div class="sstopuser-test">
                            <h4 class="text-capitalize"><?php echo $this->customlib->getAdminSessionUserName(); ?></h4>
                            <h5><?php echo $role; ?></h5>
                        </div>
                        <div class="divider"></div>
                        <div class="sspass">
                            <a href="<?php echo base_url() . "admin/staff/profile/" . $id ?>" data-toggle="tooltip" title="<?php echo $this->lang->line('my_profile'); ?>">
                                <i class="fa fa-user"></i> <?php echo $this->lang->line('profile'); ?>
                            </a>
                            <a class="pl25" href="<?php echo base_url(); ?>admin/admin/changepass" data-toggle="tooltip" title="<?php echo $this->lang->line('change_password'); ?>">
                                <i class="fa fa-key"></i> <?php echo $this->lang->line('password'); ?>
                            </a>
                            <a class="pull-right" href="<?php echo base_url(); ?>site/logout">
                                <i class="fa fa-sign-out fa-fw"></i> <?php echo $this->lang->line('logout'); ?>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </li>
    </ul>
</div>

                        </div>
                    </div>
                </nav>
            </header>

            <?php $this->load->view('layout/sidebar');?>
            <script>
                function defoult(id){
      var defoult=  $('#languageSwitcher').val();
   

        $.ajax({
            type: "POST",
            url: base_url + "admin/language/default_language/"+id,
            data: {},
            success: function (data) {
                successMsg("Status Change Successfully");
              $('#languageSwitcher').html(data);

            }
        });

        window.location.reload('true');        
    }

    function set_languages(lang_id){       
        $.ajax({
            type: "POST",
            url: base_url + "admin/language/user_language/"+lang_id,
            data: {},
            success: function (data) { 
                successMsg("Status Change Successfully");
                 window.location.reload('true');

            }
        });

    }

</script>