<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo wp_get_document_title(); ?></title>

    <meta name="description"
        content="pRop Records är en skivbutik för alla sorters musikälskare. Upptäck skivor, nya favoriter, recensioner och musikaliska guldkorn.">

    <link rel="stylesheet" href="<?php echo get_template_directory_uri() ?>/css/style.css">
    <?php wp_head(); ?>
</head>

<body>
    <a href="#main-content" class="skip-link">Hoppa till innehåll</a>
    <header class="site-header">
        <a href="index.html" class="site-logo">
            <img src="<?php echo get_template_directory_uri() ?>/images/prop-logo-dark.svg" alt="pRop Records - startsida">
        </a>

        <button class="navbar-toggler" type="button" aria-controls="main-navigation" aria-expanded="false"
            aria-label="Öppna meny">
            <span class="toggler-icon"></span>
        </button>

        <nav class="main-nav" id="main-navigation" aria-label="Huvudnavigation">
            <ul>
                <li><a href="index.html" aria-current="page">Hem</a></li>
                <li><a href="skivor.html">Skivor</a></li>
                <li><a href="nyheter.html">Nyheter</a></li>
                <li><a href="om-oss.html">Om oss</a></li>
            </ul>
        </nav>
    </header>