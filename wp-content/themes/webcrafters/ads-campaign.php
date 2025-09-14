<?php
/*
Template Name: Ads Campaign Page
*/
get_header();
?>

<div class="ads-campaign-page">
    <?php include(locate_template('ads-campaign/index.php')); ?>
</div>

<?php 
get_footer(); 
wp_footer(); 
?>
