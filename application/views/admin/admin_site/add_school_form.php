
   <?php $this->load->view('admin/admin_site/sidebar') ?>
    

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-4 text-gray-800">Add School</h1>
                <form class="user" action="<?php echo base_url() ?>admin/adminlogin/save_school" method="post"  >
          
          <div class="row" >

            <div class="col-md-6" >
                    <div class="form-group">
                      <label> School User ID (for login)</label>
                      <input type="text" name="school_user_id" required class="form-control " placeholder="vilsa_1234">
                    </div>
                   
                     <div class="form-group">
                      <label> School Name </label>
                      <input type="text" name="school_name" required class="form-control " placeholder="name">
                    </div>
                    
                    <div class="form-group">
                      <label> Email Address </label>
                      <input type="email" name="email" required class="form-control " placeholder="email">
                    </div>

                     <div class="form-group">
                      <label> Phone </label>
                      <input type="text" name="phone" required class="form-control " placeholder="phone">
                    </div>
                     <div class="form-group">
                      <label> Address </label>
                      <input type="text" name="address" required class="form-control " placeholder="phone">
                    </div>
                     <div class="form-group">
                      <label> Expiry Date </label>
                      <input type="date" name="expiry" required class="form-control " >
                    </div>
                     <div class="form-group">
                      <label> Mobile API Url </label>
                      <input type="text" name="mobile_api_url" required class="form-control " >
                    </div>

                   
                      
                    
                   
                  
            </div>
              <div class="col-md-6" >
                <h4>Staff Admin Details</h4>
                <hr/>
                    <div class="form-group">
                      <label> Name </label>
                      <input type="text" name="name" required class="form-control " placeholder="name">
                    </div>
                   
                  
                   
                    <div class="form-group">
                      <label> Email Address </label>
                      <input type="email" name="staff_email" required class="form-control " placeholder="email">
                    </div>

                     <div class="form-group">
                      <label> Contact No </label>
                      <input type="text" name="contact_no" required class="form-control " placeholder="phone">
                    </div>

                      <div class="form-group">
                      <label> Password </label>
                      <input type="text" name="password" required class="form-control " placeholder="Password">
                    </div>
                  

                    <input type="submit" value="Add School" name="submit" class="btn btn-primary ">
                   
                      
                    
                   
                  
            </div>
             

          </div>
            </form>

        </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

   

    </div>
   <?php $this->load->view('admin/admin_site/footer') ?>
  