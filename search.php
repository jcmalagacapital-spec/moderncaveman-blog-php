<?php
/**
 * The template for displaying search results
 * ModernCaveman - Search Results Template
 */

get_header(); ?>

<main class="search-page">
  <!-- Search Header -->
  <section class="search-hero">
    <div class="hero-content">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li aria-current="page">Search Results</li>
        </ol>
      </nav>
      
      <header class="search-header">
        <h1 class="search-title">
          <?php printf(__('Search Results for: %s', 'moderncaveman'), '<span>' . get_search_query() . '</span>'); ?>
        </h1>
        
        <div class="search-form-large">
          <?php get_search_form(); ?>
        </div>
        
        <?php if (have_posts()) : ?>
          <p class="search-results-count">
            <?php
            global $wp_query;
            printf(
              _n(
                'Found %d result',
                'Found %d results',
                $wp_query->found_posts,
                'moderncaveman'
              ),
              $wp_query->found_posts
            );
            ?>
          </p>
        <?php endif; ?>
      </header>
    </div>
  </section>

  <!-- Search Results -->
  <section class="search-content">
    <div class="container">
      <?php if (have_posts()) : ?>
        <div class="posts-grid">
          <?php
          while (have_posts()) : the_post();
            $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'moderncaveman-thumb');
            $read_time = get_post_meta(get_the_ID(), 'read_time', true) ?: '5 min read';
            $categories = get_the_category();
            $category_name = !empty($categories) ? $categories[0]->name : 'Uncategorized';
            
            // Highlight search terms in title and excerpt
            $title = get_the_title();
            $excerpt = get_the_excerpt();
            $search_query = get_search_query();
            
            if ($search_query) {
              $title = preg_replace('/(' . preg_quote($search_query, '/') . ')/i', '<mark>$1</mark>', $title);
              $excerpt = preg_replace('/(' . preg_quote($search_query, '/') . ')/i', '<mark>$1</mark>', $excerpt);
            }
          ?>
            <article class="post-card search-result">
              <div class="post-meta">
                <span class="post-category"><?php echo esc_html($category_name); ?></span>
                <span class="post-date"><?php echo get_the_date('M j, Y'); ?></span>
                <span class="post-type"><?php echo get_post_type() === 'post' ? 'Article' : ucfirst(get_post_type()); ?></span>
              </div>
              
              <?php if ($thumbnail) : ?>
                <div class="post-thumbnail">
                  <a href="<?php the_permalink(); ?>">
                    <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
                  </a>
                </div>
              <?php endif; ?>
              
              <h3 class="post-title">
                <a href="<?php the_permalink(); ?>"><?php echo $title; ?></a>
              </h3>
              
              <p class="post-excerpt">
                <?php echo wp_trim_words($excerpt, 30, '...'); ?>
              </p>
              
              <div class="search-highlight">
                <small>
                  <?php
                  $content = get_the_content();
                  $search_pos = stripos($content, $search_query);
                  if ($search_pos !== false) {
                    $start = max(0, $search_pos - 50);
                    $length = strlen($search_query) + 100;
                    $highlight = substr($content, $start, $length);
                    $highlight = preg_replace('/(' . preg_quote($search_query, '/') . ')/i', '<mark>$1</mark>', $highlight);
                    echo '...' . $highlight . '...';
                  }
                  ?>
                </small>
              </div>
              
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
            'screen_reader_text' => __('Search results navigation', 'moderncaveman'),
          ));
          ?>
        </div>
        
      <?php else : ?>
        <!-- No search results -->
        <div class="no-search-results">
          <div class="no-results-icon">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8"></circle>
              <path d="m21 21-4.35-4.35"></path>
            </svg>
          </div>
          
          <h2><?php _e('No results found', 'moderncaveman'); ?></h2>
          <p>
            <?php printf(
              __('Sorry, but nothing matched your search terms "%s". Please try again with different keywords.', 'moderncaveman'),
              '<strong>' . get_search_query() . '</strong>'
            ); ?>
          </p>
          
          <div class="search-suggestions">
            <h3><?php _e('Search Suggestions:', 'moderncaveman'); ?></h3>
            <ul>
              <li><?php _e('Make sure all words are spelled correctly', 'moderncaveman'); ?></li>
              <li><?php _e('Try different keywords', 'moderncaveman'); ?></li>
              <li><?php _e('Try more general keywords', 'moderncaveman'); ?></li>
              <li><?php _e('Try fewer keywords', 'moderncaveman'); ?></li>
            </ul>
          </div>
          
          <div class="search-actions">
            <div class="search-form-retry">
              <?php get_search_form(); ?>
            </div>
            
            <div class="back-home">
              <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                <?php _e('Back to Home', 'moderncaveman'); ?>
              </a>
            </div>
            
            <div class="popular-topics">
              <h4><?php _e('Popular Topics:', 'moderncaveman'); ?></h4>
              <div class="topic-tags">
                <a href="<?php echo esc_url(home_url('/?s=masculinity')); ?>" class="tag">Masculinity</a>
                <a href="<?php echo esc_url(home_url('/?s=discipline')); ?>" class="tag">Discipline</a>
                <a href="<?php echo esc_url(home_url('/?s=faith')); ?>" class="tag">Faith</a>
                <a href="<?php echo esc_url(home_url('/?s=performance')); ?>" class="tag">Performance</a>
                <a href="<?php echo esc_url(home_url('/?s=health')); ?>" class="tag">Health</a>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
