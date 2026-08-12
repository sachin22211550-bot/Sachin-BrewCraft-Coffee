<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
          <span class="brand-mark" aria-hidden="true">☕</span>
          <span>BrewCraft Coffee</span>
        </a>
        <p><?php esc_html_e('Freshly roasted coffee, handcrafted with care and served with a warm café experience.','brewcraft-coffee'); ?></p>
      </div>
      <div>
        <h2 class="screen-reader-text"><?php esc_html_e('Contact details','brewcraft-coffee'); ?></h2>
        <p><strong><?php esc_html_e('Visit us','brewcraft-coffee'); ?></strong><br>
        <?php echo esc_html(brewcraft_business('address')); ?></p>
      </div>
      <div>
        <p><strong><?php esc_html_e('Contact','brewcraft-coffee'); ?></strong><br>
        <a href="tel:<?php echo esc_attr(preg_replace('/\D+/','',brewcraft_business('phone'))); ?>"><?php echo esc_html(brewcraft_business('phone')); ?></a><br>
        <a href="mailto:<?php echo esc_attr(brewcraft_business('email')); ?>"><?php echo esc_html(brewcraft_business('email')); ?></a></p>
      </div>
    </div>
    <div class="footer-bottom">© <?php echo esc_html(date_i18n('Y')); ?> BrewCraft Coffee. <?php esc_html_e('All rights reserved.','brewcraft-coffee'); ?></div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
