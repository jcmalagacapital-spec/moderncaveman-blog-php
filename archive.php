<?php
/**
 * The template for displaying archive pages
 * ModernCaveman - Archive Template
 */

get_header(); ?>

<main class="archive-page">
  <!-- Archive Header -->
  <section class="archive-hero">
    <div class="hero-content">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li aria-current="page">
            <?php
            if (is_category()) {
              single_cat_title();
            } elseif (is_tag()) {
              single_tag_title();
            } elseif (is_author()) {
              the_author();
            } elseif (is_date()) {
              echo get_the_date();
            } else {
              _e('Archive', 'moderncaveman');
            }
            ?>
          </li>
        </ol>
      </nav>
      
      <header class="archive-header">
        <?php if (is_category()) : ?>
          <h1 class="archive-title"><?php single_cat_title(); ?></h1>
          <?php if (category_description()) : ?>
            <div class="archive-description">
              <?php echo category_description(); ?>
            </div>
          <?php endif; ?>
        <?php elseif (is_tag()) : ?>
          <h1 class="archive-title"><?php single_tag_title(); ?></h1>
          <?php if (tag_description()) : ?>
            <div class="archive-description">
              <?php echo tag_description(); ?>
            </div>
          <?php endif; ?>
        <?php elseif (is_author()) : ?>
          <h1 class="archive-title"><?php the_author(); ?></h1>
          <?php if (get_the_author_meta('description')) : ?>
            <div class="archive-description">
              <?php echo get_the_author_meta('description'); ?>
            </div>
          <?php endif; ?>
        <?php elseif (is_date()) : ?>
          <h1 class="archive-title">
            <?php
            if (is_year()) {
              echo get_the_date('Y');
            } elseif (is_month()) {
              echo get_the_date('F Y');
            } elseif (is_day()) {
              echo get_the_date('F j, Y');
            }
            ?>
          </h1>
        <?php else : ?>
          <h1 class="archive-title"><?php _e('Archive', 'moderncaveman'); ?></h1>
        <?php endif; ?>
      </header>
    </div>
  </section>

  <!-- Archive Content -->
  <section class="archive-content">
    <div class="container">
      <?php if (have_posts()) : ?>
        <div class="posts-grid">
          <?php
          while (have_posts()) : the_post();
            $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'moderncaveman-thumb');
            $read_time = get_post_meta(get_the_ID(), 'read_time', true) ?: '5 min read';
            $categories = get_the_category();
            $category_name = !empty($categories) ? $categories[0]->name : 'Uncategorized';
          ?>
            <article class="post-card">
              <div class="post-meta">
                <span class="post-category"><?php echo esc_html($category_name); ?></span>
                <span class="post-date"><?php echo get_the_date('M j, Y'); ?></span>
              </div>
              
              <?php if ($thumbnail) : ?>
                <div class="post-thumbnail">
                  <a href="<?php the_permalink(); ?>">
                    <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
                  </a>
                </div>
              <?php endif; ?>
              
              <h3 class="post-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h3>
              
              <p class="post-excerpt">
                <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
              </p>
              
              <div class="post-footer">
                <span class="read-time"><?php echo esc_html($read_time); ?></span>
                <a href="<?php the_permalink(); ?>" class="read-more">Read More →</a>
              </div>
            </article>
          <?php endwhile; ?>
        </div>
        
        <!-- Pagination -->
        <div class="pagination">
          <?php
          the_posts_pagination(array(
            'mid_size' => 2,
            'prev_text' => __('← Previous', 'moderncaveman'),
            'next_text' => __('Next →', 'moderncaveman'),
            'screen_reader_text' => __('Posts navigation', 'moderncaveman'),
          ));
          ?>
        </div>
        
      <?php else : ?>
        <!-- No posts found -->
        <div class="no-posts">
          <h2><?php _e('No posts found', 'moderncaveman'); ?></h2>
          <p><?php _e('It looks like nothing was found at this location. Maybe try a search?', 'moderncaveman'); ?></p>
          
          <div class="search-form">
            <?php get_search_form(); ?>
          </div>
          
          <div class="back-home">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
              <?php _e('Back to Home', 'moderncaveman'); ?>
            </a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
