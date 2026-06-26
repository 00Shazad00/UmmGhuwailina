<?php require_once('../../../private/initialize.php');
require_login();

//Check if the condition is a post request then do the following
//else just redirect the user to the new page.
if(is_post_request()){
  //Handle form values sent by new.php

  $subject =[];
  $subject['menu_name'] = $_POST['menu_name'] ?? '';
  $subject['position'] = $_POST['position'] ?? '';
  $subject['visible'] = $_POST['visible'] ?? '';


  $result = insert_subject($subject);

  if($result === true) {
  //The following code inserts an Id and displays that Id back to the user 
  $new_id = mysqli_insert_id($db);
  //Display message to the user
  $_SESSION['message'] = 'The subject was created successfully.'; 
  redirect_to(url_for('/staff/subjects/show.php?id=' . $new_id));
  } else {
    $errors = $result;
  }

} else {
  //redirect_to(url_for('/staff/subjects/new.php'));
}

$subject_set = find_all_subjects();
//Creating new subject requires +1 than the current positions available 
$subject_count = mysqli_num_rows($subject_set) + 1;
mysqli_free_result($subject_set);

$subject = [];
$subject["position"] = $subject_count; 

?>

<?php $page_title = 'Create Subject'; ?>
<?php include(SHARED_PATH . '/staff_header.php'); ?>

<div id="content">

  <a class="back-link" href="<?php echo url_for('/staff/subjects/index.php'); ?>">&laquo; Back to List</a>

  <div class="subject new">
    <h1>Create Subject</h1>

    <?php 
    //form validation, displaying errors to the user. 
    echo display_errors($errors); ?>

    <form action="<?php echo url_for('/staff/subjects/new.php'); ?>" method="post">
      <dl>
        <dt>Menu Name</dt>
        <dd><input type="text" name="menu_name" value="" /></dd>
      </dl>
      <dl>
        <dt>Position</dt>
        <dd>
          <select name="position">
            <?php
            for ($i =1; $i <= $subject_count; $i++) {
              echo "<option value=\"{$i}\"";
              if($subject['position'] == $i) {
                echo "selected";
              }
                echo ">{$i}</option>";
            }
            ?>
          </select>
        </dd>
      </dl>
      <dl>
        <dt>Visible</dt>
        <dd>
          <input type="hidden" name="visible" value="0" />
          <input type="checkbox" name="visible" value="1" />
        </dd>
      </dl>
      <div id="operations">
        <input type="submit" value="Create Subject" />
      </div>
    </form>

  </div>

</div>

<?php include(SHARED_PATH . '/staff_footer.php'); ?>
