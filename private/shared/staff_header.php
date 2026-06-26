<?php
  if(!isset($page_title)) { $page_title = 'Staff Area';}
 ?>


<html lang="en">
  <head>
    <title>URS- <?php echo h($page_title); ?></title>
    <meta charset="utf-8">
    <link rel="stylesheet" media="all" href="<?php echo
    url_for('/stylesheets/staff2.css'); ?>" />
  </head>

  <body>
    <header>
        <h1> Umm Ghuwailina Staff Area </h1>

    </header>


    <navigation>
      <ul>
        <li> User: <?php echo $_SESSION['username'] ?? ''; ?> </li>
        <li><a href="<?php echo url_for(('/staff/index.php')); ?>">Menu</a></li>
        <!-- Logout the user ---> 
        <li><a href="<?php echo url_for(('/staff/logout.php')); ?>">Logout</a></li>
      </ul>
    </navigation>

    <?php echo display_session_message(); ?>
