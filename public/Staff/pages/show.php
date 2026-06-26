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


$page= find_page_by_id($id);
$subject = find_subject_by_id($page['subject_id']); 

//$id = isSet($_GET['id']) ? $_GET['id'] : '1' ;
?>

<?php $page_title= 'Show Page'; ?>
<?php include(SHARED_PATH . '/staff_header.php'); ?>

<div id="content">

  <a class = "back-link" href= "<?php echo
  url_for('/staff/subjects/show.php?id=' . h(u($subject['id']))); ?>">&laquo; Back to subject page</a>

  <div class = "page show">

  <h1> Page: <?php  echo h($page['menu_name']); ?></h1>

  <!--- Setting the visibility of the page -----> 
  <div class="actions">
    <a class="action" href="<?php echo url_for('/index.php?id=' . h(u($page['id'])) . 
    '&preview=true'); ?>" target="_blank">Preview</a> 
  </div>

  <div class= "attributes">
  
    <dl>
      <dt>Subject</dt>
      <dd><?php echo h($subject['menu_name']); ?></dd>
    </dl>
    <dl>
      <dt>Menu Name</dt>
      <dd><?php echo h($page['menu_name']); ?></dd>
    </dl>
    <dl>
      <dt>Position</dt>
      <dd><?php echo h($page['position']); ?></dd>
    </dl>
    <dl>
      <dt>visible</dt>
      <dd><?php echo $page['visible'] == '1' ? 'true' : 'false'; ?></dd>
    </dl>
    <dl>
      <dt>Content</dt>
      <dd><?php echo h($page['content']); ?></dd>
    </dl>
  </div>

</div>
