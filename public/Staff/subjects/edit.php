<?php require_once('../../../private/initialize.php');
require_login();
//if the Id is not set then redirect the page to index.php 
  if(!isset($_GET['id'])){
  redirect_to(url_for('/staff/subjects/index.php'));
  }

  $id = $_GET['id'];





//Check if the condition is a post request then do the following
//else just redirect the user to the new page.
  if(is_post_request()){
  //Handle form values sent by new.php
  //putting the values into an associatve array
    $subject = [];
    $subject['id'] = $id;
    $subject['menu_name'] = $_POST['menu_name'] ?? '';
    $subject['position'] = $_POST['position'] ?? '';
    $subject['visible'] = $_POST['visible'] ?? '';

    $result = update_subject($subject);

    //form validation 
    if($result === true) {
      //Display message to the user
      $_SESSION['message'] = 'The subject was updated successfully.'; 
      redirect_to(url_for('/staff/subjects/show.php?id=' . $id));
    } else {
      $errors = $result; 
      
    }

   // redirect_to(url_for('/staff/subjects/show.php?id=' . $id));
} else {
    $subject= find_subject_by_id($id);


}

    //Counting how many subjects are available in the database. 
    $subject_set = find_all_subjects();
    $subject_count = mysqli_num_rows($subject_set);
    mysqli_free_result($subject_set);
?>

<?php $page_title = 'Edit Subject'; ?>
<?php include(SHARED_PATH . '/staff_header.php'); ?>

<div id="content">

  <a class="back-link" href="<?php echo url_for('/staff/subjects/index.php'); ?>">&laquo; Back to List</a>

  <div class="subject edit">
    <h1>Edit Subject</h1>

    
    <?php 
    //form validation, displaying errors to the user. 
    echo display_errors($errors); ?>

    <form action="<?php echo url_for('/staff/subjects/edit.php?id=' . $id); ?>" method="post">
      <dl>
        <dt>Menu Name</dt>
        <dd><input type="text" name="menu_name" value="<?php echo $subject['menu_name']; ?>" /></dd>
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
          <input type="checkbox" name="visible" value="1" <?php if ($subject['visible']
          =="1") { echo " checked";} ?>/>
        </dd>
      </dl>
      <div id="operations">
        <input type="submit" value="Edit Subject" />
      </div>
    </form>

  </div>

</div>

<?php include(SHARED_PATH . '/staff_footer.php'); ?>
