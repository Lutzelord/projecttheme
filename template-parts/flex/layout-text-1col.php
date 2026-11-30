<?php
$headline = get_sub_field('headline');
$body     = get_sub_field('body');
$cta      = get_sub_field('cta');
?>
<div class="row text-1col__row">
  <div class="col-lg-10 mx-auto text-1col__content">
    <?php if ($headline): ?>
      <h2 class="text-1col__headline"><?php echo esc_html($headline); ?></h2>
    <?php endif; ?>
    <?php if ($body): ?>
      <div class="rte text-1col__body">
        <?php echo wp_kses_post($body); ?>
      </div>
    <?php endif; ?>
    <?php if (is_array($cta) && !empty($cta['title'])): ?>
      <div class="text-1col__cta">
        <?php get_template_part('template-parts/flex/layout', 'cta-button', ['link' => $cta, 'embedded' => true]); ?>
      </div>
    <?php endif; ?>
  </div>
</div>