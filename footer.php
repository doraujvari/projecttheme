
  </div><!-- #content -->

   <footer id="colophon" class="site-footer">

    <!-- Deco lines (decoration only, hidden from screen readers) -->
    <div class="footer-deco" aria-hidden="true">
      <img class="footer-deco__left"  src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/vector-left.svg' ); ?>" alt="">
      <img class="footer-deco__right" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/vector-right.svg' ); ?>" alt="">
    </div>

    <div class="footer-content container-lg">
      <?php wp_nav_menu( array( 'theme_location' => 'menu-footer', 'menu_id' => 'menu-footer' ) ); ?>

      <!-- Social icons: one SVG with three clickable areas on top -->
      <div class="footer-socials">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/social-icons.svg' ); ?>" alt="" width="183" height="43">
        <a href="https://www.instagram.com/" target="_blank" rel="noopener"><span class="visually-hidden">Instagram</span></a>
        <a href="https://www.facebook.com/"  target="_blank" rel="noopener"><span class="visually-hidden">Facebook</span></a>
        <a href="https://www.tiktok.com/"    target="_blank" rel="noopener"><span class="visually-hidden">TikTok</span></a>
      </div>

      <div class="footer-text">
        <p>&copy; Dóra Újvári</p>
      </div>
    </div>
    </footer><!-- #colophon -->
  </div><!-- #page -->