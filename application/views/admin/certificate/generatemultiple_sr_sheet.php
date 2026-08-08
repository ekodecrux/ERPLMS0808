<style type="text/css">
@media print {
    .pagebreak {
        page-break-after: always;
    }

    /* page-break-after works, as well */
}

* {
    padding: 0;
    margin: 0;
}

.parentdiv {
    border: 1px solid black;
}

.firstchild {
    width: 100%;
    display: flex;
}

.img_div {
    width: 25%;
}

img {
    margin: 0 0 0 20px;
    height: 100px;
    width: 100px;
}

h2 {
    color: #800000;
    padding: 10px 0 0 0;
}

h4 {
    color: #800000;
    padding: 10px 0 0 40px
}

.par {
    text-align: center;
    padding: 15px 0 0 0;
}

.form_main_div {
    display: flex;
}

.formdiv {
    width: 20%;
    margin: 10px 0 0 8px;
}

.formdiv1 {
    width: 30%;
    margin: 10px 0 0 0px;
}

.formdiv2 {
    width: 20%;
    margin: 10px 0 0 0px;
}

.formdiv3 {
    width: 40%;
    margin: 10px 0 0 0px;
}

.image {
    float: right;
    margin: 0 30px 0 0;
    height: 150px;
}

.thirdchild {
    width: 100%;
}

.autodiv {
    width: 99%;
    margin: auto;
}

.subject {
    border: 1px solid black;
    padding: 0 0 0 5px;
    height: 25px;
}

.sub_input {
    border: 1px solid black;
    height: 30px;
}

.doct_atch {
    height: 20px;
    border: 1px solid black;
    padding: 0 0 0 5px;
}

.doct_atch1 {
    height: 45px;
    border: 1px solid black;
}

.fourthchild {
    display: flex;
    margin: 10px 0 0 5px;
}

.formdiv4 {
    width: 15%;
}

.email_main_div {
    display: flex;
}

.div1 {
    width: 15%;
    padding: 0 0 0 5px;
}

.div3 {
    width: 15%;
    padding: 0 0 0 30px;
}

.formno3 {
    margin: 0 600px 0 0;
    width: 450px;
}

.emaildiv {
    display: flex;
}

.formno4 {
    width: 450px;
}

.formno5 {
    float: right;
    margin: 0 0 0 50px;
}

.mob_no {
    padding: 0 0 0 80px;
}

.fifthchild {
    margin: 10px 0 50px 5px;
}

td {
    height: 15px;
}

.table_div {
    margin: auto;
    width: 99%;
}

.lastchild {
    padding: 60px 0 25px 0;
    display: flex;
}

.sign {
    width: 33%;
    text-align: center;
}

p {
    height: 12px;
}
</style>

<?php $count = 0;
    
    foreach ($students as $student) {
        
        $count++;
          
?>
<div class="parentdiv pagebreak">
    <div class="firstchild">
        <div class="img_div">
            <p><br></p>

            <img
                src="<?php echo base_url(); ?>uploads/school_content/logo/app_logo/<?php $this->setting_model->getapplogo(); ?>">
            <!-- <img src="<?php echo base_url(); ?>uploads/school_content/admin_small_logo/<?php $this->setting_model->getAdminsmalllogo(); ?>"> -->

        </div>
        <div style="text-align: center; padding: 10px 0px 0px 0px;">

            <h2 style="text-decoration: underline; color:black; text-align: center;">
                <?php echo $sch_setting[0]['name'] ?></h2>

            <!-- <h2 ><?php echo $sch_setting[0]['name'] ?></h2><hr> -->

            <br><span>Address : <?php echo $sch_setting[0]['address'] ?></span>
            <br>
            <h4 style="color:black; text-align: center; padding: 10px 0px 0px 0px; ">Contact :
                <?php echo $sch_setting[0]['phone']?> <br>
            </h4>
        </div>
    </div>
    <br>
    <hr style="height:2px;border-width:0;color:black;background-color:black">
    <div class="secondchild">
        <div class="row">
            <h2 style="text-align: center; color:black; text-decoration: underline;> class=" par">Admission Form</h2>
            <p style="text-align: left; padding: 10px; class=" par"><strong>Session
                    :</strong><?php echo $this->setting_model->getCurrentSessionName(); ?><br></p>
            <img src="<?php echo base_url(); ?>/<?php echo $student['image'] ?>" height="100px"
                style="position: absolute; right: 20px;top: 150px;">
        </div>
        <div class="form_main_div" style="margin-top:20px;">

            <div class="formdiv">
                <p>Admission No. </p><br>
                <p>D.O.A </p><br>
                <p>Class </p><br>
                <p>Section </p><br>
                <p>Student's Name </p><br>
                <p>Father's Name(Mr.)</p><br>
                <p>Mother'sName(Mrs.)</p><br>
                <p>Father's Occu.</p><br>
                <p>Date Of Birth </p><br>
                <p>Aadhar No.</p><br>
                <p>Aapaar Id </p><br>
                <p>Mother Tongue</p><br>
                    <p>Identity Marks - 1</p><br>
                     <p>Identity Marks -2 </p><br>
                    <p>First Language</p><br>
            </div>

            <div class="formdiv1">
                <!-- added on 13/10/25 -->
                <p>: <?php echo $student['admission_no']; ?></p><br>  
                <!-- end -->
                <!-- <p>:  -->
                    <?php 
                    // echo $class['admission_no']; 
                    ?>
                <!-- </p><br> -->
                <p>: <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['admission_date'])); ?>
                </p><br>
                <p>: <?php echo $class['class']; ?> </p><br>
                <p>: <?php echo $section['section']; ?></p><br>
                <p>: <?php echo $student['firstname']; ?></p><br>
                <p>: <?php echo $student['father_name']; ?></p><br>
                <p>: <?php echo $student['mother_name']; ?></p><br>
                <p>: <?php echo $student['father_occupation'];  ?></p><br>
                <p>: <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob'])); ?>
                </p><br>
                <p>: <?php echo $student['aadhaarno'];  ?></p><br>
                <p>: <?php echo $student['aapaarid'] ?></p><br>
                 <p>: <?php echo $student['mother_tongue']?></p><br>
                    <p>: <?php echo $student['identification_mark1'] ?></p><br>
                      <p>: <?php echo $student['identification_mark2'] ?></p><br>
                    <p>: <?php echo $student['first_language']?></p><br>
            </div>

            <div class="formdiv">

                <p>SR No.</p><br>
                <!--<p>Type of Admission </p><br>-->
                <p>House</p><br>
                <p>Mobile No. </p><br>
                <p>Parent Mob. No.</p><br>
                <p>Email </p><br>
                <p>Address </p><br>
                <p>Gender </p><br>
                 <p>Nationality</p><br>
                <p>Religion </p><br>
                <p>Pen No </p><br>

                <p>Category </p><br>
                <p>Caste</p><br>
                    <p>Sub Caste</p><br>
                    <p>Blood Group</p><br>
                    <p>Second Language</p><br>
            </div>

            <div class="formdiv3">

                <p>: <?php echo $count; ?> </p><br>
                <!--<p>: </p><br>-->
                <p>: <?php echo $student['house_name'] ?></p><br>
                <p>: <?php echo $student['mobileno'] ?></p><br>
                <p>: <?php echo $student['father_phone'] ?></p><br>
                <p>: <?php echo $student['email'] ?></p><br>
                <p>: <?php echo $student['current_address'] ?> </p><br>
                <p>: <?php echo $student['gender'] ?></p><br>
                  <p>: <?php echo $student['nationality'] ?></p><br>
                <!--<p style="text-transform: uppercase;">: <?php echo $student['religion'] ?></p><br>-->
                <p>: <?php echo $student['religion'] ?></p><br>
                <p>: <?php echo $student['penno'] ?></p><br>

                <p>: <?php if($student['category_id']==1){
                            echo "GENERAL";
                        }elseif ($student['category_id']==2) {
                            echo "OBC";
                        }elseif ($student['category_id']==3) { 
                            echo "ST";
                    
                        }elseif ($student['category_id']==4) {
                            echo "SC";
                    
                        }elseif ($student['category_id']==5) {
                        
                            echo "SBC";
                        }elseif ($student['category_id']==6) {
                            echo "MINORITY";
                        }elseif ($student['category_id']==7) {
                            echo "Other";
                        } ?>

                </p><br>
                     <p>: <?php echo $student['cast'] ?></p><br>
                    <p>: <?php echo $student['sub_caste'] ?></p><br>
                    <p>: <?php echo $student['blood_group']; ?></p><br>
                   <p>: <?php echo $student['second_language']?></p><br>

            </div>

        </div>
    </div>

    <div>
        <hr>
    </div>

    <!-- <div class="thirdchild">
            <div class="autodiv">
                <div>
                    <p class="subject">SUBJECT</p><br>
                    <p class="sub_input"></p>
                </div>
                
            </div>
        </div> -->
    <hr style="height:1px;border-width:0;color:black;background-color:black">


    <div class="form_main_div">

        <div class="formdiv">
            <p>Guardian Name</p><br>
            <p>Local Address</p><br>
            <!-- <p>Contact No.</p><br> -->
        </div>
        <div class="formdiv1">
            <p>: <?php echo $student['guardian_name'] ?></p><br>
            <p>: <?php echo $student['current_address'] ?> </p><br>
            <!--  <p>: <?php echo $student['guardian_phone'] ?> </p><br> -->
        </div>

        <div class="formdiv">
            <p>Email</p><br>
            <p>Mobile No.</p><br>
        </div>

        <div class="formdiv3">
            <p>: <?php echo $student['guardian_email'] ?> </p><br>
            <p>: <?php echo $student['guardian_phone'] ?> </p><br>
        </div>
    </div>
    <!-- Added on 13/10/25 -->
    <!--<div>-->
    <!--    <p>Identification Marks:</p>-->
    <!--</div>-->
    <br>
    <!-- end -->
    <div class="fifthchild">
        <b>Previous Educational Details :</b>
        <div class="table_div">
            <table border="1" cellspacing="0" width="100%">
                <tr>
                    <th>CLASS</th>
                    <th>SCHOOL/COLLEGE</th>
                    <th>FACULTY</th>
                    <th>MAX MARKS</th>
                    <th>M.OBT.</th>
                    <th>PERCENTAGE</th>
                <tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="thirdchild">
        <div class="autodiv">
            <div>
                <p class="doct_atch">DOCUMENT ATTACHED :</p>
                <p class="doct_atch1"></p>
            </div>

        </div>
    </div>
 <!-- //adding data to show text 01-06-2026 -->
<div style="margin-top:20px;margin-left:5px;">
    <p style="font-family: Arial, Helvetica, sans-serif; font-size:14px; line-height:1.6; color:#333;">
        I hereby declare that the information provided in this application form is true, complete, and correct to the best of my knowledge.
    </p>
</div>
<!-- //end -->
    <div class="lastchild">
        <div class="sign">Student</div>
        <div class="sign">Father / Guardian</div>
        <div class="sign">Principal</div>
    </div>
</div>

<?php } ?>