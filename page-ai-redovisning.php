<?php
get_header();
?>

<main id="main-content" class="page-content article-page">

    <nav class="breadcrumbs" aria-label="Brödsmulor">
        <ol>
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Hem</a></li>
            <li aria-current="page">AI-redovisning</li>
        </ol>
    </nav>

    <article class="article">

        <header class="article-header">
            <p class="article-category">DOKUMENTATION</p>

            <h1>AI som kreativt och tekniskt stöd</h1>

            <p class="article-ingress">
                Den här sidan är delvis skapad med hjälp av AI. Här redovisas hur
                jag har använt AI under arbetet med webbplatsen pRop Records.
            </p>
        </header>

        <?php if (has_post_thumbnail()) : ?>
            <figure class="article-hero">
                <?php the_post_thumbnail('large'); ?>

                <?php
                $caption = get_the_post_thumbnail_caption();

                if ($caption) :
                ?>
                    <figcaption>
                        <?php echo esc_html($caption); ?>
                    </figcaption>
                <?php endif; ?>
            </figure>
        <?php endif; ?>

        <div class="article-body">
            <?php
            if (have_posts()) :
                while (have_posts()) :
                    the_post();
                    the_content();
                endwhile;
            endif;
            ?>
        </div>

        <?php
        $byline = get_post_meta(get_the_ID(), 'article_author_name', true);
        $byline_image = get_post_meta(get_the_ID(), 'article_byline_image', true);
        $byline_text = get_post_meta(get_the_ID(), 'article_byline_text', true);
        ?>

        <?php if ($byline || $byline_image || $byline_text) : ?>
            <footer class="article-footer">
                <div class="article-author">

                    <?php if ($byline_image) : ?>
                        <img
                            src="<?php echo esc_url($byline_image); ?>"
                            alt="<?php echo esc_attr($byline); ?>">
                    <?php endif; ?>

                    <div class="article-author-info">
                        <p class="article-author-label">SKRIVET AV</p>

                        <?php if ($byline) : ?>
                            <h3><?php echo esc_html($byline); ?></h3>
                        <?php endif; ?>

                        <?php if ($byline_text) : ?>
                            <p><?php echo esc_html($byline_text); ?></p>
                        <?php endif; ?>
                    </div>

                </div>
            </footer>
        <?php endif; ?>

    </article>

</main>

<?php get_footer(); ?>