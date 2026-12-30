<?php
$image_id        = get_sub_field('intro_image');
$image_mobile_id = get_sub_field('intro_image_mobile');
?>

<div class="intro-image">
  <?php if ($image_id): ?>
    <picture>
      <?php if ($image_mobile_id): ?>
        <!-- Phone: up to 767px wide, use the phone image -->
        <source
          media="(max-width: 767px)"
          srcset="<?php echo esc_url( wp_get_attachment_image_url($image_mobile_id, 'full') ); ?>">
      <?php endif; ?>

      <!-- Everything wider: the desktop image -->
      <?php echo wp_get_attachment_image(
        $image_id,
        'full',
        false,
        ['class' => 'intro-image__image']
      ); ?>
    </picture>
  <?php endif; ?>
</div>