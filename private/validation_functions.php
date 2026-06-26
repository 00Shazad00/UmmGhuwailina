<?php

  // The following function is used when the user left the form without any data
  // * validate data presence
  // * uses trim() so empty spaces don't count
  // * the function is better than empty() because it considers "0" to be empty
  function is_blank($value) {
    return !isset($value) || trim($value) === '';
  }

  // The following function contains values in the form 
  // * validate data presence
  function has_presence($value) {
    return !is_blank($value);
  }

  //The following function checks the minimum length of the input value 
  // * validate string length
  // * spaces count towards length
  function has_length_greater_than($value, $min) {
    $length = strlen($value);
    return $length > $min;
  }

  //The following function checks the maximum length of the input value 
  // * validate string length
  // * spaces count towards length
  function has_length_less_than($value, $max) {
    $length = strlen($value);
    return $length < $max;
  }

  //The following function checks the exact length of the input data 
  // * validate string length
  // * spaces count towards length
  function has_length_exactly($value, $exact) {
    $length = strlen($value);
    return $length == $exact;
  }

  // The following function combines the previous three functions exact, minimum and maximum
  // * validate string length
  // * combines functions_greater_than, _less_than, _exactly
  // * spaces count towards length
  function has_length($value, $options) {
    if(isset($options['min']) && !has_length_greater_than($value, $options['min'] - 1)) {
      return false;
    } elseif(isset($options['max']) && !has_length_less_than($value, $options['max'] + 1)) {
      return false;
    } elseif(isset($options['exact']) && !has_length_exactly($value, $options['exact'])) {
      return false;
    } else {
      return true;
    }
  }

  //The following function checks if a value is  has_inclusion_of( 5, [1,3,5,7,9] )
  // * validate inclusion in a set
  function has_inclusion_of($value, $set) {
  	return in_array($value, $set);
  }

  //the following function does the opposite of the previous function
  // * validate exclusion from a set
  function has_exclusion_of($value, $set) {
    return !in_array($value, $set);
  }

  // The following function validate inclusion of character(s)
  // * strpos returns string start position or false
  // * uses !== to prevent position 0 from being considered false
  // * strpos is faster than preg_match()
  function has_string($value, $required_string) {
    return strpos($value, $required_string) !== false;
  }

 
  // The following function validates correct format for email addresses
  // * format: [chars]@[chars].[2+ letters]
  // * preg_match is helpful, uses a regular expression
  //    returns 1 for a match, 0 for no match
  function has_valid_email_format($value) {
    $email_regex = '/\A[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}\Z/i';
    return preg_match($email_regex, $value) === 1;
  }

  //The following function has a unique page menu name
  // * Validates uniqueness of pages.menu_name
  function has_unique_page_menu_name($menu_name, $current_id="0") {
    global $db;

    $sql = "SELECT * FROM pages ";
    $sql .= "WHERE menu_name='" . db_escape($db, $menu_name) . "' ";
    $sql .= "AND id != '" . db_escape($db, $current_id) . "'";

    $page_set = mysqli_query($db, $sql);
    $page_count = mysqli_num_rows($page_set);
    mysqli_free_result($page_set);

    return $page_count === 0;
  }

  //The following function checks the uniqueness of the username 
  function has_unique_username($username, $current_id="0") {
    global $db;

    $sql = "SELECT * FROM admins ";
    $sql .= "WHERE username='" . db_escape($db, $username) . "' ";
    $sql .= "AND id != '" . db_escape($db, $current_id) . "'";

    $result = mysqli_query($db, $sql);
    $admin_count = mysqli_num_rows($result);
    mysqli_free_result($result);

    return $admin_count === 0;
  }

?>
