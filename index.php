<!DOCTYPE html>
<html lang="en">
   <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
   <head>
      <title>Admin Login</title>
      <?php include "common/css.php"; ?>
   </head>
   <body>
      <div id="main-wrapper">
      <!-- end java script
         header -->
      <div class="page-content">
         <!-- end .map-section -->
         <div class="contact-us">
            <div class="container">
               <div class="row">
                  <div  class="col-md-6">
                     <div class="send-message">
                        <h4>Login </h4>
                        <form method="POST" action="check.php">
                           <div class="row">
                              <div class="col-md-6 col-sm-6">
                                 <input type="email" placeholder="Email*" name="email" required="">
                              </div>
                              <div class="col-md-6 col-sm-6">
                                 <input type="password" placeholder="Password" name="password" required="">
                              </div>
                           </div>
                           <button type="submit" name="submit"><i class="fa fa-paper-plane-o"></i>Login</button>
                           <br> 
                        </form>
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