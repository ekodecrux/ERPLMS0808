<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<style type="text/css">
   /*REQUIRED*/
   .carousel-row {margin-bottom: 10px; } .slide-row {padding: 0; background-color: #ffffff; min-height: 150px; border: 1px solid #e7e7e7; overflow: hidden; height: auto; position: relative; } .slide-carousel {width: 20%; float: left; display: inline-block; } .slide-carousel .carousel-indicators {margin-bottom: 0; bottom: 0; background: rgba(0, 0, 0, .5); } .slide-carousel .carousel-indicators li {border-radius: 0; width: 20px; height: 6px; } .slide-carousel .carousel-indicators .active {margin: 1px; } .slide-content {position: absolute; top: 0; left: 20%; display: block; float: left; width: 80%; max-height: 76%; padding: 1.5% 2% 2% 2%; overflow-y: auto; } .slide-content h4 {margin-bottom: 3px; margin-top: 0; } .slide-footer {position: absolute; bottom: 0; left: 20%; width: 78%; height: 20%; margin: 1%; } /* Scrollbars */ .slide-content::-webkit-scrollbar {width: 5px; } .slide-content::-webkit-scrollbar-thumb:vertical {margin: 5px; background-color: #999; -webkit-border-radius: 5px; } .slide-content::-webkit-scrollbar-button:start:decrement, .slide-content::-webkit-scrollbar-button:end:increment {height: 5px; display: block; } 
</style>

<div class="content-wrapper" style="min-height: 946px;">
   
   <section class="content-header">
      <h1><i class="fa fa-bus"></i> <?php echo $this->lang->line('transport'); ?></h1>
   </section>
   
   <section class="content">
      <div class="row">
         <div class="col-md-12">
            <div class="box box-primary">
               <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-search"></i> Route & Bus Wise List</h3>
               </div>
               <form role="form" id="studentTransportDetails" method="post" class="">
                  <div class="box-body row">
                     <?php echo $this->customlib->getCSRF(); ?>
                     <div class="col-sm-3 col-md-3">
                        <div class="form-group">
                           <label><?php echo $this->lang->line('class'); ?><small class="req"> *</small></label>
                           <select autofocus="" id="class_id" name="class_id" class="form-control" >
                              <option value=""><?php echo $this->lang->line('select'); ?></option>
                              <?php
                                 foreach ($classlist as $class) {
                                     ?>
                              <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                              <?php
                                 $count++;
                                 }
                              ?>
                           </select>
                           <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                        </div>
                     </div>
                     <div class="col-sm-3 col-md-3">
                        <div class="form-group">
                           <label><?php echo $this->lang->line('section'); ?><small class="req"> *</small></label>
                           <select  id="section_id" name="section_id" class="form-control" >
                              <option value=""><?php echo $this->lang->line('select'); ?></option>
                           </select>
                           <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                        </div>
                     </div>
                     <div class="col-sm-3 col-md-3">
                        <div class="form-group">
                           <label><?php echo $this->lang->line('route_title'); ?></label>
                           <select id="route_title" name="route_title" class="form-control">
                              <option value=""><?php echo $this->lang->line('select') ?></option>
                              <?php foreach ($listroute as $rkey => $rvalue) { ?>
                              <option value="<?php echo $rvalue["route_title"] ?>">
                                 <?php echo $rvalue["route_title"] ?>
                              </option>
                              <?php } ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-sm-3 col-md-3">
                        <div class="form-group">
                           <label><?php echo $this->lang->line('vehicle_no'); ?></label>
                           <select id="vehicle_no" name="vehicle_no" class="form-control">
                              <option value=""><?php echo $this->lang->line('select') ?></option>
                              <?php foreach ($listvehicle as $vehkey => $vehvalue) { ?>
                              <option value="<?php echo $vehvalue["vehicle_no"] ?>">
                                 <?php echo $vehvalue["vehicle_no"] ?>
                              </option>
                              <?php } ?>       
                           </select>
                        </div>
                     </div>
                     <div class="form-group">
                        <div class="col-sm-12">
                           <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                        </div>
                     </div>
                  </div>
               </form>
               <div class="">
                  <div class="box-header ptbnull"></div>
                  <div class="box-header ptbnull">
                     <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo form_error('student'); ?> <?php echo $this->lang->line('student_transport_report'); ?></h3>
                  </div>
                  <div class="box-body table-responsive">
                     <div class="download_label">
                        <?php echo $this->lang->line('student_transport_report') . "<br>";
                        $this->customlib->get_postmessage();
                        ?>
                     </div>
                     <div id="data-replace">
                     <table class="table table-striped table-bordered table-hover example">
                        <thead>
                           <tr>
                              <th><?php echo $this->lang->line('class') . " - " . $this->lang->line('section'); ?></th>
                              <th><?php echo $this->lang->line('admission_no'); ?></th>
                              <th><?php echo $this->lang->line('student_name'); ?></th>
                              <th><?php echo $this->lang->line('mobile_no'); ?></th>
                              <th><?php echo $this->lang->line('father_name'); ?></th>
                              <th><?php echo $this->lang->line('father_phone'); ?></th>
                              <th><?php echo $this->lang->line('mother_name'); ?></th>
                              <th><?php echo $this->lang->line('mother_phone'); ?></th>
                              <th><?php echo $this->lang->line('route_title'); ?></th>
                              <th><?php echo $this->lang->line('vehicle_no'); ?></th>
                              <th><?php echo $this->lang->line('driver_name'); ?></th>
                              <th><?php echo $this->lang->line('driver_contact'); ?></th>
                              <th class="text-right">
                                 <?php echo $this->lang->line('fare') . " (" . $currency_symbol . ")"; ?>
                              </th>
                           </tr>
                        </thead>
                        <tbody>
                           
                           <?php
                              $q = "SELECT fee_groups.* FROM `fee_groups` join fee_session_groups on fee_session_groups.fee_groups_id = fee_groups.id  WHERE fee_groups.is_tuitionfee = 0 and fee_groups.session_id = ".$this->setting_model->getCurrentSession();
                              
                              $det = $this->db->query($q);
                              
                              $r = $det->result_array();
                               
                              if (empty($r)) {
                              
                              } else {
                                 
                                 $count = 1;
                                 
                                 foreach ($r as $v) {
                                    
                                    $delimiter = ' ';
                                    $words = explode($delimiter, $v['name']);
                                 
                                    $route_title = '';
                                    $m = count($words);
                                    $m1 = 0;
                                    
                                    foreach($words as $w){
                                    
                                       $m1++;
                                    
                                       if($m1 > 1 ){
                                          
                                          if($m != $m1){
                                             $w.=' ';
                                          }
                                       
                                          $route_title.=$w;
                                       
                                       }
                                    
                                    }
                                    
                                    $k = "select * from transport_route where route_title like '$route_title' and session_id = ".$this->setting_model->getCurrentSession();
                              
                                    $k1 = $this->db->query($k);
                              
                                    $transport_data = $k1->row_array();
                              
                              
                              if(isset($transport_data['id'])){
                              
                                $k2 = "select *,students.id as stud_id from students join student_session on students.id = student_session.student_id join classes on student_session.class_id = classes.id join sections on student_session.section_id = sections.id where students.id = '".$words[0]."'and students.is_active = 'yes'  and student_session.session_id = ".$this->setting_model->getCurrentSession();
                              
                                $k12 = $this->db->query($k2);
                              
                                $student_data = $k12->row_array();
                              
                                if(isset($student_data['id'])){
                              
                                     $k_t = "select * from vehicle_routes where route_id = '".$transport_data['id']."' ";
                              
                                      $k1_t = $this->db->query($k_t);
                              
                                      $vehical_route = $k1_t->row_array();
                              
                                if(isset($vehical_route['vehicle_id'])){
                              
                                    $vehical_query = "select * from vehicles where id = ".$vehical_route['vehicle_id'];
                              
                                    $v_d = $this->db->query($vehical_query);
                              
                                    $v_data = $v_d->row_array();
                                      
                              ?>
                           <tr>
                              <td><?php echo $student_data['class'] . " - " . $student_data["section"]; ?></td>
                              <td><?php echo $student_data['admission_no']; ?></td>
                              <td>
                                 <a href="<?php echo base_url(); ?>student/view/<?php echo $student_data['stud_id']; ?>">
                                 <?php echo $this->customlib->getFullName($student_data['firstname'],$student_data['middlename'],$student_data['lastname'],$sch_setting->middlename,$sch_setting->lastname);  ?>
                                 </a>
                              </td>
                              <td><?php echo $student_data['mobileno']; ?></td>
                              <td><?php echo $student_data['father_name']; ?></td>
                              <td><?php echo $student_data['father_phone']; ?></td>
                              <td><?php echo $student_data['mother_name']; ?></td>
                              <td><?php echo $student_data['mother_phone']; ?></td>
                              <td><?php echo $transport_data['route_title']; ?></td>
                              <td><?php echo $v_data['vehicle_no']; ?></td>
                              <td><?php echo $v_data['driver_name']; ?></td>
                              <td><?php echo $v_data['driver_contact']; ?></td>
                              <td class="text-right"><?php echo $transport_data['fare']; ?></td>
                           </tr>
                           <?php 
                              $count++;
                                
                              } } } } }
                              
                              ?>
                        
                        </tbody>
                     </table>
                     </div>
                     
                  </div>
               </div>
            </div>
            <!--./box box-primary-->
         </div>
         <!--./col-md-12--> 
      </div>
   </section>

</div>

<script type="text/javascript">
   
   function getSectionByClass(class_id, section_id) {
       if (class_id != "" && section_id != "") {
           $('#section_id').html("");
           var base_url = '<?php echo base_url() ?>';
           var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
           $.ajax({
               type: "GET",
               url: base_url + "sections/getByClass",
               data: {'class_id': class_id},
               dataType: "json",
               success: function (data) {
                   $.each(data, function (i, obj)
                   {
                       var sel = "";
                       if (section_id == obj.section_id) {
                           sel = "selected";
                       }
                       div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                   });

                   $('#section_id').append(div_data);
               }
           });
       }
   }
   
   $(document).ready(function () {
       
       var class_id = $('#class_id').val();
       var section_id = '<?php echo set_value('section_id') ?>';
       getSectionByClass(class_id, section_id);
       
       $(document).on('change', '#class_id', function (e) {
           
           $('#section_id').html("");
           var class_id = $(this).val();
           var base_url = '<?php echo base_url() ?>';
           var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
           
           $.ajax({
               type: "GET",
               url: base_url + "sections/getByClass",
               data: {'class_id': class_id},
               dataType: "json",
               success: function (data) {
                  //console.log(data);
                  $.each(data, function (i, obj)
                  {
                       div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                  });
                  
                  $('#section_id').append(div_data);
               }
           });
   
       });
   });

   "use strict";

   $(document).ready(function() {
        
      // Intercept the form submission
      $('#studentTransportDetails').submit(function(event) {
            
            event.preventDefault(); // Prevent default form submission

            // Serialize form data into a query string
            var formData = $(this).serialize();

            // Send an AJAX request to the CodeIgniter backend
            $.ajax({
                     url: '<?php echo site_url('admin/route/search_student_transport_details') ?>',
                     type: 'POST',
                     data: formData,
                     success: function(response) {

                        // Assuming response is an array of row data
                        var newRowData = response; // Change this to match your response structure

                        // Get a reference to your DataTable
                        //var dataTable = $(".example").DataTable();

                        // Clear all existing rows from the DataTable
                        //dataTable.clear().draw();

                        //$('#data-replace').html('').html(newRowData);
                        //dataTable.rows.add(newRowData).draw();

                        $('#data-replace').html('').html(newRowData);

                        // Add new rows from the AJAX response
                        /*if (newRowData.length > 0) {

                           dataTable.rows.add(newRowData).draw();
                        }*/
                    
                        /*

                        var dataTable = $('.example').DataTable();
                        dataTable.clear().draw();
                        var results = '';

                        $.each(newRowData, function(data) {

                           console.log(data);

                           var fullname = '<a href="<?php //echo base_url('student/view/'); ?>' + data.id + '">' + data.firstname + ' ' + data.lastname + '</a>';
                           
                           var classSection = data.class + '-' + data.section;

                           dataTable.row.add([
                              classSection,
                              data.admission_no,
                              fullname,
                              data.mobileno,
                              data.father_name,
                              data.father_phone,
                              data.mother_name,
                              data.mother_phone,
                              data.route_title,
                              data.vehicle_no,
                              data.driver_name,
                              data.driver_contact,
                              data.fare,
                           ]).draw();
                        
                        });

                        */

                        
                     }
            });
         
      });
   
   });


</script>