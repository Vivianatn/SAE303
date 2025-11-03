    <footer>
        <div class="footer-content">
            <p>&copy; 2025 DailyBase — Projet Open Data University</p>
            <a href="<?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'view') ? 'source.php' : 'view/source.php'; ?>" class="source-btn">
                <span>📊</span>
                <span>Sources de Données</span>
            </a>
        </div>
    </footer>

    <script src="<?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'view') ? '../script.js' : 'script.js'; ?>" defer></script>
</body>
</html>
