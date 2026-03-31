<?php
  $page_title = 'Forgot Password';
  require_once('includes/load.php');

  if(isset($_POST['send'])){
    $identifier = remove_junk($db->escape($_POST['identifier']));
    $check = $db->query("SHOW COLUMNS FROM users LIKE 'token'");
    if($db->num_rows($check) == 0){
      $db->query("ALTER TABLE users ADD COLUMN token VARCHAR(255) DEFAULT NULL");
    }
    $check_email = $db->query("SHOW COLUMNS FROM users LIKE 'email'");
    $where = "username='{$identifier}'";
    if($db->num_rows($check_email) == 1){
      $where .= " OR email='{$identifier}'";
    }
    $sql = "SELECT * FROM users WHERE {$where} LIMIT 1";
    $res = $db->query($sql);
    if($db->num_rows($res) == 1){
      $user = $db->fetch_assoc($res);
      $token = sha1(time() . mt_rand());
      $db->query("UPDATE users SET token='{$token}' WHERE id='{$user['id']}'");
      redirect('reset.php?token=' . $token, false);
    } else {
      $session->msg('d', 'User not found with that username/email.');
      redirect('forgot_password.php', false);
    }
  }

  include_once('layouts/header.php');
?>
<div class="login-page">
    <div class="text-center">
       <h3>Forgot Password</h3>
     </div>
     <?php echo display_msg($msg); ?>
      <form method="post" action="forgot_password.php" class="clearfix">
        <div class="form-group">
              <label for="identifier" class="control-label">Username</label>
              <input type="text" class="form-control" name="identifier" placeholder="Enter your username" required>
        </div>
        <div class="form-group clearfix">
                <button type="submit" name="send" class="btn btn-info"><b>Send Reset Code</b></button>
                <a href="index.php" class="btn btn-secondary"><b>Back to Login<b></a>
        </div>
    </form>
</div>
<?php include_once('layouts/footer.php'); ?>
<style>
  .login-page {
   width: 365px;
   height: 220px;
  margin: 10% 45% 6% auto;
  padding: 1px 20px;
  background-color: #0d5aa628;
  border-radius: 40px;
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
  margin-bottom: 40px;
  font-family: 'Times New Roman', Gadget, sans-serif;
  color: #1d1a1ac9;
} 
.form-group input{
  border-radius: 20px;
 background-color: #dedede;
}
.form-group .control-label{
  color: #1d1a1ac9;
  font-weight: bold;
}
.btn-secondary{
  background-color: #487aa6;
  border: none;
  cursor: pointer;
  padding: 10px 15px;
  margin-left: 10px;
  margin-top: 10px;
  font-size: 14px;
  border-radius: 20px;
  color: white;
  text-decoration: none;
  display: inline-block;
}
.btn-secondary:hover{
  background-color: #27d50db4;
  color: white;
}
.btn-info{
  background-color: #487aa6;
  border: none;
  cursor: pointer;
  padding: 10px 15px;
  margin-left: 10px;
  margin-top: 10px;
  font-size: 14px;
  border-radius: 20px;
  color: white;
  text-decoration: none;
  display: inline-block;
}
.btn-info:hover{
  background-color: #bb0a0aa2;
  color: white;
}
</style>