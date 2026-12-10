<?php get_header(); ?>

<main id="main-content" class="page-content">

    <?php
    $page_id = get_queried_object_id();
    ?>

    <section class="hero hero--yellow">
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
            <img src="<?php echo esc_url(get_post_meta(get_the_ID(), 'hero_image', true)); ?>" alt="Interiör från pRop Records skivbutik">
        </div>
    </section>

    <section class="records-section">
        <div class="records-grid">

            <?php
            $records = new WP_Query(array(
                'category_name' => 'skivor',
                'posts_per_page' => -1
            ));

            if ($records->have_posts()) :
                while ($records->have_posts()) :
                    $records->the_post();
            ?>

                    <article class="record-card">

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

                            <h2><?php the_title(); ?></h2>

                            <p class="record-artist">
                                <?php echo esc_html(get_post_meta(get_the_ID(), 'record_artist', true)); ?>
                            </p>

                            <p class="record-description">
                                <?php echo esc_html(get_post_meta(get_the_ID(), 'record_description', true)); ?>
                            </p>

                            <p class="record-price">
                                <?php echo esc_html(get_post_meta(get_the_ID(), 'record_price', true)); ?>
                            </p>

                        </div>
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