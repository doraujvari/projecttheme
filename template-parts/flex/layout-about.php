<?php
/** Partial: About us page, Figma node 69:645 */
$asset = get_theme_file_uri('/assets/images/about/');
$hero = get_theme_file_uri('/assets/images/simk-landing-detail.svg');
?>
<div class="projecttheme-about-page" data-node-id="69:645">
  <header class="projecttheme-about-page__header">
    <nav class="projecttheme-about-page__nav" aria-label="<?php esc_attr_e('Primary navigation', 'textdomaintomodify'); ?>">
      <div class="projecttheme-about-page__nav-left">
        <a href="<?php echo esc_url(home_url('/about-us/')); ?>" aria-current="page">Rólunk</a>
        <a href="<?php echo esc_url(home_url('/contact/#kapcsolat')); ?>">Kapcsolat</a>
      </div>
      <a href="<?php echo esc_url(home_url('/profile/')); ?>">Profil</a>
    </nav>
    <img class="projecttheme-about-page__hero" src="<?php echo esc_url($hero); ?>" width="1509" height="1095" alt="" loading="eager" fetchpriority="high">
    <img class="projecttheme-about-page__curve-label" src="<?php echo esc_url($asset . 'rolunk.svg'); ?>" width="176" height="217" alt="Rólunk">
  </header>

  <main class="projecttheme-about-page__content">
    <section class="projecttheme-about-page__cards" aria-label="Rólunk">
      <article><h1>Mi az a SIMK?</h1><p>A Soproni Ifjúsági és Média Klub 2010-ben alapult, ahol fiatalok kapnak lehetőséget arra, hogy kipróbálják magukat a média egyes ágaiban.</p></article>
      <article><h2>Célok</h2><p>Célunk egy olyan közösséget alkotni diákoknak, ahol biztonságos keretek között léphetnek ki komfortzónájukból, betekintést nyerhetnek a médiába és kapcsolatot teremthetnek egymással.</p></article>
      <article><h2>Galéria</h2><p>Eddig klubunk számos ifjúsági és egyéb, akár nemzetközi programon vett részt, pl. 24 órás vetélkedő, Sopron Fest és különböző Youth Exchange programok. Ezekről fotókat galériánkban láthatsz.</p></article>
      <article><h2>Történet</h2><p>A Soproni Ifjúsági és Média Klub történetéről még tudakozódnom kell, de helyfoglaló szövegként ez egyelőre teljesen megfelel.</p></article>
    </section>

    <section class="projecttheme-about-page__gallery" aria-labelledby="gallery-title">
      <h2 id="gallery-title">Galéria</h2>
      <div class="projecttheme-about-page__gallery-grid">
        <img class="projecttheme-about-page__gallery-a" src="<?php echo esc_url($asset . 'gallery-2.png'); ?>" alt="" loading="lazy">
        <img class="projecttheme-about-page__gallery-b" src="<?php echo esc_url($asset . 'gallery-1.png'); ?>" alt="" loading="lazy">
        <img class="projecttheme-about-page__gallery-c" src="<?php echo esc_url($asset . 'gallery-5.png'); ?>" alt="" loading="lazy">
        <img class="projecttheme-about-page__gallery-d" src="<?php echo esc_url($asset . 'gallery-3.png'); ?>" alt="" loading="lazy">
        <img class="projecttheme-about-page__gallery-e" src="<?php echo esc_url($asset . 'gallery-4.png'); ?>" alt="" loading="lazy">
        <img class="projecttheme-about-page__gallery-f" src="<?php echo esc_url($asset . 'gallery-6.png'); ?>" alt="" loading="lazy">
      </div>
    </section>
  </main>

  <footer class="projecttheme-about-page__footer">
    <img class="projecttheme-about-page__pink-line" src="<?php echo esc_url($asset . 'pink-line.svg'); ?>" alt="">
    <img class="projecttheme-about-page__yellow-line" src="<?php echo esc_url($asset . 'yellow-line.svg'); ?>" alt="">
    <img class="projecttheme-about-page__red-line" src="<?php echo esc_url($asset . 'red-line.svg'); ?>" alt="">
    <img class="projecttheme-about-page__loop" src="<?php echo esc_url($asset . 'footer-loop.svg'); ?>" alt="">
    <nav class="projecttheme-about-page__footer-nav" aria-label="Footer navigation">
      <a href="<?php echo esc_url(home_url('/')); ?>">Kezdőlap</a>
      <a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="is-active">Rólunk</a>
      <a href="<?php echo esc_url(home_url('/contact/#kapcsolat')); ?>">Kapcsolat</a>
      <a href="<?php echo esc_url(home_url('/profile/')); ?>">Profil</a>
    </nav>
    <img class="projecttheme-about-page__social" src="<?php echo esc_url($asset . 'social-icons.svg'); ?>" width="183" height="43" alt="Közösségi média">
  </footer>
</div>
