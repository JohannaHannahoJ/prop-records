<?php get_header(); ?>


<main id="main-content" class="page-content">
    <!-- Hero Section -->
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
            <img src="<?php echo esc_url(get_post_meta(get_the_ID(), 'hero_image', true)); ?>" alt="Interiör från pRop Records skivbutik">
        </div>
    </section>

    <!-- TEAMET -->

    <!-- TEAMET -->
    <section class="team-section">
        <p class="eyebrow">MÄNNISKORNA BAKOM MUSIKEN</p>

        <h2>
            <?php echo esc_html(get_post_meta(get_the_ID(), 'team_title', true)); ?>
        </h2>

        <div class="team-grid">

            <?php
            $team = new WP_Query(array(
                'category_name' => 'personal',
                'posts_per_page' => -1,
                'orderby' => 'date',
                'order' => 'ASC'
            ));

            if ($team->have_posts()) :
                while ($team->have_posts()) :
                    $team->the_post();
            ?>

                    <article class="team-card">

                        <?php
                        $team_color = get_post_meta(get_the_ID(), 'team_color', true);
                        ?>

                        <div class="team-image team-image--<?php echo esc_attr($team_color); ?>">
                            <?php the_post_thumbnail('large'); ?>
                        </div>

                        <div class="team-info">

                            <h3><?php the_title(); ?></h3>

                            <p class="team-role">
                                <?php echo esc_html(get_the_excerpt()); ?>
                            </p>

                            <div class="team-description">
                                <?php the_content(); ?>
                            </div>

                        </div>

                    </article>

            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>

        </div>
    </section>


    <!-- Kontaktformulär -->
    <section class="about-contact" id="kontakt">
        <div class="contact-intro">
            <p class="eyebrow">KONTAKT</p>
            <h2>Vill du prata musik?</h2>
            <p>
                Letar du efter en särskild skiva, har du en fråga
                eller vill du bara säga hej? Skriv några rader
                till oss!
            </p>
        </div>

        <form class="contact-form">
            <div class="form-group">
                <label for="name">Namn</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="email">E-post</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="subject">Ämne</label>
                <input type="text" id="subject" name="subject" required>
            </div>

            <div class="form-group">
                <label for="message">Meddelande</label>
                <textarea id="message" name="message" rows="5" required></textarea>
            </div>

            <button type="submit">Skicka meddelande</button>
        </form>
    </section>


</main>

<?php get_footer(); ?>