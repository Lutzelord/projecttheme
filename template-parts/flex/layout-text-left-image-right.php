<?php
$headline = get_sub_field('headline');
$text     = get_sub_field('text');
$image_id = get_sub_field('image');
$is_puntigam_page = is_page('flea-market-puntigam') || is_page('Flea Market Puntigam');
$is_center_west_page = is_page('flea-market-center-west') || is_page('Flea Market Center West');
$is_wienerstrasse_page = is_page('flea-market-wienerstrasse')
  || is_page('flea-market-interspar-wienerstrasse')
  || is_page('Flea Market Wienerstraße')
  || is_page('Flea market Interspar - Wienerstraße');
$is_lendwirbel_page = is_page('flea-market-flair-at-lendwirbel')
  || is_page('flohmarkt-flair-at-lendwirbel')
  || is_page('Flea Market Flair at Lendwirbel')
  || is_page('Flohmarkt-Flair at Lendwirbel');
$is_kinderflohmarkt_page = is_page('kinderflohmarkt')
  || is_page('flea-market-kinderflohmarkt')
  || is_page('Kinderflohmarkt')
  || is_page('Flea Market Kinderflohmarkt');
$is_mega_flea_market_page = is_page('mega-flea-market')
  || is_page('Mega Flea Market');
$show_market_links = $is_puntigam_page || $is_center_west_page || $is_wienerstrasse_page || $is_lendwirbel_page || $is_kinderflohmarkt_page || $is_mega_flea_market_page;
$quick_links = [];

if ($show_market_links) {
  foreach ([
    [
      'link' => get_sub_field('button_for_calendar'),
      'label' => 'Calendar',
    ],
    [
      'link' => get_sub_field('button_for_contacts'),
      'label' => 'Contacts',
    ],
  ] as $quick_link) {
    if (is_array($quick_link['link']) && !empty($quick_link['link']['url'])) {
      $quick_links[] = $quick_link;
    }
  }
}
?>
<div class="row align-items-center g-5">
  <div class="col-md-6">
    <?php if ($headline): ?>
      <h2<?php if ($is_puntigam_page): ?> class="puntigam-headline"<?php elseif ($is_center_west_page): ?> class="center-west-headline"<?php elseif ($is_wienerstrasse_page): ?> class="wienerstrasse-headline"<?php elseif ($is_lendwirbel_page): ?> class="lendwirbel-headline"<?php elseif ($is_kinderflohmarkt_page): ?> class="kinderflohmarkt-headline"<?php elseif ($is_mega_flea_market_page): ?> class="mega-flea-market-headline"<?php endif; ?>><?php echo esc_html($headline); ?></h2>
    <?php endif; ?>
    <?php if ($text): ?><div class="rte"><?php echo wp_kses_post($text); ?></div><?php endif; ?>
    <?php if ($quick_links): ?>
      <div class="market-link-buttons">
        <?php foreach ($quick_links as $quick_link): ?>
          <?php
          $link = $quick_link['link'];
          $title = !empty($link['title']) ? $link['title'] : $quick_link['label'];
          $target = !empty($link['target']) ? $link['target'] : '_self';
          $rel = $target === '_blank' ? 'noopener noreferrer' : '';
          ?>
          <a class="intro-cta cta-button market-link-button"
             href="<?php echo esc_url($link['url']); ?>"
             target="<?php echo esc_attr($target); ?>"
             rel="<?php echo esc_attr($rel); ?>">
            <span><?php echo esc_html($title); ?></span>
            <span class="intro-cta-icon" aria-hidden="true">
              <?php get_template_part('template-parts/components/icon-arrow-up-right'); ?>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <div class="col-md-6">
    <?php echo wp_get_attachment_image($image_id, 'large', false, ['class' => 'img-fluid rounded']); ?>
  </div>
</div>