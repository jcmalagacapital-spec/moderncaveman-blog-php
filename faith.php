<?php
/**
 * Template Name: Faith Page
 * ModernCaveman - Faith & Spirituality Page
 */

get_header(); ?>

<main class="category-page">
  <!-- Hero Section with Manifesto -->
  <section class="category-hero">
    <div class="hero-content">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li aria-current="page">Faith</li>
        </ol>
      </nav>
      
      <h1 class="category-title">Faith & Spirituality</h1>
      
      <div class="manifesto">
        <blockquote class="manifesto-quote">
          "Faith is not the absence of doubt, but the courage to move forward despite uncertainty. 
          In a world that questions everything, we choose to believe in something greater than ourselves. 
          This is the foundation of true masculinity."
        </blockquote>
      </div>
      
      <p class="category-description">
        Spiritual growth, biblical wisdom, and the intersection of faith with modern masculinity. 
        Articles that strengthen your spiritual foundation and deepen your relationship with God.
      </p>
    </div>
  </section>

  <!-- Featured Article -->
  <section class="featured-article">
    <?php
    // Obtener el artículo destacado de la categoría Faith
    $featured_post = new WP_Query(array(
      'post_type' => 'post',
      'posts_per_page' => 1,
      'category_name' => 'faith',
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
        $read_time = get_post_meta(get_the_ID(), 'read_time', true) ?: '7 min read';
    ?>
      <article class="featured-post">
        <div class="featured-image">
          <?php if ($featured_image) : ?>
            <img src="<?php echo esc_url($featured_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
          <?php else : ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/faith-hero.jpg" alt="Cross and Bible symbolizing faith" />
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
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/faith-hero.jpg" alt="Cross and Bible symbolizing faith" />
        </div>
        <div class="featured-content">
          <span class="featured-label">Featured Article</span>
          <h2><a href="#">The Power of Prayer in Modern Life</a></h2>
          <p class="featured-excerpt">
            In our fast-paced, technology-driven world, prayer remains the most powerful tool for 
            spiritual growth and inner peace. Discover how to integrate prayer into your daily routine 
            and strengthen your relationship with God.
          </p>
          <div class="featured-meta">
            <time datetime="2025-01-18">January 18, 2025</time>
            <span class="read-time">7 min read</span>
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
      // Obtener artículos de la categoría Faith
      $faith_posts = new WP_Query(array(
        'post_type' => 'post',
        'posts_per_page' => 6,
        'category_name' => 'faith',
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
      ));
      
      if ($faith_posts->have_posts()) :
        while ($faith_posts->have_posts()) : $faith_posts->the_post();
          $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium');
          $read_time = get_post_meta(get_the_ID(), 'read_time', true) ?: '6 min read';
          $tags = get_the_tags();
      ?>
        <article class="article-card">
          <div class="article-thumbnail">
            <?php if ($thumbnail) : ?>
              <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
            <?php else : ?>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/faith-thumb.jpg" alt="Faith and spirituality" />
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
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/faith-thumb.jpg" alt="Faith and spirituality" />
          </div>
          <div class="article-content">
            <div class="article-meta">
              <time datetime="2025-01-12">January 12, 2025</time>
              <span class="read-time">6 min read</span>
            </div>
            <h3><a href="#">Finding God in the Digital Age</a></h3>
            <p class="article-excerpt">
              How to maintain your spiritual connection in a world dominated by screens and distractions. 
              Practical strategies for deepening your faith while embracing modern technology.
            </p>
            <div class="article-tags">
              <span class="tag">Faith</span>
              <span class="tag">Technology</span>
              <span class="tag">Spirituality</span>
            </div>
          </div>
        </article>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
