<?php

  require_once('db_credentials.php');

//This function will enable the connection to the database
  function db_connect() {
    $connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);
    confirm_db_connect();
    return $connection;
  }

//If the connection is connected, please disconnect .
  function db_disconnect($connection) {
    if(isset($connection)){
    mysqli_close($connection);
  }
  }
  //The following function is used to escape SQL injection
  function db_escape($connection, $string) {
    return mysqli_real_escape_string($connection, $string);
  }
  
  //Confirmation whether there is an error in the connection or not.
  function confirm_db_connect() {
    if(mysqli_connect_errno()) {
      $msg = "Database connection failed: ";
      $msg = mysqli_connect_error();
      $msg = " (" . mysqli_connect_errno() . ")";
      exit($msg);
}
  }
//Testing if the query succeeded or not. 
  function confirm_result_set($result_set) {
    if(!$result_set) {
      exit("Database query failed.");
    }
  }

?>
