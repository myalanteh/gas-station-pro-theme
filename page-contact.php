<?php
/* Template Name: Contact Page */
get_header(); ?>
<main><section class="section"><div class="container split"><div><div class="eyebrow">Get In Touch</div><h1>Contact Us</h1><p>Use this page for phone number, address, business hours, delivery service area, and contact form shortcode.</p><ul class="ticks"><li>Phone: +1 234 567 890</li><li>Email: info@example.com</li><li>Open 24/7</li></ul></div><div class="feature-box"><h3>Contact Form</h3><p>Add your Contact Form 7, WPForms, or Elementor form shortcode here.</p><?php echo do_shortcode('[contact-form-7 id="1" title="Contact form"]'); ?></div></div></section></main>
<?php get_footer(); ?>
