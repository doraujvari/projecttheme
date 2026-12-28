<?php
$image_id = get_sub_field('intro-image');
?>

<div class="intro-image row align-items-center g-4">

 <div class="col-12 col-lg-6">

 <?php if ($image_id): ?>

 <?php echo wp_get_attachment_image(

 $image_id,

 'large',

 false,

 ['class' => 'intro-image__image img-fluid']

 ); ?>

 <?php endif; ?>

  </div>
</div>
