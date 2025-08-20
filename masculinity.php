<?php
/**
 * Template Name: Masculinity Page
 * ModernCaveman - Masculinity & Discipline Page
 */

get_header(); ?>

<main class="category-page">
  <!-- Hero Section with Manifesto -->
  <section class="category-hero">
    <div class="hero-content">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li aria-current="page">Masculinity</li>
        </ol>
      </nav>
      
      <h1 class="category-title">Masculinity & Discipline</h1>
      
      <div class="manifesto">
        <blockquote class="manifesto-quote">
          "In a world that celebrates weakness, we choose strength. In an age of instant gratification, 
          we embrace discipline. In a culture that diminishes purpose, we forge legacy. 
          This is the path of the Modern Caveman."
        </blockquote>
      </div>
      
      <p class="category-description">
        Red pill topics, pornography detox, purpose and the fight against modern softness. 
        Articles that challenge you to become the man you're meant to be.
      </p>
    </div>
  </section>

  <!-- Featured Article -->
  <section class="featured-article">
    <?php
    // Obtener el artículo destacado de la categoría Masculinity
    $featured_post = new WP_Query(array(
      'post_type' => 'post',
      'posts_per_page' => 1,
      'category_name' => 'masculinity',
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
        $read_time = get_post_meta(get_the_ID(), 'read_time', true) ?: '8 min read';
    ?>
      <article class="featured-post">
        <div class="featured-image">
          <?php if ($featured_image) : ?>
            <img src="<?php echo esc_url($featured_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
          <?php else : ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/porn-masculinity-hero.jpg" alt="Man looking at sunset, symbolizing reclaiming masculinity" />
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
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/porn-masculinity-hero.jpg" alt="Man looking at sunset, symbolizing reclaiming masculinity" />
        </div>
        <div class="featured-content">
          <span class="featured-label">Featured Article</span>
          <h2><a href="#">Why Porn is Killing Your Masculinity</a></h2>
          <p class="featured-excerpt">
            In today's digital age, pornography has become the silent killer of authentic masculinity. 
            This isn't about moral judgment—it's about understanding how this addiction destroys the 
            very essence of what makes a man strong, disciplined and purposeful.
          </p>
          <div class="featured-meta">
            <time datetime="2025-01-15">January 15, 2025</time>
            <span class="read-time">8 min read</span>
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
      // Obtener artículos de la categoría Masculinity
      $masculinity_posts = new WP_Query(array(
        'post_type' => 'post',
        'posts_per_page' => 6,
        'category_name' => 'masculinity',
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
      ));
      
      if ($masculinity_posts->have_posts()) :
        while ($masculinity_posts->have_posts()) : $masculinity_posts->the_post();
          $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium');
          $read_time = get_post_meta(get_the_ID(), 'read_time', true) ?: '6 min read';
          $tags = get_the_tags();
      ?>
        <article class="article-card">
          <div class="article-thumbnail">
            <?php if ($thumbnail) : ?>
              <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
            <?php else : ?>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/society-weakens-men-thumb.jpg" alt="Modern society weakening men" />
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
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/society-weakens-men-thumb.jpg" alt="Modern society weakening men" />
          </div>
          <div class="article-content">
            <div class="article-meta">
              <time datetime="2025-01-10">January 10, 2025</time>
              <span class="read-time">6 min read</span>
            </div>
            <h3><a href="#">How Modern Society Weakens Men</a></h3>
            <p class="article-excerpt">
              The systematic destruction of masculine virtues in contemporary culture. 
              From education to media, discover how society is designed to create weak, 
              dependent men instead of strong, independent leaders.
            </p>
            <div class="article-tags">
              <span class="tag">Society</span>
              <span class="tag">Masculinity</span>
              <span class="tag">Culture</span>
            </div>
          </div>
        </article>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
