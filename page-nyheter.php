
<?php get_header(); ?>

<main id="main-content" class="news-page">

    <header class="news-header">
        <p class="eyebrow">
            <?php echo esc_html(get_post_meta(get_the_ID(), 'news_eyebrow', true)); ?>
        </p>

        <h1>
            <?php echo esc_html(get_post_meta(get_the_ID(), 'news_title', true)); ?>
        </h1>

        <p>
            <?php echo esc_html(get_post_meta(get_the_ID(), 'news_intro', true)); ?>
        </p>
    </header>

    <?php
    // Hämta den utvalda nyheten
    $featured_id = 0;

    $featured_news = new WP_Query(array(
        'category_name' => 'nyheter',
        'posts_per_page' => 1,
        'meta_key' => 'featured_news',
        'meta_value' => '1'
    ));

    if ($featured_news->have_posts()) :
        while ($featured_news->have_posts()) :
            $featured_news->the_post();

            // Spara ID så att nyheten inte visas igen nedanför
            $featured_id = get_the_ID();
    ?>

            <section class="news-feature" aria-labelledby="feature-title">
                <a href="<?php the_permalink(); ?>" class="news-feature-link">

                    <div class="news-feature-image">
                        <?php the_post_thumbnail('large'); ?>
                    </div>

                    <div class="news-feature-content">
                        <p class="news-category">
                            <?php
                            $categories = get_the_category();
                            foreach ($categories as $category) {
                                if ($category->slug !== 'nyheter') {
                                    echo esc_html($category->name);
                                    break;
                                }
                            }
                            ?>
                        </p>

                        <?php
                        $teaser_title = get_post_meta(get_the_ID(), 'news_teaser_title', true);
                        ?>

                        <h2 id="feature-title">
                            <?php echo esc_html($teaser_title ?: get_the_title()); ?>
                        </h2>

                        <p class="news-ingress">
                            <?php echo esc_html(get_the_excerpt()); ?>
                        </p>

                        <span class="news-read-more">Läs mer →</span>
                    </div>

                </a>
            </section>

    <?php
        endwhile;
        wp_reset_postdata();
    endif;
    ?>

    <!-- Övriga nyheter -->
    <section class="news-section">
        <div class="news-section-heading">
            <p class="eyebrow">FLER NYHETER</p>
            <h2>På gång hos pRop</h2>
        </div>

        <div class="news-grid">

            <?php
            $news = new WP_Query(array(
                'category_name' => 'nyheter',
                'posts_per_page' => -1,
                'post__not_in' => array($featured_id)
            ));

            if ($news->have_posts()) :
                while ($news->have_posts()) :
                    $news->the_post();

                    $categories = get_the_category();
                    $teaser_title = get_post_meta(get_the_ID(), 'news_teaser_title', true);
            ?>

                    <article class="news-teaser">
                        <a href="<?php the_permalink(); ?>" class="news-teaser-link">

                            <div class="news-teaser-image">
                                <?php the_post_thumbnail('large'); ?>
                            </div>

                            <div class="news-teaser-content">

                                <p class="news-category">
                                    <?php
                                    foreach ($categories as $category) {
                                        if ($category->slug !== 'nyheter') {
                                            echo esc_html($category->name);
                                            break;
                                        }
                                    }
                                    ?>
                                </p>

                                <h3>
                                    <?php echo esc_html($teaser_title ?: get_the_title()); ?>
                                </h3>

                                <p class="news-ingress">
                                    <?php echo esc_html(get_the_excerpt()); ?>
                                </p>

                                <span class="news-read-more">Läs mer →</span>

                            </div>
                        </a>
                    </article>

            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>
