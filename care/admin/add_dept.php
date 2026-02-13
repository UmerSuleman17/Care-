<?php
include "header.php";
?>

<div class="card">
            <div class="card-body">
              <h5 class="card-title">Add Department</h5>

              <!-- Horizontal Form -->
              <form  action="function.php" method="post">
                <div class="row mb-3">
                  <label for="inputEmail3" class="col-sm-2 col-form-label">Department Name</label>
                  <div class="col-sm-10">
                    <input type="text" name="dept" class="form-control" id="inputText">
                  </div>
                </div>
               

                               
                <div class="text-center">
                  <button type="submit" name="adddept" class="btn btn-primary">Add Department</button>
                
                </div>
              </form><!-- End Horizontal Form -->

            </div>
          </div>


<?php
include "footer.php";
?>