<!doctype html>

<html lang="en">
  <head>
    <title>Globe Bank <?php if(isset($page_title)) { echo '- ' . h($page_title); } ?>
    <?php if(isset($preview) && $preview) { echo ' [PREVIEW]'; } ?></title>
    <meta charset="utf-8">
    <link rel="stylesheet" media="all" href="<?php echo url_for('/stylesheets/public5.css'); ?>" />
  </head>

  <body>

    <header>
      <h1>
        <a href="<?php echo url_for('/index.php'); ?>">
          <img src="<?php echo url_for('/images/UGM_logo.png'); ?>" width="600" height="71" alt="" />
          <img class="banner" src="<?php echo url_for('/images/UGM_banner.png'); ?>" width="120" height="60"  
          style="float:right; margin-top:1vh;" alt="" />
        </a> 
       
      </h1>

    </header>
