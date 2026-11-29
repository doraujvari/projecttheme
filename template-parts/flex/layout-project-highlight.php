<?php
/**
 * Projekt-Modul
 * Felder: image (ID), title (text), text (wysiwyg), summary (text)
 */
$image_id = get_sub_field('image');
$title    = get_sub_field('title');
$text     = get_sub_field('text');
$summary  = get_sub_field('summary');
$fallback = get_theme_file_uri('/assets/images/figma-project-highlight.png');
$social   = get_theme_file_uri('/assets/images/simk-home/social-icons.svg');
?>
<div class="project-highlight row align-items-center g-4 g-lg-5" data-node-id="15:721">
  <div class="col-12 col-lg-5 project-highlight__copy">
    <?php if ($summary): ?>
      <p class="summary project-highlight__summary"><?php echo esc_html($summary); ?></p>
    <?php endif; ?>

    <?php if ($title): ?>
      <h2><?php echo esc_html($title); ?></h2>
    <?php endif; ?>

    <?php if ($text): ?>
      <div class="project-highlight__text rte"><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>
  </div>

  <div class="col-12 col-lg-7">
    <?php if ($image_id): ?>
      <?php echo wp_get_attachment_image(
        $image_id,
        'large',
        false,
        [
          'class' => 'project-highlight__image',
          'alt'   => esc_attr($title ?: get_the_title()),
        ]
      ); ?>
    <?php else: ?>
      <img
        class="project-highlight__image"
        src="<?php echo esc_url($fallback); ?>"
        alt=""
        loading="lazy"
      >
    <?php endif; ?>
  </div>
</div>

<section class="project-highlight__contact" id="kapcsolat" aria-labelledby="project-highlight-contact-title">
  <h2 id="project-highlight-contact-title">Kapcsolat</h2>
  <address>
    <p><em>Email:</em><br><a href="mailto:mediaklubsopron@gmail.com">mediaklubsopron@gmail.com</a></p>
    <p><em>Tel:</em><br><a href="tel:+36000000000">+36 00 000 0000</a></p>
  </address>
  <img
    class="project-highlight__social"
    src="<?php echo esc_url($social); ?>"
    width="188"
    height="47"
    alt="Közösségi média"
    loading="lazy"
  >
</section>

