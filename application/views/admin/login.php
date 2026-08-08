<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#424242" />
        <title>Login : <?php echo $name; ?></title>
        <!--favican-->
        <!-- <link href="<?php echo base_url(); ?>backend/images/s-favican.png" rel="shortcut icon" type="image/x-icon"> -->
        <link href="<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo(); ?>" rel="shortcut icon" type="image/x-icon">
        <!-- CSS -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,500">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/css/form-elements.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/css/style.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/css/jquery.mCustomScrollbar.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

        <style type="text/css">

            .input-with-icon {
    position: relative;
}
.input-with-icon i {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
}
.input-with-icon input {
    padding-left: 35px; /* space for icon */
}

.has-feedback {
    position: relative;
}
.has-feedback .form-control {
    padding-left: 40px; /* Space for the icon */
}
.has-feedback .form-control-feedback {
    position: absolute;
    top: 50%;
    left: 5px;
    transform: translateY(-50%);
    color: #999;
    pointer-events: none;
    font-size: 16px;
}

            /*.col-md-offset-3 { margin-left: 29%;}*/
            .bgoffsetbgno{background: transparent; border-right:0 !important; box-shadow: 0px 0px 12px rgba(0, 0, 0, 0.29); border-radius: 4px;}
            .loginradius{border-radius: 4px;} 
            /* @media (max-width: 767px){.col-md-offset-3 {margin-left: 0;}}*/
            .mCSB_scrollTools .mCSB_dragger .mCSB_dragger_bar {
                background: rgb(53, 170, 71);} 
@media (max-width: 767px) {
    .loginbg {
        padding: 20px;
        margin: 10px;
    }

    .form-top-center img {
        width: 100%;
        max-width: 200px;
    }

    .form-top-left img {
        display: none; /* Hide unnecessary graphics on mobile */
    }

    .loginright {
        display: none; /* Optional: Hide notice on mobile */
    }
}

/* CSS */
.login-bg {
    background-image: url('uploads/loginbg.png');
    background-size: cover;
    background-position: center;
}

/* Hide background image on screens less than 768px wide */
@media screen and (max-width: 768px) {
    .login-bg {
        background-image: none !important;
    }
}


        </style>

    </head>
    <body>
        <!-- Top content -->
        <div class="top-content login-bg">

            <div class="inner-bg">
                <div class="container">
                    <div class="row">
                        <?php
                        $empty_notice = 0;
                        $offset = "";
                        $bgoffsetbg = "bgoffsetbg";
                        $bgoffsetbgno = "";
                        
                        if (empty($notice)) {
                            
                            $empty_notice = 1;
                            $offset = "col-md-offset-4";
                            $bgoffsetbg = "";
                            $bgoffsetbgno = "bgoffsetbgno";
                        
                        } ?>  
                        
                        <div class="<?php echo $bgoffsetbg; ?>">   



                            <div class="col-lg-6 col-md-6 col-sm-12 nopadding <?php echo $bgoffsetbgno; ?> <?php echo $offset; ?>">
                                <div class="loginbg loginradius p-4 shadow">
  
                                    <!--<div class="form-top">-->
                                    <!--    <div class="form-top-center logowidth">-->
                                    <!--        <img src="<?php echo base_url(); ?>uploads/logoedu.png" />   -->
                                    <!--        <img src="<?php echo base_url(); ?>uploads/edu academy logo png1.png" />-->
                                    <!--    </div>-->
                                        <!-- <div class="form-top-right"><i class="fa fa-key"></i></div> -->
                                    <!--</div>-->
                                    <!--//ADDING DATA FOR LOGO UP COMMENTED CODE IS ORIGINAL CODE 07-10-->
                                    <div class="form-top">
    <div class="form-top-center logowidth" style="text-align:center;">
        
        <!-- Top logo -->
        <img src="<?php echo base_url(); ?>uploads/logoedu.png" 
             alt="Aces Logo" 
             style="display:block; margin:0 auto; width:160px; height:35px; object-fit:contain;">

        <!-- Bottom logo -->
        
        <img src="<?php echo base_url(); ?>uploads/edu academy logo png2.png" 
             alt="EduAcademy Logo" 
             style="display:block; margin:0 auto 1px auto; width:250px; height:120px; object-fit:contain;">
        
        
        <!-- Top logo -->
        <!--<img src="<?php echo base_url(); ?>uploads/edu academy logo png1.png" -->
        <!--     alt="EduAcademy Logo" -->
        <!--     style="display:block; margin:0 auto 1px auto; width:250px; height:100px; object-fit:contain;">-->

        <!-- Bottom logo -->
        <!--<img src="<?php echo base_url(); ?>uploads/logoedu.png" -->
        <!--     alt="Existing Logo" -->
        <!--     style="display:block; margin:0 auto; width:160px; height:35px; object-fit:contain;">-->
    </div>
</div>
<!--//END-->

                                    <div class="form-bottom">
                                        <h1 class="messages" style="font-weight: 600;">Login</h1>
                                        <h3 class="font-white bolds">How do I get started</h3>
                                        
                                        <?php
                                        
                                        if (isset($error_message)) {
                                            
                                            echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                                        }
                                        
                                        if ($this->session->flashdata('message')) {
                                            
                                            echo "<div class='alert alert-success'>" . $this->session->flashdata('message') . "</div>";
                                        };
                                       
                                        if ($this->session->flashdata('disable_message')) {
                                            
                                            echo "<div class='alert alert-danger'>" . $this->session->flashdata('disable_message') . "</div>";
                                        };
                                        
                                        ?>
                                        <form action="<?php echo site_url('vadmin') ?>" method="post" class="login-form">
                                            
                                            <?php echo $this->customlib->getCSRF(); ?>
                                            
                                            <?php 
                                            
                                            if(!isset($_SESSION['secure_true'])){ ?>

                                            <div class="form-group has-feedback input-with-icon">                                            
                                                <i class="fas fa-newspaper"></i>
    <input type="text" required name="logincode" placeholder="Enter ID" value="<?php echo set_value('username') ?>" class="form-username form-control">


                                                <span class="fa fa-setting form-control-feedback"></span>
                                                <span class="text-danger"><?php echo form_error('username'); ?></span>
                                            </div>
                                            
                                            <?php } else{ ?>

                                            <div class="form-group has-feedback">
                                                <input type="submit" name="btn_back" value="Go to Back" class="btn btn-primary">
                                            </div>
<div class="form-group has-feedback">
    <input type="text" name="username"
           placeholder="<?php echo $this->lang->line('username'); ?>"
           value="<?php echo set_value('username') ?>"
           class="form-username form-control"
           id="form-username">
    <span class="fa fa-envelope form-control-feedback"></span>
    <span class="text-danger"><?php echo form_error('username'); ?></span>
</div>

<div class="form-group has-feedback">
    <input type="password" name="password"
           placeholder="<?php echo $this->lang->line('password'); ?>"
           value="<?php echo set_value('password') ?>"
           class="form-password form-control"
           id="form-password">
    <span class="fa fa-lock form-control-feedback"></span>
    <span class="text-danger"><?php echo form_error('password'); ?></span>
</div>

                                            
                                            <?php } ?>
                                             
                                           
                                            <?php if($is_captcha){ ?>
                                            
                                            <div class="form-group has-feedback row"> 
                                                <div class='col-lg-7 col-md-12 col-sm-6'>
                                                    <span id="captcha_image"><?php echo $captcha_image; ?></span>
                                                    <span title='Refresh Catpcha' class="fa fa-refresh catpcha" onclick="refreshCaptcha()"></span>
                                                </div>
                                                <div class='col-lg-5 col-md-12 col-sm-6'>
                                                    <input type="text" name="captcha" placeholder="<?php echo $this->lang->line('captcha'); ?>" class=" form-control" autocomplete="off" id="captcha"> 
                                                    <span class="text-danger"><?php echo form_error('captcha'); ?></span>
                                                </div>
                                            </div>
                                            
                                            <?php } ?>
                                            
                                            <button type="submit" class="btn">
                                                NEXT <!--
                                                <?php echo $this->lang->line('sign_in'); ?> -->
                                            </button>
                                        
                                        </form>
                                        
                                        <a href="<?php echo site_url('site/forgotpassword') ?>" class="forgot"><i class="fa fa-key"></i> <?php echo $this->lang->line('forgot_password'); ?>?</a>
                                    
                                    </div>
                                </div>
                            </div>
                            <?php
                            if (!$empty_notice) {
                                ?>
                                <!-- <div class="col-lg-1 col-sm-1"><div class="separatline"></div></div>  -->
                                <div class="col-12 col-sm-10 col-md-8 col-lg-6 mx-auto">

                                    <h3 class="h3"></h3>
                                    <div class="loginright mCustomScrollbar">
                                        <div class="messages"> 


                                            <?php
                                            // foreach ($notice as $notice_key => $notice_value) {
                                                ?>
                                                <!--<h3 style="color: white; font-size: 35px; font-weight:600; text-align: center;">Very good works are waiting for  you <br>Login Now!!!-->
                                                <!--  </h3>-->
                                                
                                                <h3 style="color:#fff; font-size:29px; font-weight:600; text-align:center; line-height:1.4;">
    Seamless, Smart, and Efficient Solutions for Education Management
    <br>
    <span style="display:block; margin-top:12px; color:#fff; font-size:33px; font-weight:600;">
        Login Now!!!
    </span>
</h3>
                                                
                                                
                                                  <!-- //adding data for text change in erp login page -->
                                                  <!-- <h3 style="color:#007bff; font-size:32px; font-weight:600; text-align:center; line-height:1.5;">
    Cloud services are now made accessible <br>
    <span style="color:#28a745; font-size:28px; font-weight:500;">Login Now</span>
</h3> -->
<!-- //end -->
<!--  
                                                <?php
                                                $string = ($notice_value['description']);
                                                $string = strip_tags($string);
                                                if (strlen($string) > 100) {

                                                    // truncate string
                                                    $stringCut = substr($string, 0, 100);
                                                    $endPoint = strrpos($stringCut, ' ');

                                                    //if the string doesn't contain any space then it will cut without word basis.
                                                    $string = $endPoint ? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
                                                    $string .= '... <a class=more href="' . site_url('read/' . $notice_value['slug']) . '" target="_blank">' . $this->lang->line('read') . ' ' . $this->lang->line('more') . '  </a>';
                                                }
                                                echo '<p>' . $string . '</p>';
                                                ?>

                                                <div class="logdivider"></div>
                                                <?php
                                            // }
                                            ?> -->





                                        </div>  
                                    </div>
                                        
                                         <!-- <img src="<?php echo base_url(); ?>backend/usertemplate/assets/img/backgrounds/bg3.jpg" class="img-responsive" style="border-radius:4px;" /> -->
                                </div><!--./col-lg-6-->


                                <?php
                            }
                            ?>

                        </div>  
                            <div class="form-top-left">
                                           <img src="<?php echo base_url(); ?>uploads/loginnote.png" style="max-width: 25%;    max-width: 40%;
    padding-right: 74px;" />

                                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Javascript -->
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery-1.11.1.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery.backstretch.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery.mCustomScrollbar.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery.mousewheel.min.js"></script>
    </body>
</html>
<script type="text/javascript">
    $(document).ready(function () {
        $('.login-form input[type="text"], .login-form input[type="password"], .login-form textarea').on('focus', function () {
            $(this).removeClass('input-error');
        });
        $('.login-form').on('submit', function (e) {
            $(this).find('input[type="text"], input[type="password"], textarea').each(function () {
                if ($(this).val() == "") {
                    e.preventDefault();
                    $(this).addClass('input-error');
                } else {
                    $(this).removeClass('input-error');
                }
            });
        });
    });
</script>
<script type="text/javascript">
    function refreshCaptcha(){
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('site/refreshCaptcha'); ?>",
            data: {},
            success: function(captcha){
                $("#captcha_image").html(captcha);
            }
        });
    }    
</script>
<script type="text/javascript">
    $(document).ready(function () {
        // Add Enter key functionality
        $('.login-form input').on('keypress', function (e) {
            if (e.key === "Enter" || e.keyCode === 13) {
                e.preventDefault(); // Prevent default Enter key behavior
                $('.login-form').submit(); // Trigger form submission
            }
        });

        $('.login-form input[type="text"], .login-form input[type="password"], .login-form textarea').on('focus', function () {
            $(this).removeClass('input-error');
        });

        $('.login-form').on('submit', function (e) {
            $(this).find('input[type="text"], input[type="password"], textarea').each(function () {
                if ($(this).val() == "") {
                    e.preventDefault();
                    $(this).addClass('input-error');
                } else {
                    $(this).removeClass('input-error');
                }
            });
        });
    });
</script>
