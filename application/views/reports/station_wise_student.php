<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo $this->lang->line('academics'); ?> <small><?php echo $this->lang->line('student_fees1'); ?></small>        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
         
            <div class="col-md-8" >
                 <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Station Wise Student List</h3>
                    </div>
                    <div class="box-body ">

                        <?php echo "Session : ".$this->setting_model->getCurrentSessionName();  ?>
                        <div class="table-responsive mailbox-messages">
                            <table class="table table-striped table-bordered table-hover datatable example"  id="table_id">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>STATION</th>
                                        <th class="text-right">
                                            TOTAL STUDENT
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>                                   

                                    <?php
                                    $count = 1;
              foreach ($result as  $value) {

			$sql = "SELECT count(fee_groups.id) as total FROM `fee_groups` join fee_session_groups on fee_session_groups.fee_groups_id = fee_groups.id WHERE `name` LIKE '%".$value['route_title']."%' and fee_groups.is_tuitionfee = 0 and fee_groups.description IS NOT NULL and fee_groups.session_id = ".$this->setting_model->getCurrentSession();
		 
 $k = $this->db->query($sql);
        $d = $k->row_array();
        
                                        ?>
                                        <tr>
                                           <td><?php echo $count; ?></td>
                                                    <td> <?php echo $value['route_title'] ?> </td>
                                                    <td><?php echo $d['total'] ?></td>
                                           
                                        </tr>
                                        <?php
                                    $count++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
                      
               
            </div> 

        </div> 
    </section>
</div>
