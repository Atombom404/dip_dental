<?php
  ob_start();
  require_once('includes/load.php');
  if($session->isUserLoggedIn(true)) { redirect('home.php', false);}
?>
<?php include_once('layouts/header.php'); ?>
<style>
  .login-page {
   width: 350px;
   height: 480px;
  margin: 5% 46% 6% auto;
  padding: 0 20px;
  background-color: #0d5aa628;
  border-radius: 60px;
    border: none;
  outline: none; 
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  }
  body {
   font-family: 'verdana', sans-serif;
  font-weight: 400;
  margin: 0;
  padding: 0;
  background: url('image/Background.jpg') no-repeat center center fixed;
  height: 100vh;
  width: 100%;
  justify-content: center;

  }
  .login-page .text-center{
  margin-bottom: 10px;
  font-family: 'Times New Roman', Gadget, sans-serif;
  color: #1d1a1ac9;
}
.box{
  padding: 20px;
  background-color: #f9f9f9;
}
.form-group input{
  border-radius: 20px;
  border: none;
  outline: none;
  background-color: #dedede;
  border-bottom: 2px solid #39059f68;
  padding: 10px 10px 10px ;
  font-size: 12px;
}
.form-group .control-label{
  color: #1d1a1ac9;
  font-weight: bold;
}
.btn-danger{
  background-color: #1122baac; 
  border: none;
  cursor: pointer;
  width: 100%;
  padding: 10px;
  margin-top: 10px;
  font-size: 20px;
}
.btn-danger:hover, .btn-danger:focus, .btn-danger.focus, .btn-danger:active, .btn-danger.active{
  background-color: #19c210;
}
</style>
<div class="login-page">
    <div class="text-center">
       <img src="image/IMS_logo.png" alt="IMS Logo" style="max-width:90px; margin-top:20px; user-select:none;">
       <h1><b>LOGIN</b></h1>
       <h4>Inventory Management System</h4>
     </div>
     <?php echo display_msg($msg); ?>
      <form method="post" action="auth.php" class="clearfix">
        <div class="form-group">
              <label for="username" class="control-label"><b>Username</b></label>
              <input type="name" class="form-control" name="username" placeholder="Username">
        </div>
        <div class="form-group">
            <label for="Password" class="control-label"><b>Password</b></label>
            <input type="password" name= "password" class="form-control" placeholder="Password">
        </div>
        <div class="form-group">
                <button type="submit" class="btn btn-danger" style="border-radius:20px;"><b>Login</b></button>
        </div>
    </form>
     <p style="text-align:center; margin-top:15px;">
      <a href="forgot_password.php" style="color: blue;"><u>Forgot Password?</u></a>
    </p>
</div>
<?php include_once('layouts/footer.php'); ?>
