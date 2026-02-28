<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
    <title>Add Vehicle</title>
    <?php include "common/css.php"; ?>
   </head>
   <body>
      <div id="main-wrapper">
        <?php include "common/header.php"; ?>
         <div class="page-content">
            <!-- end .map-section -->
            <div class="contact-us">
               <div class="container">
                  <div class="row">
                     <center><h1 style="color: #2f2d2b;">Add Vehicle</h1></center>
                      <div class="col-md-10 col-md-offset-1">
                        <div class="send-message">
                           <form method="post" action="" enctype="multipart/form-data">
                              <div class="row">
                                 <div class="col-md-12">
                                    <label for="Description">Vehicle Number</label>
                                    <input type="text" name="name" required="">
                                 </div>
                                  <div class="col-md-12">
                                    <label for="Description">Vehicle Fine</label>
                                    <input type="text" name="price" required="">
                                 </div>
                                 <div class="col-md-12">
                                    <label for="Description">Attach Photo</label>
                                    <input type="file" name="p_photo" required="">
                                 </div>

                                 <div class="col-md-12">
                                    <div class="form-group">
                                       <label for="Description">Address</label>
                                       <textarea class="form-control rounded-0" name="description" rows="3" required=""></textarea>
                                     </div>
                                 </div>
                              </div>
                              <!-- end nasted .row -->
                              <!-- <button><i class="fa fa-paper-plane-o"></i> Submit </button> -->
                              <input type="submit" name="submit" value="SAVE">
                           </form>
                        </div>
                        <!-- end .send-message -->
                     </div>
                  </div>
               </div>
               <!-- end .row -->
            </div>
            <!-- end .container -->
         </div>
         <!-- end .contact-us -->
      </div>
      <!-- end page-content -->
      </div>
   </body>
</html>