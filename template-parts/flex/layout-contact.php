<?php
/** Partial: Contact page, Figma node 69:646 */
$hero = get_theme_file_uri('/assets/images/simk-landing-detail.svg');
?>
<div class="projecttheme-contact-page" data-node-id="69:646">
  <header class="projecttheme-contact-page__header">
    <nav class="projecttheme-contact-page__nav" aria-label="<?php esc_attr_e('Primary navigation', 'textdomaintomodify'); ?>">
      <div class="projecttheme-contact-page__nav-left">
        <a href="<?php echo esc_url(home_url('/about-us/')); ?>">Rólunk</a>
        <a href="#kapcsolat" aria-current="page">Kapcsolat</a>
      </div>
      <a class="projecttheme-contact-page__profile" href="<?php echo esc_url(home_url('/profile/')); ?>">Profil</a>
    </nav>

    <img
      class="projecttheme-contact-page__hero"
      src="<?php echo esc_url($hero); ?>"
      width="1509"
      height="1095"
      alt=""
      loading="eager"
      fetchpriority="high"
      decoding="async"
    >
  </header>

  <main class="projecttheme-contact-page__content" id="kapcsolat">
    <section class="projecttheme-contact-page__info" aria-labelledby="contact-title">
      <h1 id="contact-title">Kapcsolat</h1>
      <address>
        <p><em>Email:</em><br><a href="mailto:mediaklubsopron@gmail.com">mediaklubsopron@gmail.com</a></p>
        <p><em>Tel.:</em><br><a href="tel:+36000000000">+36 00 000 0000</a></p>
      </address>
    </section>

    <section class="projecttheme-contact-page__application" aria-labelledby="application-title">
      <h2 id="application-title">Jelentkezési lap</h2>

      <form class="projecttheme-contact-page__form" action="#kapcsolat" method="post">
        <div class="projecttheme-contact-page__column">
          <div class="projecttheme-contact-page__field">
            <input id="contact-name" name="name" type="text" autocomplete="name">
            <label for="contact-name">Név:</label>
          </div>
          <div class="projecttheme-contact-page__field">
            <input id="contact-birthdate" name="birthdate" type="text" autocomplete="bday">
            <label for="contact-birthdate">Születési dátum:</label>
          </div>
          <div class="projecttheme-contact-page__field">
            <input id="contact-school" name="school" type="text">
            <label for="contact-school">Oktatási intézmény:</label>
          </div>
        </div>

        <div class="projecttheme-contact-page__column">
          <div class="projecttheme-contact-page__field">
            <input id="contact-reason" name="reason" type="text">
            <label for="contact-reason">Miért szeretnél jelentkezni?</label>
          </div>
          <div class="projecttheme-contact-page__field">
            <input id="contact-extra-1" name="extra_1" type="text" aria-label="További információ">
          </div>
          <div class="projecttheme-contact-page__field">
            <input id="contact-extra-2" name="extra_2" type="text" aria-label="További információ">
          </div>
          <div class="projecttheme-contact-page__field">
            <input id="contact-extra-3" name="extra_3" type="text" aria-label="További információ">
          </div>
        </div>

        <button type="submit">Tovább</button>
      </form>
    </section>
  </main>
</div>
