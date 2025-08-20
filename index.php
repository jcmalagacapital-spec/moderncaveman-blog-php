<?php
/**
 * ModernCaveman - Main Page
 * Converted to PHP for WordPress compatibility
 * Maintains original design and functionality
 */

// WordPress header
get_header(); ?>

<main class="hero-section">
  <div class="hero-content">
    <h1 class="hero-title">Become the man you're meant to be</h1>
    <div class="hero-verse">
      <p class="verse-text">"Be watchful, stand firm in the faith, act like men, be strong."</p>
      <p class="verse-reference">1 CORINTHIANS 16:13</p>
    </div>
  </div>
</main>

<!-- Sección de últimos artículos del blog -->
<section class="latest-posts-section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Latest Insights</h2>
      <p class="section-subtitle">Discover the latest wisdom on masculinity, discipline, and personal growth</p>
    </div>
    
    <div class="posts-grid">
      <?php
      // WordPress query para obtener los últimos posts
      $latest_posts = new WP_Query(array(
        'post_type' => 'post',
        'posts_per_page' => 3,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
      ));
      
      if ($latest_posts->have_posts()) :
        while ($latest_posts->have_posts()) : $latest_posts->the_post();
          $category = get_the_category();
          $category_name = !empty($category) ? $category[0]->name : 'Uncategorized';
          $read_time = get_post_meta(get_the_ID(), 'read_time', true) ?: '5 min read';
      ?>
        <article class="post-card">
          <div class="post-meta">
            <span class="post-category"><?php echo esc_html($category_name); ?></span>
            <span class="post-date"><?php echo get_the_date('M j, Y'); ?></span>
          </div>
          <h3 class="post-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </h3>
          <p class="post-excerpt">
            <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
          </p>
          <div class="post-footer">
            <span class="read-time"><?php echo esc_html($read_time); ?></span>
            <a href="<?php the_permalink(); ?>" class="read-more">Read More →</a>
          </div>
        </article>
      <?php
        endwhile;
        wp_reset_postdata();
      else :
        // Fallback content si no hay posts
      ?>
        <article class="post-card">
          <div class="post-meta">
            <span class="post-category">Performance</span>
            <span class="post-date">Jan 20, 2025</span>
          </div>
          <h3 class="post-title">
            <a href="#">Building Unshakeable Discipline</a>
          </h3>
          <p class="post-excerpt">
            Master the art of self-control and build the unshakeable discipline that will transform every aspect of your life.
          </p>
          <div class="post-footer">
            <span class="read-time">5 min read</span>
            <a href="#" class="read-more">Read More →</a>
          </div>
        </article>
        
        <article class="post-card">
          <div class="post-meta">
            <span class="post-category">Masculinity</span>
            <span class="post-date">Jan 15, 2025</span>
          </div>
          <h3 class="post-title">
            <a href="#">Why Porn is Killing Your Masculinity</a>
          </h3>
          <p class="post-excerpt">
            The hidden dangers of pornography and how it's silently destroying your masculine energy, focus, and drive.
          </p>
          <div class="post-footer">
            <span class="read-time">4 min read</span>
            <a href="#" class="read-more">Read More →</a>
          </div>
        </article>
        
        <article class="post-card coming-soon">
          <div class="post-meta">
            <span class="post-category">Coming Soon</span>
            <span class="post-date">Next Week</span>
          </div>
          <h3 class="post-title">The Art of Mindful Leadership</h3>
          <p class="post-excerpt">
            Learn how to lead with purpose, inspire others, and create lasting impact in your personal and professional life.
          </p>
          <div class="post-footer">
            <span class="read-time">6 min read</span>
            <span class="coming-soon-badge">Coming Soon</span>
          </div>
        </article>
      <?php endif; ?>
    </div>
    
    <div class="section-footer">
      <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="btn btn-outline">View All Articles</a>
    </div>
  </div>
</section>

<?php
// WordPress footer
get_footer(); ?>
