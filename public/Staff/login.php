<?php
require_once('../../private/initialize.php');

$errors = [];
$username = '';
$password = '';

if(is_post_request()) {
  //When the username and password is submitted 
  //the function is triggered 
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  //form data validation: 
    if(is_blank($username)) {
      $errors[] = "Username cannot be empty."; 
    }
    if(is_blank($password)) {
      $errors[] = "Password cannot be empty."; 
    }

    //if no errors found then process the form
    if(empty($errors)) {
                //Login failed message 
      $login_failed = "Attempt to log in failed.";
        $admin = find_admin_by_user($username); 
       
        if($admin) {     
            if(password_verify($password, $admin['hashed_password'])) {
              //Password has matches         
                  log_in_admin($admin);
                    redirect_to(url_for('/staff/index.php'));
                    
            } else { 
              //username is correct, password is not identical 
              $errors[] =  $login_failed; 
            }
        } else { 
          //Invalid username
          $errors[] = $login_failed; 
        }
    }
    
}

?>

<?php $page_title = 'Log in'; ?>
<?php include(SHARED_PATH . '/staff_header.php'); ?>

<div id="content">
  <h1>Log in</h1>

  <?php echo display_errors($errors); ?>

  <form action="login.php" method="post">
    Username:<br />
    <input type="text" name="username" value="<?php echo h($username); ?>" /><br />
    Password:<br />
    <input type="password" name="password" value="" /><br />
    <input type="submit" name="submit" value="Submit"  />
  </form>

</div>

<?php include(SHARED_PATH . '/staff_footer.php'); ?>
