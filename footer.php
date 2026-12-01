
  </div><!-- #content -->

  <?php $about_assets = get_template_directory_uri() . '/assets/images/about/'; ?>
  <footer id="colophon" class="site-footer site-footer--figma">
    <img class="site-footer__line site-footer__line--pink" src="<?php echo esc_url( $about_assets . 'pink-line.svg' ); ?>" alt="" aria-hidden="true">
    <img class="site-footer__line site-footer__line--yellow" src="<?php echo esc_url( $about_assets . 'yellow-line.svg' ); ?>" alt="" aria-hidden="true">
    <img class="site-footer__line site-footer__line--red" src="<?php echo esc_url( $about_assets . 'red-line.svg' ); ?>" alt="" aria-hidden="true">
    <img class="site-footer__line site-footer__line--loop" src="<?php echo esc_url( $about_assets . 'footer-loop.svg' ); ?>" alt="" aria-hidden="true">

    <nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'textdomaintomodify' ); ?>">
      <a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e( 'Kezdőlap', 'textdomaintomodify' ); ?></a>
      <a href="<?php echo esc_url( home_url('/about-us/') ); ?>"><?php esc_html_e( 'Rólunk', 'textdomaintomodify' ); ?></a>
      <a href="<?php echo esc_url( home_url('/contact/#kapcsolat') ); ?>"><?php esc_html_e( 'Kapcsolat', 'textdomaintomodify' ); ?></a>
      <a href="<?php echo esc_url( home_url('/profile/') ); ?>"><?php esc_html_e( 'Profil', 'textdomaintomodify' ); ?></a>
    </nav>

    <img
      class="site-footer__social"
      src="<?php echo esc_url( $about_assets . 'social-icons.svg' ); ?>"
      width="183"
      height="43"
      alt="<?php esc_attr_e( 'Közösségi média', 'textdomaintomodify' ); ?>"
      loading="lazy"
    >
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
