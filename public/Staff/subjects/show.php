<?php require_once('../../../private/initialize.php'); 
require_login();
?>

<?php

//This page is reading the data
//It gets the ID value from the subjects index page
//and is stored as a local variable.
//The following code checks if there is no ID set,
//then set it to 1. example: http://localhost/UmmGhuwailina/public/staff/subjects/show.php?id=3
$id = $_GET['id'] ?? '1'; //PHP > 7.0


$subject= find_subject_by_id($id); 
$page_set = find_pages_by_subject_id($id);

//$id = isSet($_GET['id']) ? $_GET['id'] : '1' ;
?>

<?php $page_title= 'Show Subject'; ?>
<?php include(SHARED_PATH . '/staff_header.php'); ?>

<div id="content">

  <a class = "back-link" href= "<?php echo
  url_for('/staff/subjects/index.php'); ?>">&laquo; Back to List</a>

  <div class = "subject show">

  <h1> Subject: <?php  echo h($subject['menu_name']); ?></h1>

  <div class= "attributes">
    <dl>
      <dt>Menu Name</dt>
      <dd><?php echo h($subject['menu_name']); ?></dd>
    </dl>
    <dl>
      <dt>Position</dt>
      <dd><?php echo h($subject['position']); ?></dd>
    </dl>
    <dl>
      <dt>visible</dt>
      <dd><?php echo $subject['visible'] == '1' ? 'true' : 'false'; ?></dd>
    </dl>
  </div>

  <hr /> 


  <div class="Pages listing">
     <h3>Pages</h3>

     <div class="actions">
       <a class="action" href="<?php echo url_for('staff/pages/new.php?subject_id=' . h(u($subject['id'])) );?>">Create New Pages</a>
     </div>

     <table class="list">
       <tr>
         <th>ID</th>
         <th>Position</th>
         <th>Visible</th>
         <th>Name</th>
         <th>&nbsp;</th>
         <th>&nbsp;</th>
         <th>&nbsp;</th>
       </tr>

       <?php while($page = mysqli_fetch_assoc($page_set)) { ?>
        
        <?php 
        //The following code makes the call to find subjects by id which returns
        //an associative array that results in displaying the subjects menu name.
          $subject = find_subject_by_id($page['subject_id']); ?>
         <tr>
           <td><?php echo h($page['id']); ?></td>
           <td><?php echo h($page['position']); ?></td>
           <td><?php echo $page['visible'] == 1 ? 'true' : 'false'; ?></td>
           <td><?php echo h($page['menu_name']); ?></td>
          <td><a class="action" href="<?php echo url_for('/staff/pages/show.php?id=' . h($page['id'])); ?>">View</a></td>
           <td><a class="action" href="<?php echo
           url_for('/staff/pages/edit.php?id=' . $page['id']); ?>">Edit</a></td>
           <td><a class="action" href="<?php echo
           url_for('/staff/pages/delete.php?id=' . $page['id']); ?>">Delete</a></td>
         </tr>
       <?php } ?>
     </table>
     <?php
     //Freeing the result set when done using it
     mysqli_free_result($page_set);

     ?>

   </div>

</div>

