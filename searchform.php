<?php
/**
 * Custom search form for ModernCaveman theme
 */

$search_query = get_search_query();
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
  <div class="search-input-group">
    <input 
      type="search" 
      class="search-field" 
      placeholder="<?php echo esc_attr_x('Search for articles...', 'placeholder', 'moderncaveman'); ?>" 
      value="<?php echo esc_attr($search_query); ?>" 
      name="s" 
      required
    />
    <button type="submit" class="search-submit" aria-label="<?php echo esc_attr_x('Search', 'submit button', 'moderncaveman'); ?>">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="11" cy="11" r="8"></circle>
        <path d="m21 21-4.35-4.35"></path>
      </svg>
    </button>
  </div>
  
  <div class="search-options">
    <label class="search-option">
      <input type="checkbox" name="search_categories[]" value="masculinity" <?php checked(in_array('masculinity', (array) $_GET['search_categories'] ?? [])); ?> />
      <span>Masculinity</span>
    </label>
    <label class="search-option">
      <input type="checkbox" name="search_categories[]" value="faith" <?php checked(in_array('faith', (array) $_GET['search_categories'] ?? [])); ?> />
      <span>Faith</span>
    </label>
    <label class="search-option">
      <input type="checkbox" name="search_categories[]" value="performance" <?php checked(in_array('performance', (array) $_GET['search_categories'] ?? [])); ?> />
      <span>Performance</span>
    </label>
  </div>
</form>
