<div class="gallery-section">
    <div class="slider-arrow">
    <i class="fa-solid fa-arrow-down"></i>
    </div>
    <div id="stage" class="slide-show-container">

        <?php
            // The Query
            $args = array('post_type'=>'slideshow');
            $the_query = new WP_Query( $args );
                
            // The Loop
            while ( $the_query->have_posts() ) {
                $the_query->the_post();

                get_template_part('partials/content','slideshow-pics');
            }
            
            /* Restore original Post Data */
            // wp_reset_postdata();
        ?>
        
    </div>
</div>