<?php get_header(); ?>

<main id="main-content" class="page-content">

    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>

            <article class="article">
                <h1><?php the_title(); ?></h1>

                <div class="article-body">
                    <?php the_content(); ?>
                </div>
            </article>

        <?php endwhile; ?>
    <?php else : ?>

        <p>Inget innehåll hittades.</p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>