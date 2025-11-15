<?php get_header()?>
  <body>
    <div class="wrapper">
      <div class="section-1 section menus">
        <div class="menu-container">
          <div class="logo">
            <img src="<?php echo get_template_directory_uri()?>/assets/img/logo/DIRK_Logo.png" alt="Dirks Logo" />
            <h2 class="sub-logo">Photography</h2>
          </div>
          <div class="menu">
            <ul>
              <li><button class="button portrait-trigger">Portrait</button></li>
              <li><button class="button functions-trigger">Functions</button></li>
              <li><button class="button landscape-trigger">Landscape</button></li>
              <li><button class="button art-trigger">Art</button></li>
              <li><button class="button baking-trigger">Baking</button></li>
              <li><button class="button videos-trigger">Videos</button></li>
              <li><button class="button about-trigger">About</button></li>
              <li><button class="button contact-trigger">Contact</button></li>
            </ul>
            <div class="social">
              <a target="_blank" href="<?php echo 'https://www.instagram.com/schadenfreude/' ?>"><i class="fa-brands fa-instagram"></i></a>
              <a target="_blank" href="<?php echo 'https://www.facebook.com/dirk.jutzas' ?>"><i class="fa-brands fa-facebook"></i></a>
            </div>
            <footer>
              <a href="https://marcuszillner.000webhostapp.com/">
                <p class="footer-text">© BlackCirckle</p>
              </a>
            </footer>
          </div>
        </div>

      </div>

      <div class="section-2 section baking" id="baking">
        <?php get_template_part('baking')?>
      </div>

      <div class="section-3 section portrait" id="portrait">
        <?php get_template_part('portrait')?>
      </div>

      <div class="section-4 section functions" id="functions">
        <?php get_template_part('dirk-functions')?>
      </div>

      <div class="section-5 section landscape" id="landscape">
        <?php get_template_part('landscape')?>
      </div>

      <div class="section-6 section art" id="art">
        <?php get_template_part('art')?>
      </div>

      <div class="section-7 section videos" id="videos">
        <?php get_template_part('videos')?>
      </div>

      <div class="section-8 section about" id="about">
        <?php get_template_part('profile-image')?>
      </div>

      <div class="section-9 section slide-show" id="slide-show">
        <?php get_template_part('slideshow')?>
      </div>

      <div class="section-10 section contact" id="contact">
        <?php get_template_part('contact')?>
      </div>

    </div>

    <div class="cursors">
      <div></div>
    </div>

<?php get_footer()?>