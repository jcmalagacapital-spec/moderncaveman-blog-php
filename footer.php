  <footer class="site-footer">
    <div class="footer-content">
      <div class="footer-brand">
        <h4><?php bloginfo('name'); ?></h4>
        <p>Reclaiming Masculinity through Virtue, Discipline and Faith</p>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
    </div>
  </footer>

  <!-- Back to Top Button -->
  <a href="#" class="back-to-top" aria-label="Back to top">↑</a>

  <!-- WordPress footer -->
  <?php wp_footer(); ?>
  
  <!-- Custom JavaScript -->
  <script src="<?php echo get_template_directory_uri(); ?>/assets/js/main.js"></script>
</body>
</html>
