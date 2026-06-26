<?php require_once('../private/initialize.php'); ?>

<?php

  //Checking whether preview have been set or not 
  $preview = false; 
  if(isset($_GET['preview'])) {
    //Preview requires admins to be logged in 
    $preview = $_GET['preview'] == 'true' && is_logged_in() ? true : false; 
  }

  $visible = !$preview; 

//display the page to the user 
  if(isset($_GET['id'])) {
    $page_id = $_GET['id']; 
    
    //Checking for visibility of the page 
    $page = find_page_by_id($page_id, ['visible' =>  $visible]);
    if(!$page){
      redirect_to(url_for('/index.php'));
    } 
    $subject_id = $page['subject_id'];
       //Checking the visibility of the subject
       $subject = find_subject_by_id($subject_id, ['visible' =>  $visible]);
       if(!$subject) {
         redirect_to(url_for('/index.php'));
       }

  } elseif (isset($_GET['subject_id'])){
    $subject_id = $_GET['subject_id'];
    
    //Checking the visibility of the subject
    $subject = find_subject_by_id($subject_id, ['visible' =>  $visible]);
    if(!$subject) {
      redirect_to(url_for('/index.php'));
    }

    //display default content when the user clicks on a subject
    $page_set = find_pages_by_subject_id($subject_id, ['visible' =>  $visible]); 
    $page = mysqli_fetch_assoc($page_set); //display first page 
    mysqli_free_result($page_set);
    if(!$page) { 
      redirect_to(url_for('/index.php'));
    }
    $page_id = $page['id']; 
  } else { 
    //Displaying the homepage
  }

?>



<?php 
//Displaying the header
include(SHARED_PATH . '/public_header.php'); ?>

<div id="main">

<?php 
//displaying the navigation bar
include(SHARED_PATH . '/pub_nav.php'); ?>




  <div id="page">
    
  <?php 
  if(isset($page)) {
    //Displaying the page from the database 
    //White listning the tags which can be used by the user 
    $tags_allowed = '<div><input><h1><img><p><h2><strong><em><ul><li><hr><br><b><h6><iframe><i><link><video><section><source>'; 
    //Strips out the tags which are not white listed- security measures
    //AS HTML escape cannot be used in this scenario 
    echo strip_tags($page['content'], $tags_allowed); 

  } else {
    //Displaying the homepage
    //which is not database driven 
  include(SHARED_PATH . '/static_homepage.php'); 
  }
  ?>
  
  </div>


</div>

<?php 
//Displaying the footer
include(SHARED_PATH . '/public_footer.php'); ?>
