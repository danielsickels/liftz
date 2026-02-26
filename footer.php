<footer class="site-footer" role="contentinfo">
    <?php if (is_page(['brogram', 'brogram-intro'])) : ?>
        <p>Built by <a href="https://dannysickels.com/" target="_blank" rel="noopener noreferrer">Danny Sickels <span class="sr-only">(opens in new tab)</span></a></p>
    <?php else : ?>
        <p>footer</p>
    <?php endif; ?>
</footer>
<?php wp_footer(); ?>
</body>
</html>