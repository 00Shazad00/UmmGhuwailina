<?php
  //Selecting all the subjects from the database 
  function find_all_subjects($options=[]) {
      global $db;

      $visible = $options['visible'] ?? false; 

      $sql = "SELECT * FROM subjects ";
      if($visible) {
        $sql .= "WHERE visible = true ";  
      }

      $sql .= "ORDER BY position ASC";
    //  echo $sql;
      $result  = mysqli_query($db, $sql);
      confirm_result_set($result);
      return $result;
  }

//The following function selects a single ID to be displayed to the user
// without looping and then the result is cleared out for memory managemnent purposes
  function find_subject_by_id($id, $options=[]){
    global $db;
    $visible = $options['visible'] ?? false; 

    $sql = "SELECT * FROM subjects ";
    $sql .= "WHERE id='" . db_escape($db, $id) . "' "; //Extra quotes, avoids sql injection (security issue) - Best Practice
    if($visible) {
      $sql .= "AND visible = true";  
    }
    $result = mysqli_query($db, $sql);
    confirm_result_set($result);
    $subject = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    return $subject; //returns an assoc array
  }

  function validate_subject($subject) {
    $errors = [];

    // menu_name
    if(is_blank($subject['menu_name'])) {
      $errors[] = "Name cannot be blank.";
    } elseif(!has_length($subject['menu_name'], ['min' => 2, 'max' => 255])) {
      $errors[] = "Name must be between 2 and 255 characters.";
    }

    // position
    // Converting string to integer, as php variables always input string values.
    $postion_int = (int) $subject['position'];
    if($postion_int <= 0) {
      $errors[] = "Position should be greater than 0.";
    }
    if($postion_int > 999) {
      $errors[] = "Position should be less than 999.";
    }

    // visible
    // Making sure the variable is a string
    $visible_str = (string) $subject['visible'];
    if(!has_inclusion_of($visible_str, ["0","1"])) {
      $errors[] = "Visible either has to be true or false.";
    }

    return $errors;
  }



  //Using form data to create records
  function insert_subject($subject){
    global $db;

    $errors= validate_subject($subject);
    if(!empty($errors)) {
      return $errors; 
    }
    shift_subject_positions(0, $subject['position']); 
      $sql=   "INSERT INTO subjects";
      $sql .=   "(menu_name, position, visible) ";
      $sql .= "VALUES (";
      $sql .= "'" . db_escape($db, $subject['menu_name']) . "',";
      $sql .= "'" . db_escape($db, $subject['position']) . "',";
      $sql .= "'" . db_escape($db, $subject['visible']) . "'";
      $sql .= ")";
      $result= mysqli_query($db, $sql);
      // For INSERT statements, $result is true/false
      if($result) {
      return true;

      }else {
        //Insert failed
        echo mysqli_error($db);
        db_disconnect($db);
        exit;
      }
  }

  function update_subject($subject){
    global $db;

    $errors= validate_subject($subject);
    if(!empty($errors)) {
      return $errors; 
    }
    //Fining the previous subject and then changing the position 
    $old_subject = find_subject_by_id($subject['id']);
    $old_position = $old_subject['position'];
    shift_subject_positions($old_position, $subject['position'], $subject['id']);

    $sql = "UPDATE subjects SET ";
    $sql .= "menu_name='" . db_escape($db, $subject['menu_name']) . "', ";
    $sql .= "position='" . db_escape($db, $subject['position']) . "', ";
    $sql .= "visible='" . db_escape($db, $subject['visible']) . "' ";
    $sql .= "WHERE id='" . db_escape($db, $subject['id']) . "' ";
    $sql .= "LIMIT 1";


    $result = mysqli_query($db, $sql);
    //For UPDATE statements, $result is true/false
    if($result) {
      return true;
    }else {
      //Update failed
      echo mysqli_error($db);
      db_disconnect($db);
      exit;
    }

  }
  //The following function deletes a record from the subject
  function delete_subject($id){
    global $db;

    $old_subject = find_subject_by_id($id);
    $old_position = $old_subject['position'];
    shift_subject_positions($old_position, 0, $id);

    //Deletes maximum one record 
    $sql = "DELETE FROM subjects ";
    $sql .= "WHERE id='" . db_escape($db, $id) . "' ";
    $sql .= "LIMIT 1";

    $result = mysqli_query($db, $sql);

    //For DELETE statements, $result is true/false
    if($result) {
      return true;
    } else {
      //DELETE failed
      echo mysqli_error($db);
      db_disconnect($db);
      exit;
    }



  }

  //The following function shifts the positioning of the subjects
  function shift_subject_positions($start_pos, $end_pos, $current_id=0) {
    global $db;

    //checks the start and ending position 
    //if its true, do nothing
    if($start_pos == $end_pos) { 
      return; 
    }

    //The query updates the subject everytime 
    $sql = "UPDATE subjects ";
    if($start_pos == 0) {
      // new item, +1 to items greater than $end_pos
      $sql .= "SET position = position + 1 ";
      $sql .= "WHERE position >= '" . db_escape($db, $end_pos) . "' ";
    } elseif($end_pos == 0) {
      // delete item, -1 from items greater than $start_pos
      $sql .= "SET position = position - 1 ";
      $sql .= "WHERE position > '" . db_escape($db, $start_pos) . "' ";
    } elseif($start_pos < $end_pos) {
      // move later, -1 from items between (including $end_pos)
      $sql .= "SET position = position - 1 ";
      $sql .= "WHERE position > '" . db_escape($db, $start_pos) . "' ";
      $sql .= "AND position <= '" . db_escape($db, $end_pos) . "' ";
    } elseif($start_pos > $end_pos) {
      // move earlier, +1 to items between (including $end_pos)
      $sql .= "SET position = position + 1 ";
      $sql .= "WHERE position >= '" . db_escape($db, $end_pos) . "' ";
      $sql .= "AND position < '" . db_escape($db, $start_pos) . "' ";
    }
    // Excluding the current_id in the SQL WHERE clause
    $sql .= "AND id != '" . db_escape($db, $current_id) . "' ";

    $result = mysqli_query($db, $sql);
    // For UPDATE statements, $result is true/false
    if($result) {
      return true;
    } else {
      // UPDATE failed
      echo mysqli_error($db);
      db_disconnect($db);
      exit;
    }
  }




  //Pages 
//Selecting and displaying all the pages information 
  function find_all_pages() {
    global $db;

    $sql = "SELECT * FROM pages ";
    $sql .= "ORDER BY subject_id ASC, position ASC";
    $result = mysqli_query($db, $sql);
    confirm_result_set($result);
    return $result;
  }

  //Finds page in relation to the selected Id
  function find_page_by_id($id, $options=[]) {
    global $db;
    //Passing and reading an option 
    //if not setting it to a default value 
    //then using it to modify the behaviour of the function 
    $visible = $options['visible'] ?? false; 

    $sql = "SELECT * FROM pages ";
    $sql .= "WHERE id='" . db_escape($db, $id) . "' "; //Extra quotes, avoids sql injection (security issue)
    if($visible) { 
      $sql .= "AND visible = true"; 
    }
    $result = mysqli_query($db, $sql);
    confirm_result_set($result);
    $page = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    return $page; //returns an assoc array

  }

  function validate_page($page) {
    $errors = [];

    // subject_id
    if(is_blank($page['subject_id'])) {
      $errors[] = "Subject cannot be blank.";
    }

    // menu_name
    if(is_blank($page['menu_name'])) {
      $errors[] = "Name cannot be blank.";
    } elseif(!has_length($page['menu_name'], ['min' => 2, 'max' => 255])) {
      $errors[] = "Name must be between 2 and 255 characters.";
    }
    $current_id = $page['id'] ?? '0';
    if(!has_unique_page_menu_name($page['menu_name'], $current_id)) {
      $errors[] = "Menu name needs to be unique.";
    }


    // position
    // Make sure we are working with an integer
    $postion_int = (int) $page['position'];
    if($postion_int <= 0) {
      $errors[] = "Position should be greater than 0.";
    }
    if($postion_int > 999) {
      $errors[] = "Position should be less than 999.";
    }

    // visible
    // Make sure we are working with a string
    $visible_str = (string) $page['visible'];
    if(!has_inclusion_of($visible_str, ["0","1"])) {
      $errors[] = "Visible either has to be true or false.";
    }

    // content
    if(is_blank($page['content'])) {
      $errors[] = "Content cannot be blank.";
    }

    return $errors;
  }
  function insert_page($page) {
    global $db;
    $errors = validate_page($page);
    if(!empty($errors)) {
      return $errors;
    }
    //The following function shifts the page starting with position 0 
    shift_page_positions(0, $page['position'], $page['subject_id']);

      $sql=   "INSERT INTO pages";
      $sql .=   "(subject_id, menu_name, position, visible, content) ";
      $sql .= "VALUES (";
      $sql .= "'" . db_escape($db, $page['subject_id']) . "',";
      $sql .= "'" . db_escape($db, $page['menu_name']) . "',";
      $sql .= "'" . db_escape($db, $page['position']) . "',";
      $sql .= "'" . db_escape($db, $page['visible']) . "',";
      $sql .= "'" . db_escape($db, $page['content']) . "'";
      $sql .= ")";
      $result= mysqli_query($db, $sql);
      // For INSERT statements, $result is true/false
      if($result) {
      return true;

      }else {
        //Insert failed
        echo mysqli_error($db);
        db_disconnect($db);
        exit;
      }


  }

  function update_page($page){
    global $db;
    
    $errors = validate_page($page);
    if(!empty($errors)) {
      return $errors;
    }
    //The following function finds the old position and then sets the new position
    $old_page = find_page_by_id($page['id']);
    $old_position = $old_page['position'];
    shift_page_positions($old_position, $page['position'], $page['subject_id'], $page['id']);

    $sql = "UPDATE pages SET ";
    $sql .= "subject_id='" . db_escape($db, $page['subject_id']) . "', ";
    $sql .= "menu_name='" . db_escape($db, $page['menu_name']) . "', ";
    $sql .= "position='" . db_escape($db, $page['position']) . "', ";
    $sql .= "visible='" . db_escape($db, $page['visible']) . "', ";
    $sql .= "content='" . db_escape($db, $page['content']) . "' ";
    $sql .= "WHERE id='" . db_escape($db, $page['id']) . "' ";
    $sql .= "LIMIT 1";


    $result = mysqli_query($db, $sql);
    //For UPDATE statements, $result is true/false
    if($result) {
      return true;
    }else {
      //Update failed
      echo mysqli_error($db);
      db_disconnect($db);
      exit;
    }



  }

  function delete_page($id){
    global $db;

    $old_page = find_page_by_id($id);
    $old_position = $old_page['position'];
    shift_page_positions($old_position, 0, $old_page['subject_id'], $id);

    $sql = "DELETE FROM pages ";
    $sql .= "WHERE id='" . db_escape($db, $id) . "' ";
    $sql .= "LIMIT 1";

    $result = mysqli_query($db, $sql);

    //For DELETE statements, $result is true/false
    if($result) {
      return true;
    } else {
      //DELETE failed
      echo mysqli_error($db);
      db_disconnect($db);
      exit;
    }

  }

    //Finds page by subject_id which is used to display to the public side 
    function find_pages_by_subject_id($subject_id, $options=[]) {
      global $db;
      $visible = $options['visible'] ?? false; 

      $sql = "SELECT * FROM pages ";
      $sql .= "WHERE subject_id='" . db_escape($db, $subject_id) . "' "; //Extra quotes, avoids sql injection (security issue)
      if($visible) {
        $sql .= "AND visible = true "; 
      }
      $sql .= "ORDER BY position ASC"; 
      $result = mysqli_query($db, $sql);
      confirm_result_set($result);
      //returning the entire result set 
      return $result; 
    }

        //counts page by subject_id which is used to display to the public side 
        function count_pages_by_subject_id($subject_id, $options=[]) {
          global $db;
          $visible = $options['visible'] ?? false; 
    
          $sql = "SELECT COUNT(*) FROM pages ";
          $sql .= "WHERE subject_id='" . db_escape($db, $subject_id) . "' "; //Extra quotes, avoids sql injection (security issue)
          if($visible) {
            $sql .= "AND visible = true "; 
          }
          $sql .= "ORDER BY position ASC"; 
          $result = mysqli_query($db, $sql);
          confirm_result_set($result);
          $row = mysqli_fetch_row($result); 
          mysqli_Free_result($result); 
          $count = $row[0]; 
          //returning the entire count set 
          return $count; 
        }
        //The following function shifts the page position 
        function shift_page_positions($start_pos, $end_pos, $subject_id, $current_id=0) {
          global $db;
      
          if($start_pos == $end_pos) { return; }
      
          $sql = "UPDATE pages ";
          if($start_pos == 0) {
            // new item, +1 to items greater than $end_pos
            $sql .= "SET position = position + 1 ";
            $sql .= "WHERE position >= '" . db_escape($db, $end_pos) . "' ";
          } elseif($end_pos == 0) {
            // delete item, -1 from items greater than $start_pos
            $sql .= "SET position = position - 1 ";
            $sql .= "WHERE position > '" . db_escape($db, $start_pos) . "' ";
          } elseif($start_pos < $end_pos) {
            // move later, -1 from items between (including $end_pos)
            $sql .= "SET position = position - 1 ";
            $sql .= "WHERE position > '" . db_escape($db, $start_pos) . "' ";
            $sql .= "AND position <= '" . db_escape($db, $end_pos) . "' ";
          } elseif($start_pos > $end_pos) {
            // move earlier, +1 to items between (including $end_pos)
            $sql .= "SET position = position + 1 ";
            $sql .= "WHERE position >= '" . db_escape($db, $end_pos) . "' ";
            $sql .= "AND position < '" . db_escape($db, $start_pos) . "' ";
          }
          // Exclude the current_id in the SQL WHERE clause
          $sql .= "AND id != '" . db_escape($db, $current_id) . "' ";
          $sql .= "AND subject_id = '" . db_escape($db, $subject_id) . "'";
      
          $result = mysqli_query($db, $sql);
          // For UPDATE statements, $result is true/false
          if($result) {
            return true;
          } else {
            // UPDATE failed
            echo mysqli_error($db);
            db_disconnect($db);
            exit;
          }
        }
    // Admin work 

  // Finding all admins, ordered last_name, first_name
  function find_all_admins() {
    global $db;

    $sql = "SELECT * FROM admins ";
    $sql .= "ORDER BY last_name ASC, first_name ASC";
    $result = mysqli_query($db, $sql);
    confirm_result_set($result);
    return $result;
  }

  function find_admin_by_id($id) {
    global $db;

    $sql = "SELECT * FROM admins ";
    $sql .= "WHERE id='" . db_escape($db, $id) . "' ";
    $sql .= "LIMIT 1";
    $result = mysqli_query($db, $sql);
    confirm_result_set($result);
    $admin = mysqli_fetch_assoc($result); // find first
    mysqli_free_result($result);
    return $admin; // returns an assoc. array
  }
  
  //Allowing the user to login
  function find_admin_by_user($username) {
    global $db;

    $sql = "SELECT * FROM admins ";
    $sql .= "WHERE username='" . db_escape($db, $username) . "' ";
    $sql .= "LIMIT 1";
    $result = mysqli_query($db, $sql);
    confirm_result_set($result);
    $admin = mysqli_fetch_assoc($result); // find first
    mysqli_free_result($result);
    return $admin; // returns an assoc. array
  }


  function validate_admin($admin, $options=[]) {
    $password_request = $options['password_request'] ?? true; 
    //Form validation- Name cannot be blank
    if(is_blank($admin['first_name'])) {
      $errors[] = "First name cannot be left empty.";
    } elseif (!has_length($admin['first_name'], array('min' => 2, 'max' => 255))) {
      $errors[] = "The first name must have a character limit of 2 to 255.";
    }

    if(is_blank($admin['last_name'])) {
      $errors[] = "Last name cannot be left empty.";
    } elseif (!has_length($admin['last_name'], array('min' => 2, 'max' => 255))) {
      $errors[] = "The Last name must have a character limit of 2 to 255.";
    }

    //Email cannot be blank, checks the length and the format of the email 
    if(is_blank($admin['email'])) {
      $errors[] = "Email cannot be left empty.";
    } elseif (!has_length($admin['email'], array('max' => 255))) {
      $errors[] = "Last name should not exceed 255 characters.";
    } elseif (!has_valid_email_format($admin['email'])) {
      $errors[] = "A correct format for email is required..";
    }

    //Admin username cannot be blank, Must have mini 8 characters, same username is not allowed
    if(is_blank($admin['username'])) {
      $errors[] = "Username cannot be left empty";
    } elseif (!has_length($admin['username'], array('min' => 4, 'max' => 255))) {
      $errors[] = "The character limit for a username is between 4 and 255.";
    } elseif (!has_unique_username($admin['username'], $admin['id'] ?? 0)) {
      $errors[] = "Username is not valid. Try again.";
    }
    if($password_request) {
    //Password authentication 
    if(is_blank($admin['password'])) {
      $errors[] = "Password cannot be left empty";
    } elseif (!has_length($admin['password'], array('min' => 8))) {
      $errors[] = "Password needs to be at least 8 characters long.";
    } elseif (!preg_match('/[A-Z]/', $admin['password'])) {
      $errors[] = "At least one uppercase letter is required in the password.";
    } elseif (!preg_match('/[a-z]/', $admin['password'])) {
      $errors[] = "At least one lowercase letter is required in the password.";
    } elseif (!preg_match('/[0-9]/', $admin['password'])) {
      $errors[] = "Password needs to have at least 1 number in it.";
    } elseif (!preg_match('/[^A-Za-z0-9\s]/', $admin['password'])) {
      $errors[] = "At least one symbol is required in the password.";
    }

    //Password confirmation
    if(is_blank($admin['confirm_password'])) {
      $errors[] = "Confirm password cannot be left empty";
    } elseif ($admin['password'] !== $admin['confirm_password']) {
      $errors[] = "Password and confirmation password must be identical.";
    }
  }
    return $errors;
  }

  function insert_admin($admin) {
    global $db;

    $errors = validate_admin($admin);
    if (!empty($errors)) {
      return $errors;
    }
    //hashing the password- encryption 
    $hashed_password = password_hash($admin['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO admins ";
    $sql .= "(first_name, last_name, email, username, hashed_password) ";
    $sql .= "VALUES (";
    $sql .= "'" . db_escape($db, $admin['first_name']) . "',";
    $sql .= "'" . db_escape($db, $admin['last_name']) . "',";
    $sql .= "'" . db_escape($db, $admin['email']) . "',";
    $sql .= "'" . db_escape($db, $admin['username']) . "',";
    $sql .= "'" . db_escape($db, $hashed_password) . "'";
    $sql .= ")";
    $result = mysqli_query($db, $sql);

    // For INSERT statements, $result is true/false
    if($result) {
      return true;
    } else {
      // INSERT failed
      echo mysqli_error($db);
      db_disconnect($db);
      exit;
    }
  }
  
  //Update the admin table
  function update_admin($admin) {
    global $db;

    //Making password optional
    $password_direct= !is_blank($admin['password']); 


    $errors = validate_admin($admin, ['password_request' => $password_direct]);
    if (!empty($errors)) {
      return $errors;
    }
    //Encrypting the password
    $hashed_password = password_hash($admin['password'], PASSWORD_BCRYPT);


    $sql = "UPDATE admins SET ";
    $sql .= "first_name='" . db_escape($db, $admin['first_name']) . "', ";
    $sql .= "last_name='" . db_escape($db, $admin['last_name']) . "', ";
    $sql .= "email='" . db_escape($db, $admin['email']) . "', ";
    if($password_direct) {
    $sql .= "hashed_password='" . db_escape($db, $hashed_password) . "', ";
    }
    $sql .= "username='" . db_escape($db, $admin['username']) . "' ";
    $sql .= "WHERE id='" . db_escape($db, $admin['id']) . "' ";
    $sql .= "LIMIT 1";
    $result = mysqli_query($db, $sql);

    // For UPDATE statements, $result is true/false
    if($result) {
      return true;
    } else {
      // UPDATE failed
      echo mysqli_error($db);
      db_disconnect($db);
      exit;
    }
  }
  //deleting admins from the table
  function delete_admin($admin) {
    global $db;

    $sql = "DELETE FROM admins ";
    $sql .= "WHERE id='" . db_escape($db, $admin['id']) . "' ";
    $sql .= "LIMIT 1;";
    $result = mysqli_query($db, $sql);

    // For DELETE statements, $result is true/false
    if($result) {
      return true;
    } else {
      // DELETE failed
      echo mysqli_error($db);
      db_disconnect($db);
      exit;
    }
  }

?>
