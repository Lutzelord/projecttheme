<?php
$is_contact_page = is_page('contact')
  || is_page('Contact')
  || is_single('contact')
  || is_single('Contact');

$left = get_sub_field('left');
$right = get_sub_field('right');

if ($is_contact_page) {
  $picture_bank = get_sub_field('picture_bank');
  $picture_id = is_array($picture_bank) ? ($picture_bank['ID'] ?? 0) : $picture_bank;
  $headline = get_sub_field('headline') ?: 'Contacts';
  $links = [];

  foreach ([
    [
      'link' => get_sub_field('homepage'),
      'label' => 'Homepage',
    ],
    [
      'link' => get_sub_field('contacts'),
      'label' => 'Contacts',
    ],
  ] as $item) {
    if (is_array($item['link']) && !empty($item['link']['url'])) {
      $links[] = $item;
    }
  }
  ?>
  <div class="contact-page">
    <?php if ($picture_id): ?>
      <?php echo wp_get_attachment_image($picture_id, 'large', false, ['class' => 'contact-page__picture']); ?>
    <?php endif; ?>

    <h1 class="contact-page__headline"><?php echo esc_html($headline); ?></h1>

    <?php if ($left || $right || $links): ?>
      <div class="contact-page__details">
        <div class="contact-page__details-inner">
          <?php if ($left || $right): ?>
            <div class="contact-page__columns">
              <?php if ($left): ?>
                <div class="contact-page__text rte"><?php echo wp_kses_post($left); ?></div>
              <?php endif; ?>
              <?php if ($right): ?>
                <div class="contact-page__text rte"><?php echo wp_kses_post($right); ?></div>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?php if ($links): ?>
            <nav class="market-link-buttons contact-page__links" aria-label="Contact page links">
              <?php foreach ($links as $item): ?>
                <?php
                $link = $item['link'];
                $label = !empty($link['title']) ? $link['title'] : $item['label'];
                $target = !empty($link['target']) ? $link['target'] : '_self';
                $rel = $target === '_blank' ? 'noopener noreferrer' : '';
                ?>
                <a class="intro-cta cta-button market-link-button"
                   href="<?php echo esc_url($link['url']); ?>"
                   target="<?php echo esc_attr($target); ?>"
                   rel="<?php echo esc_attr($rel); ?>">
                  <span><?php echo esc_html($label); ?></span>
                  <span class="intro-cta-icon" aria-hidden="true">
                    <?php get_template_part('template-parts/components/icon-arrow-up-right'); ?>
                  </span>
                </a>
              <?php endforeach; ?>
            </nav>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
  <?php
  return;
}

?>
<div class="row g-5">
  <div class="col-md-6">
    <?php echo wp_kses_post($left); ?>
  </div>
  <div class="col-md-6">
    <?php echo wp_kses_post($right); ?>
  </div>
</div>