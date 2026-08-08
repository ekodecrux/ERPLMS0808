    <div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-line-chart"></i> <?php echo $this->lang->line('reports'); ?> <small> <?php echo $this->lang->line('filter_by_name1'); ?></small></h1>
    </section>
    <!-- Main content -->
    <section class="content" >
        <?php $this->load->view('reports/_studentinformation'); ?>
        <div class="row">
            <div class="col-md-12">

                <div class="box removeboxmius">
                    <div class="">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><i class="fa fa-users"></i> Category Wise Report<?php echo form_error('student'); ?> </h3>
                    </div>
                    <form role="form" action="<?php echo site_url('student/activestudentreport') ?>" method="post" class="">
                            <div class="row">

                                <?php echo $this->customlib->getCSRF(); ?>

                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?><small class="req" > *</small></label>
                                        <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?> ><?php echo $class['class'] ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div> 
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('section'); ?><small class="req" > *</small></label>
                                        <select autofocus="" id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>

                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div> 


                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                </div>
                            </div><!--./row-->     
                        </form>

                    <div class="box-body table-responsive">
					<div class="download_label"><?php echo $this->lang->line('student') . " " . $this->lang->line('report')."<br>";$this->customlib->get_postmessage();
                        ?></div>
                        <table class="table table-striped table-bordered table-hover example" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Sno.</th>
                                    <th>Class.</th>
                                    <th>Section.</th>
                                    <th>Total Students</th>
                                    <th>RTE</th>
                                    <th>Male</th>
                                    <th>Female</th>
                                    <th>General (Boys)</th>
                                    <th>General (Girls)</th>
                                    <th>General (Total)</th>
                                    <th>OBC (Boys)</th>
                                    <th>OBC (Girls)</th>
                                    <th>OBC (Total)</th>
                                    <th>SC (Boys)</th>
                                    <th>SC (Girls)</th>
                                    <th>SC (Total)</th>
                                    <th>ST (Boys)</th>
                                    <th>ST (Girls)</th>
                                    <th>ST (Total)</th>
                                    <th>Minority (Boys)</th>
                                    <th>Minority (Girls)</th>
                                    <th>Minority (Total)</th>
                                    <th>SBC (Boys)</th>
                                    <th>SBC (Girls)</th>
                                    <th>SBC (Total)</th>
                                    <th>Unknown (Boys)</th>
                                      <th>Unknown (Girls)</th>
                                    <th>Unknown (Total)</th>
                                  
                                </tr>
                            </thead>
                            <tbody>
                                
                                <?php if (empty($classBySectionGroup)) { ?>
                                
                                <?php } else { $count = 1;

                                    foreach ($classBySectionGroup as $student) {

                                        for ($i=0; $i < count($student); $i++) { 
                                            
                                            //echo '<pre>';print_r($student[$i]);exit();

                                            $class_name = $student[$i]['class'];
                                            $section_id = $student[$i]['section_id'];
                                        
                                            $class = $this->student_model->activestudentsbyClass($class_name,$section_id);
                                            
                                            
                                            //$obc_boy= $this->student_model->activestudentsbyClass_gender($student['class'],$student['category_id']);
                                            $rte = $this->student_model->activestudents_rte($class_name,$section_id);
                                            $male = $this->student_model->activestudents_male($class_name,$section_id);
                                            $female=$this->student_model->activestudents_female($class_name,$section_id);
                                            $stud = $this->student_model->allactivestudents($class_name,$section_id);
                                               
                                            $student_cat = array();
                                        
                                            foreach($class as $clas){
                                                
                                                if($clas['category_id']==''){
                                                    $cat = 0;
                                                }else{
                                                    $cat = $clas['category_id'];
                                                }
                                                
                                                $student_cat[$cat][$clas['gender']] = $clas;
                                            }
                                    
                                    ?>
                                
                                <tr>
                                    <td><?php echo $count; ?></td>
                                    <td><?php echo $student[$i]['class']; ?></td>
                                    <td><?php echo $student[$i]['section'];  ?></td>

                                    <td><?php echo $stud[0]['total']; $total_1=$total_1+$stud[0]['total']; ?></td>
                                    <td><?php echo $rte[0]['rte']; $total_2=$total_2+$rte[0]['rte']; ?></td>
                                    <td><?php echo $male[0]['gender']; $total_3 = $total_2 + $male[0]['gender']; ?></td>
                                    <td><?php echo $female[0]['gender']; $total_4 = $total_4 + $female[0]['gender']; ?></td>
                                    <td><?php  if($student_cat[2]['Male']['students_cat'] == "") echo "0"; else echo $student_cat[2]['Male']['students_cat']; $total_5+=$student_cat[2]['Male']['students_cat'];  ?></td>

                                    <td><?php if( $student_cat[2]['Female']['students_cat'] == "") echo "0"; else echo  $student_cat[2]['Female']['students_cat']; $total_6+=$student_cat[2]['Female']['students_cat']; ?></td>


                                    <td>
                                        <?php $tt =  $student_cat[2]['Male']['students_cat']+$student_cat[2]['Female']['students_cat'];
                                        
                                        $total_7 += $tt;
                                        
                                        if($tt == ""){
                                            echo "0";
                                        }else{
                                            echo $tt;
                                        } ?>
                                        
                                    </td>
                                    <td>
                                        <?php if ($student_cat[1]['Male']['students_cat'] == "") {
                                       
                                            echo "0";
                                        
                                        } else { echo $student_cat[1]['Male']['students_cat'];   }
                                            
                                            $total_8 += $student_cat[1]['Male']['students_cat'];
                                        ?>
                                        
                                    </td>


                                    <td><?php if($student_cat[1]['Female']['students_cat'] == ""){echo "0";}else { echo $student_cat[1]['Female']['students_cat']; }
                                    $total_9 +=$student_cat[1]['Female']['students_cat'];
                                         ?></td>

                                    <td><?php $tt1 =  $student_cat[1]['Male']['students_cat']+$student_cat[1]['Female']['students_cat'];

                                    if($tt1 == "") echo "0"; else echo $tt1;
                                    
                                    $total_10+=$tt1;
                                    
                                    ?>
                                        
                                    </td>

                                    <td><?php if($student_cat[3]['Male']['students_cat'] == "") echo "0"; else echo $student_cat[3]['Male']['students_cat'];
                                    $total_11+=$student_cat[3]['Male']['students_cat'];
                                     ?></td>

                                    <td><?php 
                                    if($student_cat[3]['Female']['students_cat'] == "") echo "0";
                                    else echo $student_cat[3]['Female']['students_cat'];

                                    $total_12+=$student_cat[3]['Female']['students_cat'];

                                        ?></td>

                                    <td><?php $tt2 =  $student_cat[3]['Male']['students_cat']+$student_cat[3]['Female']['students_cat'];
                                        if($tt2 == ""){
                                            echo "0";
                                        }
                                        else{
                                            echo $tt2;
                                        }
                                        $total_13+= $student_cat[3]['Male']['students_cat'];
                                    ?></td>
                                    <td><?php  if($student_cat[4]['Male']['students_cat'] == "") echo "0";
                                    else echo $student_cat[4]['Male']['students_cat']; 
                                    $total_14 += $student_cat[4]['Male']['students_cat'];
                                     ?></td>

                                    <td><?php  if($student_cat[4]['Female']['students_cat'] == "") echo "0"; else echo $student_cat[4]['Female']['students_cat']; 
                                    $total_15 += $student_cat[4]['Female']['students_cat'];
                                    ?></td>


                                    <td><?php $kt =  $student_cat[4]['Male']['students_cat']+$student_cat[4]['Female']['students_cat'];
                                    if($kt == "") echo "0";else echo $kt;
                                    $total_16 += $student_cat[4]['Male']['students_cat'];
                                    ?></td>
                                    <td><?php  if($student_cat[5]['Male']['students_cat'] == "") echo "0"; else echo $student_cat[5]['Male']['students_cat'];
                                    $total_17 += $student_cat[5]['Male']['students_cat'];
                                     ?></td>


                                    <td><?php if( $student_cat[5]['Female']['students_cat'] == "" ) echo "0"; else echo $student_cat[5]['Female']['students_cat']; 
                                    $total_18 += $student_cat[5]['Female']['students_cat'];
                                    ?></td>

                                    <td><?php $ll =  $student_cat[5]['Male']['students_cat']+$student_cat[5]['Female']['students_cat'];
                                        if($ll == "") echo "0"; else echo $ll;
                                        $total_19+= $ll;
                                    ?></td>
                                    <td><?php  if($student_cat[6]['Male']['students_cat'] == "") echo "0"; else echo $student_cat[6]['Male']['students_cat']; 
                                    $total_20+= $student_cat[6]['Male']['students_cat'];
                                    ?></td>


                                    <td><?php if($student_cat[6]['Female']['students_cat'] == "" ) echo "0"; else echo  $student_cat[6]['Female']['students_cat']; 
                                    $total_21+=$student_cat[6]['Female']['students_cat'];
                                     ?></td>
                                    <td><?php $op =  $student_cat[6]['Male']['students_cat']+$student_cat[6]['Female']['students_cat'];
                                        if($op == "") echo "0"; else echo $op;
                                        $total_22+=$op;
                                    ?></td>
                                    <td><?php  if($student_cat[0]['Male']['students_cat'] == "") echo "0"; else echo $student_cat[0]['Male']['students_cat'];
                                    $total_23+=$student_cat[0]['Male']['students_cat'];
                                     ?></td>
                                    <td><?php 
                                         if($student_cat[0]['Female']['students_cat'] == "" || $student_cat[0]['Female']['students_cat'] == NULL ){
                                            echo "0";
                                         }
                                         else{
                                            echo $student_cat[0]['Female']['students_cat'];
                                         }  
                                         $total_24+=$student_cat[0]['Female']['students_cat'];
                                     ?></td>


                                    <td><?php $km =  $student_cat[0]['Male']['students_cat'] + $student_cat[0]['Female']['students_cat'];
                                    if($km == "") echo "0"; else echo  $km;
                                    $total_25+= $km;
                                    ?></td>
                                   
								    
                                </tr>
                                
                                <?php $count++;
                                    
                                    }
                                
                                    }

                                    }

                                ?>
                                
                                <tr  style="font-weight: bold;font-size:18px;">
                                    <td >Total </td>
                                    <td> # </td>
                                    <td> # </td>
                                    <td> <?php echo $total_1 ?></td>
                                    <td> <?php echo $total_2 ?></td>
                                    <td> <?php echo $total_3 ?></td>
                                    <td> <?php echo $total_4 ?></td>
                                    <td> <?php echo $total_5 ?></td>
                                    <td> <?php echo $total_6 ?></td>
                                    <td> <?php echo $total_7 ?></td>
                                    <td> <?php echo $total_8 ?></td>
                                    <td> <?php echo $total_9 ?></td>
                                    <td> <?php echo $total_10 ?></td>
                                    <td> <?php echo $total_11 ?></td>
                                    <td> <?php echo $total_12 ?></td>
                                    <td> <?php echo $total_13 ?></td>
                                    <td> <?php echo $total_14 ?></td>
                                    <td> <?php echo $total_15 ?></td>
                                    <td> <?php echo $total_16 ?></td>
                                    <td> <?php echo $total_17 ?></td>
                                    <td> <?php echo $total_18 ?></td>
                                    <td> <?php echo $total_19 ?></td>
                                    <td> <?php echo $total_20 ?></td>
                                    <td> <?php echo $total_21 ?></td>
                                    <td> <?php echo $total_22 ?></td>
                                    <td> <?php echo $total_23 ?></td>
                                    <td> <?php echo $total_24 ?></td>
                                    <td> <?php echo $total_25 ?></td>
                                   
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
               </div>
                    
                
               
             
           
           </div><!-- ./col-md-12 -->  
        </div>       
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
                    $.each(data, function (i, obj)
                    {
                        div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                }
            });
        });
    });
</script>