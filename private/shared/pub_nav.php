<?php 
//default value to get rid of error. 
    $page_id = $page_id ?? ''; 
    $subject_id = $subject_id ?? ''; 
//setting the visbility varibale 
    $visible = $visible ?? true; 
?>

<navigation> 

    <?php 
    //calling the find all subject function which results in obtaining all result set 
    $nav_subjects = find_all_subjects(['visible' =>  $visible]); ?> 
    <ul class="subjects">
        <?php 
        //Using while loop and assigning values to $nav_subject
        while($nav_subject = mysqli_fetch_assoc($nav_subjects)) {
        ?>
        <?php
        //Conditional code to check the visibility of the page 
        // if(!$nav_subject['visible']) { 
        //     //The following function is used for loop control 
        //     //eg. start the next loop immediately 
        //     continue;
        // }
        ?>
        <li class="<?php 
        //Highlights the navlink of the current page 
        if($nav_subject['id'] == $subject_id) {
            echo 'selected';
        } ?>">
            <a href="<?php echo url_for('index.php?subject_id=' . h(u($nav_subject['id']))); ?> ">
            <?php 
            //outputting the menu name 
            //h- escaping special characters 
            echo h($nav_subject['menu_name']); ?>
            </a>
    
    <?php    if($nav_subject['id'] == $subject_id) { ?>
    <?php 
     //calling the find all subject function which results in obtaining all result set 
    $nav_pages = find_pages_by_subject_id($nav_subject['id'], ['visible' =>  $visible]); ?> 
    <ul class="pages">
        <?php 
        //Using while loop and assigning values to $nav_subject
        while($nav_page = mysqli_fetch_assoc($nav_pages)) {
        ?>
        <?php
        // //Conditional code to check the visibility of the page 
        // if(!$nav_page['visible']) { 
        //     //The following function is used for loop control 
        //     //eg. start the next loop immediately 
        //     continue;
        // }
        ?>
        <li class="<?php 
        //Highlights the navlink of the current page 
        if($nav_page['id'] == $page_id) {
            echo 'selected';
        } ?>">
            <a href="<?php echo url_for('index.php?id=' . h(u($nav_page['id']))); ?> ">
            <?php 
            //outputting the menu name 
            //h- escaping special characters 
            echo h($nav_page['menu_name']); ?>
            </a>
        </li>
        <?php }//while $nav_subjects ?>
        </ul>
        <?php mysqli_free_result($nav_pages); ?>
        <?php } // ($nav_subject['id'] == $subject_id) ?>

        </li>
        <?php }//while $nav_subjects ?>
        </ul>
        <?php mysqli_free_result($nav_subjects); ?>
</navigation> 