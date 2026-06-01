<footer class="site-footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> Plateforme d’inscription aux événements.</p>
    </div>
</footer>

<script>
    // Simple theme switcher logic
    const toggleBtn = document.getElementById('themeToggle');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark-theme');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            toggleBtn.textContent = isDark ? '☀️' : '🌙';
        });
        
        // Synchronize initial icon state
        if (document.documentElement.classList.contains('dark-theme')) {
            toggleBtn.textContent = '☀️';
        }
    }
</script>
</body>
</html>