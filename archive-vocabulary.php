<?php /* Template Name: vocablulary Page */ get_header(); ?>

<?php
/**
 * Vocabulary Homepage Template
 */

// Get Word of the Day
$word_of_day = get_posts([
    'post_type' => 'vocabulary',
    'posts_per_page' => 100,
    'orderby' => 'rand',
    'date_query' => [
        [
            'year' => date('Y'),
            'month' => date('m'),
            'day' => date('d'),
        ],
    ],
]);

if (empty($word_of_day)) {
    $word_of_day = get_posts([
        'post_type' => 'vocabulary',
        'posts_per_page' => 1,
        'orderby' => 'rand',
    ]);
}

$word_of_day = !empty($word_of_day) ? $word_of_day[0] : null;

// Get Featured Words
$featured_words = get_posts([
    'post_type' => 'vocabulary',
    'posts_per_page' => 8,
    'orderby' => 'rand',
]);

// Get Categories
$categories = get_terms([
    'taxonomy' => 'vocab_category',
    'hide_empty' => true,
    'number' => 100,
]);

// Get icon classes for categories
$category_icons = ['fas fa-briefcase', 'fas fa-comments', 'fas fa-smile-beam', 'fas fa-utensils', 'fas fa-crown', 'fas fa-user-astronaut', 'fas fa-brain', 'fas fa-heart', 'fas fa-laptop-code', 'fas fa-plane-departure'];
?>


<main class="vocab-main-container">
    <section class="vocab-top-section">
        <div class="vocab-top-left">
            <?php if ($word_of_day): ?>
            <section class="vocab-word-of-day-section">
                <h2 class="vocab-word-of-day-title">
                    <i class="fas fa-star"></i> Word of the Day
                </h2>

                <div class="vocab-word-display">
                    <!-- Left Side -->
                    <div class="vocab-left">
                        <div class="vocab-word-header">
                            <div class="vocab-word-main"><?php echo esc_html($word_of_day->post_title); ?></div>
                            <?php
                            $pos = get_post_meta($word_of_day->ID, 'part_of_speech', true);

                            if ($pos) {

                                // Normalize into an array
                                $pos_items = is_array($pos) ? $pos : [$pos];

                                // Capitalize each item
                                $pos_items = array_map('ucfirst', $pos_items);

                                // Join with commas and output
                                ?>
                            <span class="vocab-word-type">
                                <?php echo esc_html(implode(', ', $pos_items)); ?>
                            </span>
                            <?php
                            }
                            ?>

                        </div>

                        <div class="vocab-pronunciation">
                            <?php if ($uk_pronunciation = get_post_meta($word_of_day->ID, 'pronunciation_text', true)): ?>
                            <div>
                                <span class="vocab-pronunciation-type">UK</span>
                                <i class="fas fa-volume-up vocab-play-audio"
                                    data-audio="<?php echo esc_url(wp_get_attachment_url(get_post_meta($word_of_day->ID, 'pronunciation_audio', true))); ?>"></i>
                                <span class="ipa"><?php echo esc_html($uk_pronunciation); ?></span>
                            </div>
                            <?php endif; ?>

                            <?php if ($us_pronunciation = get_post_meta($word_of_day->ID, 'pronunciation_text_us', true)): ?>
                            <div>
                                <span class="vocab-pronunciation-type">US</span>
                                <i class="fas fa-volume-up vocab-play-audio"
                                    data-audio="<?php echo esc_url(wp_get_attachment_url(get_post_meta($word_of_day->ID, 'pronunciation_audio_us', true))); ?>"></i>
                               <span class="ipa"> <?php echo esc_html($us_pronunciation); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="vocab-word-definition">
                            <?php echo esc_html(get_post_meta($word_of_day->ID, 'meaning', true)); ?></div>

                        <?php
                        $synonyms = get_post_meta($word_of_day->ID, 'synonyms', true);
                        if (!empty($synonyms)):
                            $synonym_titles = [];
                            foreach ($synonyms as $synonym_id) {
                                $title = get_the_title($synonym_id);
                                if ($title) {
                                    $synonym_titles[] = $title;
                                }
                            }
                            if (!empty($synonym_titles)): ?>
                        <div class="vocab-word-synonyms">
                            <strong>Synonyms:</strong> <?php echo esc_html(implode(', ', $synonym_titles)); ?>
                        </div>
                        <?php endif;
                        endif;
                        ?>

                        <?php
                        $antonyms = get_post_meta($word_of_day->ID, 'antonyms', true);
                        if (!empty($antonyms)):
                            $antonym_titles = [];
                            foreach ($antonyms as $antonym_id) {
                                $title = get_the_title($antonym_id);
                                if ($title) {
                                    $antonym_titles[] = $title;
                                }
                            }
                            if (!empty($antonym_titles)): ?>
                        <div class="vocab-word-antonyms">
                            <strong>Antonyms:</strong> <?php echo esc_html(implode(', ', $antonym_titles)); ?>
                        </div>
                        <?php endif;
                        endif;
                        ?>
                    </div>

                    <!-- Right Side -->
                    <div class="vocab-right">
                        <?php
                        $examples = get_post_meta($word_of_day->ID, 'examples', true);
                        if (!empty($examples)):
                            foreach ($examples as $example):
                                if (!empty($example)): ?>
                        <div class="vocab-word-example">"<?php echo esc_html($example); ?>"</div>
                        <?php endif;
                            endforeach;
                        endif;
                        ?>
                    </div>
                </div>
            </section>
            <?php endif; ?>
        </div>

        <div class="vocab-top-right">
            <section class="vocab-words-section">
                <h2 class="vocab-section-title">🌟 Featured Words</h2>

                <div class="vocab-words-list" id="vocabFeaturedWords">
                    <?php foreach ($featured_words as $word):

                        $meaning = get_post_meta($word->ID, 'meaning', true);
                        $permalink = get_permalink($word->ID);

                        // Get the word's permalink
                        ?>
                    <a href="<?php echo esc_url($permalink); ?>" class="vocab-word-item"
                        title="<?php echo esc_attr($meaning); ?>">
                        <div class="vocab-word-item-name"><?php echo esc_html($word->post_title); ?></div>
                    </a>
                    <?php
                    endforeach; ?>
                </div>
            </section>
        </div>
    </section>


    <section class="vocab-search-section">

        <div class="Book-search fade-in">
            <form role="search" class="vb-search-bar"
                action="<?php echo esc_url(get_post_type_archive_link('vocabulary')); ?>">
                <input type="hidden" name="post_type" value="vocabulary">
                <input type="text" name="s" id="vbSearchInput" class="vb-search-input" autocomplete="off"
                    aria-label="Search vocabulary words" placeholder="Search vocabulary by word or meaning"
                    value="<?php echo get_search_query(); ?>">

                <i class="fas fa-spinner fa-spin search-loader vocab-home-spinner" style="display: none;"></i>

                <div class="suggestions-container vocab-suggestions-container" style="display: none;">
                    <ul class="suggestions-list vocab-suggestions-list"></ul>
                </div>
            </form>
        </div>

    </section>

    <section class="vocab-category-section">
        <h2 class="vocab-section-title">VOCABULARY CATEGORIES</h2>
        <div class="vocab-categories">
            <?php
            $i = 0;
            foreach ($categories as $category):
                $icon = $category_icons[$i % count($category_icons)]; ?>
            <div class="vocab-category-card">
                <h3 class="vocab-category-title">
                    <i class="<?php echo esc_attr($icon); ?>"></i>
                    <?php echo esc_html($category->name); ?>
                </h3>
                <p class="vocab-category-description"><?php echo esc_html($category->description); ?></p>
                <a href="<?php echo esc_url(get_term_link($category)); ?>" class="vocab-category-button">Explore</a>
            </div>
            <?php $i++;
            endforeach;
            ?>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Audio playback functionality
    const audioPlayers = {};

    document.querySelectorAll('.vocab-play-audio').forEach(button => {
        const audioUrl = button.dataset.audio;
        if (audioUrl) {
            button.addEventListener('click', function() {
                if (!audioPlayers[audioUrl]) {
                    audioPlayers[audioUrl] = new Audio(audioUrl);
                }

                // Pause all other audio
                Object.values(audioPlayers).forEach(player => {
                    if (player !== audioPlayers[audioUrl]) {
                        player.pause();
                        player.currentTime = 0;
                    }
                });

                // Play or pause current audio
                if (audioPlayers[audioUrl].paused) {
                    audioPlayers[audioUrl].play();
                } else {
                    audioPlayers[audioUrl].pause();
                    audioPlayers[audioUrl].currentTime = 0;
                }
            });
        }
    });

    // Search form submission
    const searchForm = document.getElementById('vocabSearchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const searchInput = document.getElementById('vocabSearchInput');
            if (!searchInput.value.trim()) {
                e.preventDefault();
                searchInput.focus();
            }
        });
    }

});

document.addEventListener('DOMContentLoaded', function() {
    // Get DOM elements
    const searchInput = document.getElementById('vbSearchInput');
    const suggestionsContainer = document.querySelector('.vocab-suggestions-container');
    const suggestionsList = document.querySelector('.vocab-suggestions-list');
    const searchLoader = document.querySelector('.search-loader');
    let suggestionTimeout;
    let currentRequest = null;

    // Function to fetch search suggestions
    function fetchSuggestions(query) {
        // Abort previous request if still pending
        if (currentRequest) {
            currentRequest.abort();
        }

        // Show loader and hide suggestions during fetch
        searchLoader.style.display = 'block';
        suggestionsContainer.style.display = 'none';

        const data = new URLSearchParams({
            action: 'fetch_vocabulary_suggestions',
            query: query,
            security: '<?php echo wp_create_nonce("vocab_suggestions_nonce"); ?>'
        });

        currentRequest = new AbortController();
        const signal = currentRequest.signal;

        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                body: data,
                signal: signal
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                // Hide loader regardless of result
                searchLoader.style.display = 'none';

                if (data.success && data.suggestions && data.suggestions.length) {
                    suggestionsList.innerHTML = '';

                    data.suggestions.forEach(suggestion => {
                        const li = document.createElement('li');
                        const a = document.createElement('a');
                        a.href = suggestion.permalink;

                        // Create word container
                        const wordContainer = document.createElement('div');
                        wordContainer.className = 'suggestion-word-container';

                        // Create word element
                        const wordSpan = document.createElement('span');
                        wordSpan.className = 'suggestion-word';
                        wordSpan.textContent = suggestion.title;
                        wordContainer.appendChild(wordSpan);

                        // Add part of speech if available
                        if (suggestion.type) {
                            const typeSpan = document.createElement('span');
                            typeSpan.className = 'suggestion-type';
                            typeSpan.textContent = ` - [${suggestion.type}]`;
                            wordContainer.appendChild(typeSpan);
                        }

                        a.appendChild(wordContainer);

                        // Add meaning if available
                        if (suggestion.meaning) {
                            const meaningDiv = document.createElement('div');
                            meaningDiv.className = 'suggestion-meaning';
                            meaningDiv.textContent = suggestion.meaning;
                            a.appendChild(meaningDiv);
                        }

                        li.appendChild(a);
                        suggestionsList.appendChild(li);
                    });

                    suggestionsContainer.style.display = 'block';
                } else {
                    suggestionsContainer.style.display = 'none';
                }
            })
            .catch(error => {
                if (error.name !== 'AbortError') {
                    console.error('Error fetching suggestions:', error);
                    searchLoader.style.display = 'none';
                    suggestionsContainer.style.display = 'none';
                }
            })
            .finally(() => {
                currentRequest = null;
            });
    }

    // Event listener for search input
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        clearTimeout(suggestionTimeout);

        // Hide suggestions for short queries
        if (query.length < 2) {
            suggestionsContainer.style.display = 'none';
            return;
        }

        // Set timeout for debouncing
        suggestionTimeout = setTimeout(() => {
            fetchSuggestions(query);
        }, 300);
    });

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!suggestionsContainer.contains(e.target) && e.target !== searchInput) {
            suggestionsContainer.style.display = 'none';
        }
    });

    // Clear search when pressing Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            suggestionsContainer.style.display = 'none';
        }
    });

    // Handle clicking on a suggestion
    suggestionsList.addEventListener('click', function(e) {
        if (e.target.closest('a')) {
            e.preventDefault();
            window.location.href = e.target.closest('a').href;
        }
    });

    // Prevent form submission when selecting a suggestion
    document.querySelector('.vb-search-bar').addEventListener('submit', function(e) {
        e.preventDefault();
    });
});
</script>





<?php get_footer(); ?>
