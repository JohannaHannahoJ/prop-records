<?php get_header(); ?>
    
    <!-- Hero Section -->
     <main id="main-content" class="page-content">
        <section class="hero hero--blue">
            <div class="hero-text">
                <p class="eyebrow">För alla sorters musikälskare</p>
                <h1>Vi gillar musik</h1>
                <p>
                    Vi är en skivbutik för nyfikna öron och människor
                    som gärna stannar lite längre vid skivbackarna.
                    Här delar vi med oss av tips, kunskap och en
                    alldeles särskild kärlek till musik.
                </p>
            </div>
        
            <div class="hero-image">
                <img src="<?php echo get_template_directory_uri() ?>/images/record-woman.jpg" alt="Kvinna som letar skivor i en skivbutik">
            </div>
        </section>


        <!-- Nya skivor -->
        <section class="home-records" aria-labelledby="home-records-title">
            <div class="home-section-header">
                <p class="eyebrow">UTVALT AV pROP RECORDS</p>
                <h2 id="home-records-title">Nya skivor i butiken</h2>
                <p>Nya upptäckter och favoriter som vi gärna delar med oss av.</p>
            </div>

            <div class="home-records-grid">

                <article class="home-record-card">
                    <a href="skivor.html" class="home-record-link">
                        <div class="record-cover">
                            <img src="<?php echo get_template_directory_uri() ?>/images/records/velvet-hours.jpg"
                                alt="Skivomslag till Rooms Without Windows">
                        </div>
                        <div class="record-info">
                            <p class="record-genre">DRÖMPOP</p>
                            <h3>Rooms Without Windows</h3>
                            <p class="record-artist">The Velvet Hours</p>
                            <p class="record-price">249 kr</p>
                        </div>
                    </a>
                </article>

                <article class="home-record-card">
                    <a href="skivor.html" class="home-record-link">
                        <div class="record-cover">
                            <img src="<?php echo get_template_directory_uri() ?>/images/records/maja-sol.jpg"
                                alt="Skivomslag till Allt det osagda">
                        </div>
                        <div class="record-info">
                            <p class="record-genre">SOUL / POP</p>
                            <h3>Allt det osagda</h3>
                            <p class="record-artist">Maja Sol</p>
                            <p class="record-price">229 kr</p>
                        </div>
                    </a>
                </article>

                <article class="home-record-card">
                    <a href="skivor.html" class="home-record-link">
                        <div class="record-cover">
                            <img src="<?php echo get_template_directory_uri() ?>/images/records/northbound.jpg"
                                alt="Skivomslag till Static Hearts">
                        </div>
                        <div class="record-info">
                            <p class="record-genre">ALTERNATIV ROCK</p>
                            <h3>Static Hearts</h3>
                            <p class="record-artist">Northbound</p>
                            <p class="record-price">259 kr</p>
                        </div>
                    </a>
                </article>

            </div>

            <div class="home-section-footer">
                <a href="skivor.html">Se alla skivor →</a>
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

                <article class="home-news-card">
                    <a href="artikel.html" class="home-news-link">
                        <div class="home-news-image">
                            <img src="<?php echo get_template_directory_uri() ?>/images/news/record-store-color.jpg"
                                alt="Julstämning bland skivor i pRop Records butik">
                        </div>
                        <div class="home-news-content">
                            <p class="news-category">EVENEMANG</p>
                            <h3>Glögg, musik och skivsnack</h3>
                            <p class="news-ingress">
                                Vi tänder ljusen, värmer glöggen och fyller
                                butiken med musik. Välkommen på glöggmingel
                                hos pRop Records!
                            </p>
                            <span class="news-read-more">Läs mer →</span>
                        </div>
                    </a>
                </article>

                <article class="home-news-card">
                    <a href="artikel.html" class="home-news-link">
                        <div class="home-news-image">
                            <img src="<?php echo get_template_directory_uri() ?>/images/records/velvet-hours.jpg"
                                alt="Skivomslag till Rooms Without Windows">
                        </div>
                        <div class="home-news-content">
                            <p class="news-category">SKIVSLÄPP</p>
                            <h3>Ny musik från The Velvet Hours</h3>
                            <p class="news-ingress">
                                Rooms Without Windows har landat i butiken.
                                Ett album för sena kvällar och långa lyssningar.
                            </p>
                            <span class="news-read-more">Läs mer →</span>
                        </div>
                    </a>
                </article>

            </div>

            <div class="home-section-footer">
                <a href="nyheter.html">Alla nyheter →</a>
            </div>
        </section>
        
    </main>

<?php get_footer(); ?>