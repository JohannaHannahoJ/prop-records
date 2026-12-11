<?php
/*
Template Name: Page with Hero
*/
?>

<?php get_header(); ?>

<main id="main-content" class="page-content">

    <section class="hero">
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

    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>

            <section class="page-content-text">
                <?php the_content(); ?>
            </section>

        <?php endwhile; ?>
    <?php endif; ?>

</main>

<?php get_footer(); ?>