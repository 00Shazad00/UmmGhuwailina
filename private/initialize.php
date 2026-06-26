<?php
  ob_Start(); //Output buffering is turned on.
  //turning on sessions 
  session_start(); 
  //Assigning file paths to PHP constants
  // __FILE__ returns the current path to this file
  // dirname() returns the path to the parent directory
  define("PRIVATE_PATH", dirname(__FILE__));
  define("PROJECT_PATH", dirname(PRIVATE_PATH));
  define("PUBLIC_PATH", PROJECT_PATH . '/public');
  define("SHARED_PATH", PRIVATE_PATH . '/shared');


  //Assigning the root URL to a PHP contant
  // Using same document root as webserver

  $public_end = strpos($_SERVER['SCRIPT_NAME'], '/public') + 7;
  $doc_root = substr($_SERVER['SCRIPT_NAME'], 0, $public_end);
  define("WWW_ROOT", $doc_root);

  require_once('functions.php');

  //Requires the database file, loads up the database
  require_once('database.php');
  require_once('query_functions.php');
  require_once('validation_functions.php'); 
  require_once('authenticate_function.php'); 
  //Defining variable, it means anytime, any page loads intialize.php its gonna load
  //in all the database functions and initiate the first connection to the database.
  $db = db_connect();

  $errors = [];
?>
