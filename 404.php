<?php
/**
 * The template for displaying 404 pages (not found)
 * ModernCaveman - 404 Error Page
 */

get_header(); ?>

<main class="main-content">
  <!-- 404 Error Section -->
  <section class="error-404-section">
    <div class="container">
      <div class="error-content">
        <div class="error-icon">
          <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="60" cy="60" r="50" fill="#1a1a1a" stroke="#e5c158" stroke-width="4"/>
            <path d="M40 40L80 80M80 40L40 80" stroke="#ffffff" stroke-width="6" stroke-linecap="round"/>
          </svg>
        </div>
        
        <h1 class="error-title">404</h1>
        <h2 class="error-subtitle">Page Not Found</h2>
        
        <p class="error-description">
          The page you're looking for doesn't exist. It might have been moved, deleted, or you entered the wrong URL.
        </p>
        
        <div class="error-actions">
          <a href="<?php echo home_url(); ?>" class="btn btn-primary">Back to Home</a>
          <button onclick="history.back()" class="btn btn-secondary">Go Back</button>
        </div>
      </div>
      
      <div class="helpful-links">
        <h3>Here are some helpful links:</h3>
        
        <div class="link-groups">
          <div class="link-group">
            <h4>Main Categories</h4>
            <ul>
              <li><a href="<?php echo home_url('/masculinity/'); ?>">Masculinity & Discipline</a></li>
              <li><a href="<?php echo home_url('/faith/'); ?>">Faith & Spirituality</a></li>
              <li><a href="<?php echo home_url('/performance/'); ?>">Health & Performance</a></li>
            </ul>
          </div>
          
          <div class="link-group">
            <h4>Popular Articles</h4>
            <ul>
              <li><a href="<?php echo home_url('/masculinity/'); ?>">Building Unshakeable Discipline</a></li>
              <li><a href="<?php echo home_url('/masculinity/'); ?>">Why Porn is Killing Your Masculinity</a></li>
              <li><a href="<?php echo home_url('/faith/'); ?>">The Power of Prayer in Modern Life</a></li>
            </ul>
          </div>
          
          <div class="link-group">
            <h4>Search</h4>
            <div class="search-form-404">
              <?php get_search_form(); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
