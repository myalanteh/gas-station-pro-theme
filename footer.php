<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div><h3><?php bloginfo('name'); ?></h3><p><?php esc_html_e('Professional fuel station, LPG cylinder delivery, refill, exchange, and convenience store services.', 'gas-station-pro'); ?></p></div>
      <div><h4><?php esc_html_e('Services', 'gas-station-pro'); ?></h4><p>Fuel Station<br>LPG Delivery<br>Cylinder Exchange<br>Convenience Store</p></div>
      <div><h4><?php esc_html_e('Hours', 'gas-station-pro'); ?></h4><p>Monday - Sunday<br>24 Hours</p></div>
      <div><h4><?php esc_html_e('Contact', 'gas-station-pro'); ?></h4><p>Phone: +1 234 567 890<br>Email: info@example.com</p></div>
    </div>
    <div class="copyright">© <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'gas-station-pro'); ?></div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
