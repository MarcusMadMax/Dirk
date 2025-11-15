<div class="about-content">
    <div class="no-caption-arrow">
        <i class="fa-solid fa-arrow-right"></i>
    </div>

    <?php
        // The Query
        $args = array('post_type'=>'profile');
        $the_query = new WP_Query( $args );
            
        // The Loop
        while ( $the_query->have_posts() ) {
            $the_query->the_post();

            get_template_part('partials/content','profile-image');
        }
        
        /* Restore original Post Data */
        // wp_reset_postdata();
    ?>

</div>