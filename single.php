<?php
/**
 * The template for displaying single posts
 * ModernCaveman - Single Post Template
 */

get_header(); ?>

<main class="single-post">
  <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <!-- Hero Section -->
    <section class="post-hero">
      <div class="hero-content">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <ol>
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
            <?php
            $categories = get_the_category();
            if ($categories) :
              $category = $categories[0];
            ?>
              <li><a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"><?php echo esc_html($category->name); ?></a></li>
            <?php endif; ?>
            <li aria-current="page"><?php the_title(); ?></li>
          </ol>
        </nav>
        
        <header class="post-header">
          <div class="post-meta">
            <?php if ($categories) : ?>
              <span class="post-category"><?php echo esc_html($category->name); ?></span>
            <?php endif; ?>
            <time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('F j, Y'); ?></time>
            <?php
            $read_time = get_post_meta(get_the_ID(), 'read_time', true);
            if ($read_time) :
            ?>
              <span class="read-time"><?php echo esc_html($read_time); ?></span>
            <?php endif; ?>
          </div>
          
          <h1 class="post-title"><?php the_title(); ?></h1>
          
          <?php if (has_excerpt()) : ?>
            <div class="post-excerpt">
              <?php the_excerpt(); ?>
            </div>
          <?php endif; ?>
        </header>
      </div>
    </section>

    <!-- Featured Image -->
    <?php if (has_post_thumbnail()) : ?>
      <section class="post-featured-image">
        <div class="image-container">
          <?php the_post_thumbnail('moderncaveman-hero', array('class' => 'featured-image')); ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Post Content -->
    <section class="post-content">
      <div class="content-container">
        <div class="post-body">
          <?php the_content(); ?>
          
          <?php
          wp_link_pages(array(
            'before' => '<div class="page-links">' . __('Pages:', 'moderncaveman'),
            'after'  => '</div>',
          ));
          ?>
        </div>
        
        <!-- Post Footer -->
        <footer class="post-footer">
          <?php
          $tags = get_the_tags();
          if ($tags) :
          ?>
            <div class="post-tags">
              <h4>Tags:</h4>
              <div class="tags-list">
                <?php foreach ($tags as $tag) : ?>
                  <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="tag"><?php echo esc_html($tag->name); ?></a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
          
          <!-- Author Info -->
          <div class="post-author">
            <h4>About the Author</h4>
            <div class="author-info">
              <div class="author-avatar">
                <?php echo get_avatar(get_the_author_meta('ID'), 60); ?>
              </div>
              <div class="author-details">
                <h5><?php the_author(); ?></h5>
                <p><?php echo esc_html(get_the_author_meta('description')); ?></p>
              </div>
            </div>
          </div>
        </footer>
      </div>
    </section>

    <!-- Related Posts -->
    <section class="related-posts">
      <div class="container">
        <h2 class="section-title">Related Articles</h2>
        
        <div class="posts-grid">
          <?php
          $related_posts = new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => 3,
            'post__not_in' => array(get_the_ID()),
            'category__in' => wp_get_post_categories(get_the_ID()),
            'orderby' => 'rand',
            'post_status' => 'publish'
          ));
          
          if ($related_posts->have_posts()) :
            while ($related_posts->have_posts()) : $related_posts->the_post();
              $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'moderncaveman-thumb');
              $read_time = get_post_meta(get_the_ID(), 'read_time', true) ?: '5 min read';
          ?>
            <article class="post-card">
              <div class="post-meta">
                <?php
                $post_categories = get_the_category();
                if ($post_categories) :
                ?>
                  <span class="post-category"><?php echo esc_html($post_categories[0]->name); ?></span>
                <?php endif; ?>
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
            // Fallback content
          ?>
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
          <?php endif; ?>
        </div>
      </div>
    </section>
  </article>
</main>

<?php get_footer(); ?>
