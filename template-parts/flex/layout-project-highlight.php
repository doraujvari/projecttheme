<?php
/**
 * Bild links – Text rechts
 * Felder: image (ID), headline (text), text (wysiwyg)
 */
$img_id   = get_sub_field('image');
$titel = get_sub_field('titel');
$text     = get_sub_field('text');
$summary  = get_sub_field('summary');
?>
<div class="project-highlight row align-items-center g-4">

 <div class="col-12 col-lg-6">

 <?php if ($img_id): ?>

 <?php echo wp_get_attachment_image(

 $img_id,

 'large',

 false,

 ['class' => 'project-highlight__image img-fluid']

 ); ?>

 <?php endif; ?>

 </div>

  <div class="col-12 col-lg-6">

 <?php if ($summary): ?>

 <p class="summary project-highlight__summary">

 <?php echo esc_html($summary); ?>

 </p>

 <?php endif; ?>


 <?php if ($title): ?>

 <h2><?php echo esc_html($title); ?></h2>

 <?php endif; ?>


 <?php if ($text): ?>

 <div class="project-highlight__text rte">

 <?php echo wp_kses_post($text); ?>

 </div>

 <?php endif; ?>

