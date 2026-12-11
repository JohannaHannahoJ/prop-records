<?php get_header(); ?>

<main id="main-content" class="page-content article-page">

    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>

            <article class="article">

                <header class="article-header">

                    <nav class="breadcrumbs" aria-label="Brödsmulor">
                        <ol>
                            <li><a href="<?php echo esc_url(home_url('/')); ?>">Hem</a></li>
                            <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('nyheter'))); ?>">Nyheter</a></li>
                            <li aria-current="page"><?php the_title(); ?></li>
                        </ol>
                    </nav>

                    <p class="article-category">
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

                    <h1><?php the_title(); ?></h1>

                    <p class="article-ingress">
                        <?php echo esc_html(get_the_excerpt()); ?>
                    </p>

                    <div class="article-meta">
                        <span><?php echo esc_html(get_the_date('j F Y')); ?></span>

                        <?php
                        $byline = get_post_meta(get_the_ID(), 'article_byline', true);
                        if ($byline) :
                        ?>
                            <span><?php echo esc_html($byline); ?></span>
                        <?php endif; ?>
                    </div>

                </header>

                <?php if (has_post_thumbnail()) : ?>
                    <figure class="article-hero">
                        <?php the_post_thumbnail('large'); ?>

                        <?php
                        $caption = wp_get_attachment_caption(get_post_thumbnail_id());
                        if ($caption) :
                        ?>
                            <figcaption><?php echo esc_html($caption); ?></figcaption>
                        <?php endif; ?>
                    </figure>
                <?php endif; ?>

                <div class="article-body">
                    <?php the_content(); ?>

                    <?php
                    $event_date = get_post_meta(get_the_ID(), 'event_date', true);
                    $event_time = get_post_meta(get_the_ID(), 'event_time', true);
                    $event_place = get_post_meta(get_the_ID(), 'event_place', true);
                    $event_admission = get_post_meta(get_the_ID(), 'event_admission', true);
                    ?>

                    <?php if ($event_date || $event_time || $event_place || $event_admission) : ?>
                        <aside class="article-event-info">

                            <?php
                            $event_title = get_post_meta(get_the_ID(), 'event_title', true);
                            if ($event_title) :
                            ?>
                                <h2><?php echo esc_html($event_title); ?></h2>
                            <?php endif; ?>

                            <?php if ($event_date) : ?>
                                <p><strong>Datum:</strong> <?php echo esc_html($event_date); ?></p>
                            <?php endif; ?>

                            <?php if ($event_time) : ?>
                                <p><strong>Tid:</strong> <?php echo esc_html($event_time); ?></p>
                            <?php endif; ?>

                            <?php if ($event_place) : ?>
                                <p><strong>Plats:</strong> <?php echo esc_html($event_place); ?></p>
                            <?php endif; ?>

                            <?php if ($event_admission) : ?>
                                <p><?php echo esc_html($event_admission); ?></p>
                            <?php endif; ?>

                        </aside>
                    <?php endif; ?>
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
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('nyheter'))); ?>">
                            ← Tillbaka till nyheter
                        </a>
                    </footer>
                <?php endif; ?>

            </article>

        <?php endwhile; ?>
    <?php endif; ?>

</main>

<?php get_footer(); ?>