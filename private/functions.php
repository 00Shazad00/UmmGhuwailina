<?php
//Function for adding '/' just in case.
function url_for($script_path) {
    //Adding the leading '/' if not present
    if($script_path[0] != '/')
    {
      $script_path = '/' . $script_path;
    }
    return WWW_ROOT . $script_path;
}

function u($string="") {
  return urlencode($string);
}

function raw_u($string="") {
  return urlencode($string);
}

//The following function disables attackers tricks in order to
//output javascript materials.
function h($string="") {
    return htmlspecialchars($string);
}

//Changes the error and exits the php 
function error_404() {
  header($_SERVER["SERVER_PROTOCOL"]. "404 Not Found");
  exit();
}

function error_500() {
  header($_SERVER["SERVER_PROTOCOL"]. "500 Internal Server Error");
  exit();
}

//Creating a function for redirecting the header 
function redirect_to($location) {
  header("Location: " . $location);
  exit;
}

//The following function returns to check whether its a POST request which checks if the form is posted or not 
function is_post_request() {
  return $_SERVER['REQUEST_METHOD'] == 'POST';
}

//The following function returns to check whether its a GET request and repond appropriately.
function is_get_request() {
  return $_SERVER['REQUEST_METHOD'] == 'GET';
}

//The following function display the errors to the user 
function display_errors($errors=array()) {
  $output = '';
  if(!empty($errors)) {
    $output .= "<div class=\"errors\">";
    $output .= "Please fix the following issues:";
    $output .= "<ul>";
    foreach($errors as $error) {
      $output .= "<li>" . h($error) . "</li>";
    }
    $output .= "</ul>";
    $output .= "</div>";
  }
  return $output;
}
//Checks if the session message is set 
function get_and_clear_session_message() { 
  if(isset($_SESSION['message']) && $_SESSION['message'] != '') {
    $messge = $_SESSION['message'];
    unset($_SESSION['message']); 
    return $messge; 
  }
}
//displays session message 
 function display_session_message() { 
   //calls the previous function 
   $messge = get_and_clear_session_message(); 
   if(!is_blank($messge)) { 
     return '<div id="message">' . h($messge) . '</div>'; 
   }
 }
?>
