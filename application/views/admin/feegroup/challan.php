
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-map-o"></i> <?php echo $this->lang->line('Fees Master'); ?> <small> </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> Print Fee Challan</h3>
                    </div>
                    <div class="box-body">

                        <form role="form" action="<?php echo site_url('admin/feegroup/challan') ?>" method="post" class="row">


                            <?php echo $this->customlib->getCSRF(); ?>
                            <input type="hidden" name="fee_session_group_id" id="fee_session_group_id" value="<?php if(isset($f_id)) echo $f_id ?>">
                            <input type="hidden" name="types" id="types" value="<?php if(isset($types)) echo $types ?>">
                             <div class="col-sm-6 col-lg-4 col-md-4">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('Fee') . " " . $this->lang->line('group'); ?></label><small class="req"> *</small>
                                 
                                    <select autofocus="" id="fee_groups_id" name="fee_groups_id" class="form-control select2" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($feegroupList as $feegroup) {
                                                    ?>
                                                    <option value="<?php echo $feegroup['id'] ?>"<?php
                                                    if (set_value('fee_groups_id') == $feegroup['id']) {
                                                        echo "selected =selected";
                                                    }
                                                    ?>><?php echo $feegroup['name'] ?></option>

                                                    <?php
                                                    $count++;
                                                }
                                                ?>
                                            </select>
                                    <span class="text-danger"><?php echo form_error('fee_groups_id'); ?></span>
                                </div>  
                            </div><!--./col-md-3-->

                            <div class="col-sm-6 col-lg-4 col-md-4">

                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo "Fee Group Type"; ?></label><small class="req"> *</small>
                                    <select  id="fee_type_id" name="fee_type_id[]" class="form-control select2" multiple="" >
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                       
                                    </select>
                                    <span class="text-danger"><?php echo form_error('fee_type_id'); ?></span>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                        </form>

                    </div>

                    <?php
                    if (isset($studentList)) {
                        ?>
                        <form method="post" action="<?php echo base_url('admin/feegroup/print_challan') ?>" id="printMarksheet">
                             <input type="hidden" name="fee_session_group_id" id="fee_session_group_id" value="<?php if(isset($f_id)) echo $f_id ?>">
                            <input type="hidden" name="types" id="types" value="<?php if(isset($types)) echo $types ?>">
                            <input type="hidden" name="fee_type_id"  value="<?php if(isset($fee_type_id)) echo $fee_type_id ?>">

                            <div class="box-header ptbnull"></div>  
                            <div class="box-header ptbnull">
                                <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('list'); ?></h3>
                                <button  class="btn btn-info btn-sm printSelected pull-right" type="submit" name="generate" title="generate multiple certificate"><?php echo $this->lang->line('generate'); ?></button>
                            </div>
                            <div class="box-body">
                          
                                <input type="hidden" name="session_id"  value="<?php echo $session_id; ?>">
                                <div class="tab-pane active table-responsive no-padding" id="tab_1">
                                    <table class="table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" id="select_all" /></th>
                                                <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                <th><?php echo $this->lang->line('student_name'); ?></th>
                                                <th><?php echo $this->lang->line('father_name'); ?></th>
                                                <th><?php echo $this->lang->line('date_of_birth'); ?></th>
                                                <th><?php echo $this->lang->line('gender'); ?></th>
                                                <th><?php echo $this->lang->line('category'); ?></th>
                                                <th class=""><?php echo $this->lang->line('mobile_no'); ?></th>
                                                 <th class="">Paid On</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (empty($studentList)) {
                                                ?>

                                                <?php
                                            } else {
                                                $count = 1;
                                                foreach ($studentList as $student_key => $student_value) {
                                                    ?>
                                                    <tr>
                                                        <td class="text-center"><input type="checkbox" class="checkbox center-block"  name="student_session_id[]" data-student_id="<?php echo $student_value->student_session_id; ?>" value="<?php echo $student_value->student_session_id; ?>">

                                                        </td>
                                                        <td><?php echo $student_value->admission_no; ?></td>
                                                        <td>
            <a href="<?php echo base_url(); ?>student/view/<?php echo $student_value->student_id; ?>"><?php echo $this->customlib->getFullName($student_value->firstname,$sch_setting->middlename,$student_value->lastname,$sch_setting->middlename,$sch_setting->lastname); ?>
                                                            </a>
                                                        </td>

                                                        <td><?php echo $student_value->father_name;
                                        ;
                                                    ?></td>
                                                        <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student_value->dob)); ?></td>
                                                        <td><?php echo $student_value->gender; ?></td>
                                                        <td><?php echo $student_value->category; ?></td>
                                                        <td><?php echo $student_value->mobileno; ?></td>
                                                        <td><?php echo date("Y-m-d",strtotime($student_value->created_at));  ?></td>
                                                    </tr>
                                                    <?php
                                                    $count++;
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>                                                                           
                            </div>                                           

                        </form>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
 $(document).ready(function () {
        $('.select2').select2();

    });
 

    $(document).on('change', '#fee_groups_id', function (e) {
        $('#fee_type_id').html("");
        var f_id = $(this).val();
        getSectionByClass(f_id);
    });

    function getSectionByClass(f_id) {
        if (f_id != "") {
            $('#fee_type_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';

            $.ajax({
                type: "POST",
                url: base_url + "admin/feegroup/getfees_type",
                data: {'f_id': f_id},
                dataType: "json",
                beforeSend: function () {
                    $('#fee_type_id').addClass('dropdownloading');
                },
                success: function (data) {
                    $("#fee_session_group_id").val(data[0].fee_session_group_id);
                    types = "(";
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                       
                        div_data += "<option value=" + obj.feetype_id + " " + sel + ">" + obj.code + "</option>";
                        types += obj.feetype_id+",";
                    });
                        types +=")";
                    types = types.replace(/,\s*$/, "");
                    console.log(types);
                    $("#types").val(types);

                    $('#fee_type_id').append(div_data);
                },
                complete: function () {
                    $('#fee_type_id').removeClass('dropdownloading');
                }
            });
        }
    }

  
</script>
<script type="text/javascript">
    $(document).on('click', '#select_all', function (e) {

        $('input:checkbox').not(this).prop('checked', this.checked);
    });
</script>