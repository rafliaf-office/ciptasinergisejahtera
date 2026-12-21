<meta name="color-scheme" content="light dark">
<script>
  try {
    var storedScheme = localStorage.getItem('color-scheme');
    if (storedScheme === 'light' || storedScheme === 'dark') {
      document.querySelector('meta[name="color-scheme"]').content = storedScheme;
    }
    var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    var isDarkMode = storedScheme ? storedScheme === 'dark' : prefersDark;
    document.documentElement.classList.toggle('dark', isDarkMode);
    document.documentElement.setAttribute('data-bs-theme', isDarkMode ? 'dark' : 'light');
  } catch (e) {}
</script>
<?php /**PATH C:\laragon\www\depo\resources\views/components/_theme-head.blade.php ENDPATH**/ ?>