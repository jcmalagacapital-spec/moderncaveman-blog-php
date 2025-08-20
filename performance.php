<?php
/**
 * Template Name: Performance Page
 * ModernCaveman - Health & Performance Page
 */

get_header(); ?>

<main class="category-page">
  <!-- Hero Section with Manifesto -->
  <section class="category-hero">
    <div class="hero-content">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li aria-current="page">Performance</li>
        </ol>
      </nav>
      
      <h1 class="category-title">Health & Performance</h1>
      
      <div class="manifesto">
        <blockquote class="manifesto-quote">
          "Your body is the temple of your soul and the vehicle of your purpose. 
          In a world that promotes comfort and convenience, we choose challenge and growth. 
          This is the path to peak performance and lasting health."
        </blockquote>
      </div>
      
      <p class="category-description">
        Physical fitness, mental clarity, and optimal performance strategies. 
        Articles that help you build strength, endurance, and the mental fortitude to excel in every area of life.
      </p>
    </div>
  </section>

  <!-- Featured Article -->
  <section class="featured-article">
    <?php
    // Obtener el artículo destacado de la categoría Performance
    $featured_post = new WP_Query(array(
      'post_type' => 'post',
      'posts_per_page' => 1,
      'category_name' => 'performance',
      'meta_query' => array(
        array(
          'key' => 'featured_post',
          'value' => '1',
          'compare' => '='
        )
      )
    ));
    
    if ($featured_post->have_posts()) :
      while ($featured_post->have_posts()) : $featured_post->the_post();
        $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
        $read_time = get_post_meta(get_the_ID(), 'read_time', true) ?: '9 min read';
    ?>
      <article class="featured-post">
        <div class="featured-image">
          <?php if ($featured_image) : ?>
            <img src="<?php echo esc_url($featured_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
          <?php else : ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/performance-hero.jpg" alt="Athlete training for peak performance" />
          <?php endif; ?>
        </div>
        <div class="featured-content">
          <span class="featured-label">Featured Article</span>
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <p class="featured-excerpt">
            <?php echo wp_trim_words(get_the_excerpt(), 40, '...'); ?>
          </p>
          <div class="featured-meta">
            <time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('F j, Y'); ?></time>
            <span class="read-time"><?php echo esc_html($read_time); ?></span>
          </div>
        </div>
      </article>
    <?php
      endwhile;
      wp_reset_postdata();
    else :
      // Fallback si no hay artículo destacado
    ?>
      <article class="featured-post">
        <div class="featured-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/performance-hero.jpg" alt="Athlete training for peak performance" />
        </div>
        <div class="featured-content">
          <span class="featured-label">Featured Article</span>
          <h2><a href="#">Building Unshakeable Discipline</a></h2>
          <p class="featured-excerpt">
            Master the art of self-control and build the unshakeable discipline that will transform 
            every aspect of your life. From morning routines to workout consistency, discover the 
            strategies that separate the exceptional from the average.
          </p>
          <div class="featured-meta">
            <time datetime="2025-01-20">January 20, 2025</time>
            <span class="read-time">9 min read</span>
          </div>
        </div>
      </article>
    <?php endif; ?>
  </section>

  <!-- Article Grid -->
  <section class="articles-grid">
    <h2 class="section-title">Latest Articles</h2>
    
    <div class="articles-container">
      <?php
      // Obtener artículos de la categoría Performance
      $performance_posts = new WP_Query(array(
        'post_type' => 'post',
        'posts_per_page' => 6,
        'category_name' => 'performance',
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
      ));
      
      if ($performance_posts->have_posts()) :
        while ($performance_posts->have_posts()) : $performance_posts->the_post();
          $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium');
          $read_time = get_post_meta(get_the_ID(), 'read_time', true) ?: '6 min read';
          $tags = get_the_tags();
      ?>
        <article class="article-card">
          <div class="article-thumbnail">
            <?php if ($thumbnail) : ?>
              <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
            <?php else : ?>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/performance-thumb.jpg" alt="Health and fitness" />
            <?php endif; ?>
          </div>
          <div class="article-content">
            <div class="article-meta">
              <time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('M j, Y'); ?></time>
              <span class="read-time"><?php echo esc_html($read_time); ?></span>
            </div>
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p class="article-excerpt">
              <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
            </p>
            <?php if ($tags) : ?>
              <div class="article-tags">
                <?php foreach ($tags as $tag) : ?>
                  <span class="tag"><?php echo esc_html($tag->name); ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php
        endwhile;
        wp_reset_postdata();
      else :
        // Fallback content
      ?>
        <article class="article-card">
          <div class="article-thumbnail">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/performance-thumb.jpg" alt="Health and fitness" />
          </div>
          <div class="article-content">
            <div class="article-meta">
              <time datetime="2025-01-14">January 14, 2025</time>
              <span class="read-time">6 min read</span>
            </div>
            <h3><a href="#">The Science of Morning Routines</a></h3>
            <p class="article-excerpt">
              How successful people structure their mornings for maximum productivity and energy. 
              Discover the science behind morning routines and create your own winning formula.
            </p>
            <div class="article-tags">
              <span class="tag">Productivity</span>
              <span class="tag">Health</span>
              <span class="tag">Routines</span>
            </div>
          </div>
        </article>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
