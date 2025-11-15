<div class="container">
  <div class="slides">
    <div class="slide">
      <div class="no-caption-arrow">
        <i class="fa-solid fa-arrow-left"></i>
      </div>

      <?php
            // The Query
            $args = array('post_type'=>'art');
            $the_query = new WP_Query( $args );
                
            // The Loop
            while ( $the_query->have_posts() ) {
                $the_query->the_post();

                get_template_part('partials/content','art-no-caption-pics');
            }
            
            /* Restore original Post Data */
            // wp_reset_postdata();
        ?>


    </div>

    <div class="captions">

      <?php
        // The Query
        $args = array('post_type'=>'art');
        $the_query = new WP_Query( $args );
            
        // The Loop
        while ( $the_query->have_posts() ) {
            $the_query->the_post();

            get_template_part('partials/content','art-caption-pics');
        }
        
        /* Restore original Post Data */
        // wp_reset_postdata();
      ?>

    </div>
  </div>
</div>