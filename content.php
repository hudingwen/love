<?php 

$thumbnail_url = ( has_post_thumbnail() && ! post_password_required() ) ?  get_the_post_thumbnail_url( $post->ID, 'medium_320' ) : ''; 


?>
 <div class="item">
        <a href="<?php the_permalink(); ?>">
          <img src="<?php echo $thumbnail_url; ?>" alt="美食">
          <p class="date"><?php the_time( get_option( 'date_format' ) ); ?></p>
          <p class="text"><?php the_title(); ?></p>
        </a>
  </div>
	  
	  
<!-- .post -->
 