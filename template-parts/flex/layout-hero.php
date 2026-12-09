<?php
/**
 * Partial: Hero
 * ACF-Feld: image (image ID)
 */

$image_id = get_sub_field('image');
$hero_class = is_front_page() ? 'hero hero--home' : 'hero';

if (!$image_id) {
  return;
}
?>
<div class="<?php echo esc_attr($hero_class); ?>">
  <?php
  echo wp_get_attachment_image($image_id, 'full', false, [
    'class'    => 'hero-image',
    'loading'  => 'eager',
    'decoding' => 'async',
  ]);
  ?>
</div>
