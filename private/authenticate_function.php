<?php

  // Performs all actions necessary to log in an admin
  function log_in_admin($admin) {
  // Renerating the ID protects the admin from session fixation.
    session_regenerate_id();
    $_SESSION['admin_id'] = $admin['id'];
    //Setting a timeout for the user
    $_SESSION['last_login'] = time();
    
  //Stores the username into the global session variable 
    $_SESSION['username'] = $admin['username']; 
    return true;
  }

    // Admin logout 
    function log_out_admin() {
        unset($_SESSION['admin_id']);
        unset($_SESSION['last_login']);
        unset($_SESSION['username']);
        // session_destroy(); 
        return true;
      }

   // The following function is_logged_in() contains all the logic for determining if a
  // request should be considered a "logged in" request or not.
  function is_logged_in() {
   // The following code returns and checks whether the admin is logged in.
    return isset($_SESSION['admin_id']);
  }

  //The following function calls require_login() at the top of any page which needs to
  // require a valid login before granting acccess to the page.
  function require_login() {
    if(!is_logged_in()) {
      redirect_to(url_for('/staff/login.php'));
    } else {
      // Do nothing, let the system flow
    }
  }

?>
