<?php get_header(); ?>

<!-- Hero Section -->
<main id="main-content" class="page-content">
    <section class="hero hero--blue">
        <div class="hero-text">
            <p class="eyebrow">
                <?php echo esc_html(get_post_meta(get_the_ID(), 'hero_eyebrow', true)); ?>
            </p>
            <h1>
                <?php echo esc_html(get_post_meta(get_the_ID(), 'hero_title', true)); ?>
            </h1>
            <p>
                <?php echo esc_html(get_post_meta(get_the_ID(), 'hero_intro', true)); ?>
            </p>
        </div>

        <div class="hero-image">
            <img src="<?php echo esc_url(get_post_meta(get_the_ID(), 'hero_image', true)); ?>" alt="Kvinna som letar skivor i en skivbutik">
        </div>
    </section>


    <!-- Nya skivor -->
    <section class="home-records" aria-labelledby="home-records-title">
        <div class="home-section-header">
            <p class="eyebrow">
                <?php echo esc_html(get_post_meta(get_the_ID(), 'home_records_eyebrow', true)); ?>
            </p>

            <h2 id="home-records-title">
                <?php echo esc_html(get_post_meta(get_the_ID(), 'home_records_title', true)); ?>
            </h2>

            <p>
                <?php echo esc_html(get_post_meta(get_the_ID(), 'home_records_intro', true)); ?>
            </p>
        </div>

        <div class="home-records-grid">

            <?php
            $records = new WP_Query(array(
                'category_name' => 'skivor',
                'posts_per_page' => 3
            ));

            if ($records->have_posts()) :
                while ($records->have_posts()) :
                    $records->the_post();
            ?>

                    <article class="home-record-card">
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('skivor'))); ?>" class="home-record-link">

                            <div class="record-cover">
                                <?php the_post_thumbnail('large'); ?>
                            </div>

                            <div class="record-info">

                                <?php
                                $categories = get_the_category();

                                foreach ($categories as $category) {
                                    if ($category->slug !== 'skivor') {
                                        echo '<p class="record-genre">' . esc_html($category->name) . '</p>';
                                        break;
                                    }
                                }
                                ?>

                                <h3><?php the_title(); ?></h3>

                                <p class="record-artist">
                                    <?php echo esc_html(get_post_meta(get_the_ID(), 'record_artist', true)); ?>
                                </p>

                                <p class="record-price">
                                    <?php echo esc_html(get_post_meta(get_the_ID(), 'record_price', true)); ?>
                                </p>

                            </div>
                        </a>
                    </article>

            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>

        </div>

        <div class="home-section-footer">
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('skivor'))); ?>">Se alla skivor →</a>
        </div>
    </section>

    <!-- Senaste nyheter -->
    <section class="home-news" aria-labelledby="home-news-title">
        <div class="home-section-header">
            <p class="eyebrow">FRÅN BUTIKEN OCH SKIVVÄRLDEN</p>
            <h2 id="home-news-title">Senaste från skivbackarna</h2>
            <p>Musiktips, nyheter och evenemang för nyfikna öron.</p>
        </div>

        <div class="home-news-grid">

            <?php
            $news = new WP_Query(array(
                'category_name' => 'nyheter',
                'posts_per_page' => 2
            ));

            if ($news->have_posts()) :
                while ($news->have_posts()) :
                    $news->the_post();

                    $categories = get_the_category();
                    $teaser_title = get_post_meta(get_the_ID(), 'news_teaser_title', true);
            ?>

                    <article class="home-news-card">
                        <a href="<?php the_permalink(); ?>" class="home-news-link">

                            <div class="home-news-image">
                                <?php the_post_thumbnail('large'); ?>
                            </div>

                            <div class="home-news-content">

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

        <div class="home-section-footer">
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('nyheter'))); ?>">
                Alla nyheter →
            </a>
        </div>
    </section>

</main>

<?php get_footer(); ?>