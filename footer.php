<footer class="site-footer">
    <div class="footer-main">
        <a href="<?= get_home_url(); ?>" class="footer-logo">
            <img src="<?php echo get_template_directory_uri() ?>/images/prop-logo-light.svg" alt="pRop Records">
        </a>

        <p>Musik för nyfikna öron.</p>
    </div>

    <div class="footer-contact">
        <?php if (is_active_sidebar('footer-info')) : ?>
            <?php dynamic_sidebar('footer-info'); ?>
        <?php endif; ?>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 pRop Records</p>
    </div>
</footer>

<script src="<?php echo get_template_directory_uri() ?>/js/main.js"></script>
<?php wp_footer(); ?>
</body>

</html>