<?php
include "header.php";
?>

<div class="card">
            <div class="card-body">
              <h5 class="card-title">Add Doctor</h5>

              <!-- Horizontal Form -->
              <form action="function.php" method="post" enctype="multipart/form-data">
                <div class="row mb-3">
                  <label for="inputEmail3" class="col-sm-2 col-form-label">First Name</label>
                  <div class="col-sm-10">
                    <input type="text" name="fname" class="form-control" id="inputText">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputEmail3" class="col-sm-2 col-form-label">Last Name</label>
                  <div class="col-sm-10">
                    <input type="text" name="lname" class="form-control" id="inputText">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
                  <div class="col-sm-10">
                    <input type="email" name="email" class="form-control" id="inputEmail">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
                  <div class="col-sm-10">
                    <input type="password" name="password" class="form-control" id="inputPassword">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputPassword3" class="col-sm-2 col-form-label">Contact</label>
                  <div class="col-sm-10">
                    <input type="text" name="contact" class="form-control" id="inputPassword">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputPassword3" class="col-sm-2 col-form-label">DOB</label>
                  <div class="col-sm-10">
                    <input type="date" name="dob" class="form-control" id="inputPassword">
                  </div>
                </div>
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Select City</label>
                  <div class="col-sm-10">
                    <select class="form-select" name="city">
                      <option>select City</option>
                     <?php
                    
                      require "connect.php";
                      $sql = "SELECT * FROM cities";

                      if($res=$conn->query($sql)){
                        while($row = $res->fetch_object()){
                          ?>
                             <option value=<?php echo $row->id ?>><?php echo $row->name; ?></option>
                          <?php
                        }
                      }
                 
                     ?>
                    </select>
                  </div>
                </div>
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Select department</label>
                  <div class="col-sm-10">
                    <select class="form-select" name="dept">
                      <option>select department</option>
                      <?php
                    
                    require "connect.php";
                    $sql = "SELECT * FROM departments";

                    if($res=$conn->query($sql)){
                      while($row = $res->fetch_object()){
                        ?>
                           <option value=<?php echo $row->id ?>><?php echo $row->name; ?></option>
                        <?php
                      }
                    }
               
                   ?>
                    </select>
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputPassword3" class="col-sm-2 col-form-label">Picture</label>
                  <div class="col-sm-10">
                    <input type="file" name="image" class="form-control" id="inputPassword">
                  </div>
                </div>

                               
                <div class="text-center">
                  <button type="submit" name="addDoc" class="btn btn-primary">Add Doctor</button>
                
                </div>
              </form><!-- End Horizontal Form -->

            </div>
          </div>


<?php
include "footer.php";
?>