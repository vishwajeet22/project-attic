<?php get_header(); ?>

<?php the_post(); ?>
    <!-- Blog entry -->
    <div class="w3-card-4 w3-margin w3-white">
      <?php 
        $image_id = get_post_thumbnail_id();
        $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', TRUE); 
      ?>
      <img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $image_alt; ?>" loading="lazy" style="width:100%">
      <div class="w3-container">
        <h2><b><?php the_title(); ?></b></h2>
        <h4><span class="w3-opacity"><?php the_date(); ?></span></h4>
      </div>

    </div>

    <div class="w3-row">
    <div class="w3-container w3-col l2 m12 s12 w3-hide-small w3-hide-medium" style="position: -webkit-sticky; position: sticky; top: 0;">
      <div class="w3-bar-block w3-xlarge w3-center w3-text-theme w3-margin w3-margin-top">
        <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo get_permalink(); ?>" class="w3-bar-item w3-button"><i class="fa fa-facebook"></i></a>
        <a target="_blank" href="https://twitter.com/intent/tweet?url=<?php echo get_permalink(); ?>&text=<?php the_title(); ?>" class="w3-bar-item w3-button"><i class="fa fa-twitter"></i></a>
        <a target="_blank" href="http://www.linkedin.com/shareArticle?mini=true&url=<?php echo get_permalink(); ?>&title=<?php the_title(); ?>" class="w3-bar-item w3-button"><i class="fa fa-linkedin"></i></a>
        <?php /*
        <a href="#" class="w3-bar-item w3-button"><i class="fa fa-whatsapp"></i></a>
        <a href="#" class="w3-bar-item w3-button"><i class="fa fa-instagram"></i></a>
        <a href="#" class="w3-bar-item w3-button"><i class="fa fa-envelope"></i></a>
        <a href="#" class="w3-bar-item w3-button"><i class="fa fa-pinterest"></i></a> */?>
      </div>
    </div>
    <div class="w3-container w3-col m12 s12 w3-hide-large">
      <div class="w3-bar w3-xlarge w3-text-theme w3-right">
        <a target="_blank" href="https://twitter.com/intent/tweet?url=<?php echo get_permalink(); ?>&text=<?php the_title(); ?>" class="w3-bar-item w3-button w3-right"><i class="fa fa-twitter"></i></a>
        <a target="_blank" href="http://www.linkedin.com/shareArticle?mini=true&url=<?php echo get_permalink(); ?>&title=<?php the_title(); ?>" class="w3-bar-item w3-button w3-right"><i class="fa fa-linkedin"></i></a>
        <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo get_permalink(); ?>" class="w3-bar-item w3-button w3-right"><i class="fa fa-facebook"></i></a>
        <?php /*
        <a href="#" class="w3-bar-item w3-button"><i class="fa fa-whatsapp"></i></a>
        <a href="#" class="w3-bar-item w3-button"><i class="fa fa-instagram"></i></a>
        <a href="#" class="w3-bar-item w3-button"><i class="fa fa-envelope"></i></a>
        <a href="#" class="w3-bar-item w3-button"><i class="fa fa-pinterest"></i></a> */?>
      </div>
    </div>
    <div class="w3-container w3-justify w3-col l7 m12 s12 w3-large"><?php the_content(); ?></div>

    <?php 
      global $wpdb;
      $likedByCurrentUser=0;
      $postID=get_the_id();
      $clientIP=get_client_ip();
      $userLiked = $wpdb->get_results( "SELECT id FROM $wpdb->post_like_table WHERE postid = '$postID' AND clientip = '$clientIP'");
      if(!empty($userLiked)){
        $likedByCurrentUser=1;
      }
      $totalLikesFromDB = $wpdb->get_results( "SELECT id FROM $wpdb->post_like_table WHERE postid = '$postID'");
      $total_likes = $wpdb->num_rows;
    ?>
    <div class="w3-container w3-col l3 m12 s12" style="position: -webkit-sticky; position: sticky; top: 0;">
      <div class="w3-card w3-margin w3-margin-top">
        <div class="w3-container w3-padding w3-theme-l3">
          <div class="w3-padding w3-xxlarge w3-center">
            <a href="javascript:void(0);" onclick="return click_heart();"><i id="like_icon" data-post-id="<?php echo $postID; ?>" class="fa <?php echo ($likedByCurrentUser == 1 ? 'fa-heart' : 'fa-heart-o'); ?> w3-text-red"></i></a> <span id="likes_counter"><?php echo $total_likes; ?></span><span class="w3-xlarge"> Likes</span>
          </div>
        </div>
      </div><hr>
      <?php get_template_part('partials/post-announcement') ?>
    </div>
    <!-- End of row -->
    </div>

    <div class="w3-container">
    <?php
    // If comments are open or we have at least one comment, load up the comment template.  
      if ( comments_open() || get_comments_number() ) :
          comments_template();
      endif;
    ?>
    </div>

<?php get_footer(); ?>
