
<?php
$language = $this->customlib->getLanguage();
$language_name = $language["short_code"];
?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content">
         

    <div class=" table-responsive " >
                                <table class="table table-striped table-bordered table-hover example" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                              
                                           <th ><?php if(!empty($res)){
                                            $topic=$res[0];
                                            echo ' </th><th >  '.$topic->sub_topic.' </th><th colspan="4">  '.$topic->topic_date;
                                            }?></th>    
                                           
                                             
                
                                        </tr>
                                    </thead>
                                    <thead>
                                        <tr>
                                           <th>S. No</th>    
                                           <th>SR Number</th>
                                           <th>Student Name</th>    
                                           <th>Father Name</th>    
                                           <th>Views</th>    
                                           <th>Time of watching</th>    
                                             
                
                                        </tr>
                                    </thead>
                                    <tbody>
																																					<?php $i=1; foreach($res as $rest){
																																					$rests=$this->student_model->get($rest->student_id);
																																					//	echo '<pre>';print_r($rest);?>
                                     <tr>
                                           <td><?php echo $i; ?> </td>    
                                           <td><?php echo $rest->admission_no; ?> </td>
                                           
                                           <td><?php echo $rest->firstname; ?> <?php echo $rest->lastname; ?> </td>    
                                           <td><?php echo $rest->father_name; ?> </td>
                                           <td><?php echo $rest->views; ?> </td>
                                            
                                           <td><?php echo $rest->watchtime; ?> </td>    
                                            
                
                                        </tr>
																																					<?php $i++;}?>
                                    </tbody>
                                </table>
                            </div>
                            

    </section>
</div>


