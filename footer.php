
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <div class="footer-content">
      <div class="footer-brand">
        <div class="footer-logo">
          <?php get_template_part( 'template-parts/components/logo' ); ?>
        </div>
        <nav class="footer-legal" aria-label="<?php esc_attr_e( 'Legal information', 'textdomaintomodify' ); ?>">
          <a href="<?php echo esc_url( home_url( '/impressum/' ) ); ?>"><?php esc_html_e( 'Impressum', 'textdomaintomodify' ); ?></a>
          <a href="<?php echo esc_url( home_url( '/datenschutz/' ) ); ?>"><?php esc_html_e( 'Datenschutz', 'textdomaintomodify' ); ?></a>
        </nav>
      </div>

      <section class="footer-contact" aria-labelledby="footer-contact-title">
        <h2 id="footer-contact-title"><?php esc_html_e( 'Contact', 'textdomaintomodify' ); ?></h2>
        <address class="footer-contact__details">
          <span><?php esc_html_e( 'Name', 'textdomaintomodify' ); ?></span>
          <span><?php esc_html_e( 'Address', 'textdomaintomodify' ); ?></span>
          <span><?php esc_html_e( 'Add on address', 'textdomaintomodify' ); ?></span>
          <span><?php esc_html_e( 'E-Mail', 'textdomaintomodify' ); ?></span>
        </address>
      </section>

      <nav class="footer-information" aria-labelledby="footer-information-title">
        <h2 id="footer-information-title"><?php esc_html_e( 'Information', 'textdomaintomodify' ); ?></h2>
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'menu-footer',
            'menu_id'        => 'menu-footer',
            'fallback_cb'    => false,
          )
        );
        ?>
      </nav>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
