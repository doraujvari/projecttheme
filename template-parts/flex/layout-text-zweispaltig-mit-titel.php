<?php
$title_left  = get_sub_field('title_left');
$text_left   = get_sub_field('text_left');
$title_right = get_sub_field('title_right');
$text_right  = get_sub_field('text_right');
?>
<div class="text-zweispaltig-mit-titel row align-items-start g-4">

  <div class="col-12 col-lg-6">
    <?php if ($title_left): ?>
      <h2 class="text-zweispaltig-mit-titel__title_left">
        <?php echo esc_html($title_left); ?>
      </h2>
    <?php endif; ?>

    <?php if ($text_left): ?>
      <div class="text-zweispaltig-mit-titel__text_left rte">
        <?php echo wp_kses_post($text_left); ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="col-12 col-lg-6">
    <?php if ($title_right): ?>
      <h2 class="text-zweispaltig-mit-titel__title_right">
        <?php echo esc_html($title_right); ?>
      </h2>
    <?php endif; ?>

    <?php if ($text_right): ?>
      <div class="text-zweispaltig-mit-titel__text_right rte">
        <?php echo wp_kses_post($text_right); ?>
      </div>
    <?php endif; ?>
  </div>

</div>
