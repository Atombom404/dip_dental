<?php
  $page_title = 'Reset Password';
  require_once('includes/load.php');

  if(isset($_POST['reset'])){
    $req_fields = array('token','new-password');
    validate_fields($req_fields);

    if(empty($errors)){
      $token = $db->escape(remove_junk($_POST['token']));
      $new = remove_junk($_POST['new-password']);

      // Check token column exists
      $check = $db->query("SHOW COLUMNS FROM users LIKE 'token'");
      if($db->num_rows($check) == 0){
        $session->msg('d','Reset not available.');
        redirect('index.php', false);
      }

      $sql = "SELECT * FROM users WHERE token='{$token}' LIMIT 1";
      $res = $db->query($sql);
      if($db->num_rows($res) == 1){
        $user = $db->fetch_assoc($res);
        $enc = $db->escape(sha1($new));
        $db->query("UPDATE users SET password='{$enc}', token=NULL WHERE id='{$user['id']}'");
        $session->msg('s','Password updated. You may now login.');
        redirect('index.php', false);
      } else {
        $session->msg('d','Invalid reset token.');
        redirect('reset.php', false);
      }
    } else {
      $session->msg('d', $errors);
      redirect('reset.php', false);
    }
  }

  include_once('layouts/header.php');
  $prefill_token = '';
  if(isset($_GET['token'])){ $prefill_token = $db->escape(remove_junk($_GET['token'])); }
?>
<div class="login-page">
    <div class="text-center">
       <h3>Reset Password</h3>
     </div>
     <?php echo display_msg($msg); ?>
      <form method="post" action="reset.php" class="clearfix">
        <div class="form-group">
          <label for="token" class="control-label">Reset Code</label>
          <input type="text" class="form-control" name="token" placeholder="Enter reset code" value="<?php echo htmlspecialchars($prefill_token); ?>" required>
        </div>
        <div class="form-group">
              <label for="newPassword" class="control-label">New password</label>
              <input type="password" class="form-control" name="new-password" placeholder="New password" required>
        </div>
        <div class="form-group clearfix">
                <button type="submit" name="reset" class="btn btn-info">Reset Password</button>
                <a href="forgot_password.php" class="btn btn-secondary">Back to Login</a>
        </div>
    </form>
</div>
<?php include_once('layouts/footer.php'); ?>
<style>
  .login-page {
   width: 365px;
   height: 350px;
  margin: 10% 45% 6% auto;
  padding: 1px 20px;
  background-color: #0d5aa628;
  border-radius: 30px;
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