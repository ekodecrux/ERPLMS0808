<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <style>
    body {
      padding: 20px;
    }

    .form-container {
      max-width: 500px;
      margin: 0 auto;
      background-color: #f8f9fa;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .table-container {
      margin-top: 50px;
    }

    .table-container table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    .table-container table th,
    .table-container table td {
      padding: 10px;
      text-align: center;
    }

    .table-container table th {
      background-color: #f8f9fa;
    }

    .table-container table td {
      background-color: #ffffff;
    }
  </style>
  <title>Vilsa Add DBs</title>
</head>

<body>
  <div class="container">
    <a class="btn btn-primary" href="<?php echo base_url() ?>welcome/logout_superadmin">Logout</a>
    <div class="row">
      <div class="col-md-4">
        <div class="form-container">
          <h2 class="text-center mb-4"> Add New School </h2>
          <form method="post" <?php 
              if(isset($one_db)) {
                ?> action="<?php echo base_url() ?>welcome/update_db" <?php } else { ?> action="" <?php } ?>  >

                 <?php 

              if(isset($one_db)) 
              {
                ?>
               <input type="hidden" name="did" value="<?php echo $_GET['did'] ?>">

                <?php
              } 
            ?>
               

            <div class="form-group">
              <?php
                  if(isset($error_school_name)){ ?>
                    <label style="color:red" ><?php echo $error_school_name; ?></label>
                    <?php
                  }
               ?>
              <label for="name">Enter school name</label>
              <input type="text" class="form-control" value="<?php if(isset($one_db)) echo $one_db['school_name'] ?>" name="school_name" id="school_name" placeholder="Enter school name">
            </div>

             <div class="form-group">
              <label for="name">DB Username</label>
              <input type="text" class="form-control" value="<?php if(isset($one_db)) echo $one_db['db_user'] ?>" name="db_user" id="school_name" placeholder="Enter DB user name">
            </div>

            <div class="form-group">
              <label for="name">Enter DB Name </label>
              <input type="text" class="form-control" value="<?php if(isset($one_db)) echo $one_db['db_user_name'] ?>" name="db_user_name" id="school_name" placeholder="Enter DB name">
            </div>

            <div class="form-group">
              <label for="name">DB Password</label>
              <input type="text" class="form-control" value="<?php if(isset($one_db)) echo $one_db['db_password'] ?>" name="db_password" id="school_name" placeholder="Enter user name">
            </div>
            <?php 
              if(isset($one_db)) {
                ?>
            <input type="submit" name="edit" class="btn btn-primary btn-block">

                <?php
              }else{
                ?>
            <input type="submit" name="submit" class="btn btn-primary btn-block">


                <?php
              }
            ?>
          </form>
        </div>
      </div>
      <div class="col-md-8">
        <div class="table-container">
          <h2 class="text-center mb-4">All Dbs</h2>
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Action</th>
                  <th>ID</th>
                <th>School </th>
                <th> User Name</th>
                <th>DB Name</th>
                <th>Password</th>
                <th>Created On</th>
              </tr>
            </thead>
            <tbody>
              <?php 
      foreach ($dbs as  $value) {
        ?>
        <tr>
          <td>
            <a class="btn btn-sm btn-primary" href="?did=<?php echo $value['id'] ?>">Edit</a>
          </td>
          <td><?php echo $value['id'] ?></td>
          <td><?php echo $value['school_name'] ?></td>
          <td><?php echo $value['db_user'] ?></td>
          <td><?php echo $value['db_user_name'] ?></td>
          <td><?php echo $value['db_password'] ?></td>
          <td><?php echo $value['created_on'] ?></td>
          
        </tr>
        <?php
      }
      ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4"></script>

