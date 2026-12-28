<?php
$title = get_sub_field('title');
$image_id = get_sub_field('form_row');
$text = get_sub_field('text');
$button = get_sub_field('button');
?>

<div class="log-in row align-items-center g-4">

 <div class="col-12 col-lg-6">

 <?php if ($image_id): ?>

 <?php echo wp_get_attachment_image(

 $image_id,

 'large',

 false,

 ['class' => 'log-in__image img-fluid']

 ); ?>

 <?php endif; ?>

 </div>

 <div class="col-12 col-lg-6">


 <?php if ($title): ?>

 <h2><?php echo esc_html($title); ?></h2>

 <?php endif; ?>


 <?php if ($text): ?>

 <div class="project-highlight__text rte">

 <?php echo wp_kses_post($text); ?>

 </div>

 <?php endif; ?>

   </div>
</div>
