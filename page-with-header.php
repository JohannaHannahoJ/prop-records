<?php
/*
Template Name: Page with Header
*/
?>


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

    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>

            <section class="page-content-text">
                <?php the_content(); ?>
            </section>

        <?php endwhile; ?>
    <?php endif; ?>

</main>

<?php get_footer(); ?>