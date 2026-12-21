<script>
  (function () {
    const STORAGE_KEY = 'color-scheme';
    const metaEl = document.querySelector('meta[name="color-scheme"]');
    const mediaQuery = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

    function getSystemScheme() {
      return mediaQuery && mediaQuery.matches ? 'dark' : 'light';
    }

    function getStoredScheme() {
      try {
        const val = localStorage.getItem(STORAGE_KEY);
        return val === 'light' || val === 'dark' ? val : null;
      } catch (e) {
        return null;
      }
    }

    window.isDarkMode = function () {
      return document.documentElement.getAttribute('data-bs-theme') === 'dark' ||
        document.documentElement.classList.contains('dark');
    };

    function applyColorScheme(stored, notify) {
      const effective = stored || getSystemScheme();
      const isDark = effective === 'dark';

      if (metaEl) {
        metaEl.content = stored ? stored : 'light dark';
      }
      document.documentElement.classList.toggle('dark', isDark);
      document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');

      document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      });

      if (notify) {
        window.dispatchEvent(new CustomEvent('app:themechange', {
          detail: { theme: effective, isDark: isDark }
        }));
      }
    }

    applyColorScheme(getStoredScheme(), false);

    document.addEventListener('click', (event) => {
      const toggleBtn = event.target.closest('[data-theme-toggle]');
      if (!toggleBtn) return;

      const systemScheme = getSystemScheme();
      const currentRendered = getStoredScheme() || systemScheme;
      const targetScheme = currentRendered === 'dark' ? 'light' : 'dark';

      let nextStored = null;
      if (targetScheme !== systemScheme) {
        nextStored = targetScheme;
        try {
          localStorage.setItem(STORAGE_KEY, targetScheme);
        } catch (e) {}
      } else {
        try {
          localStorage.removeItem(STORAGE_KEY);
        } catch (e) {}
      }

      applyColorScheme(nextStored, true);
    });

    if (mediaQuery && typeof mediaQuery.addEventListener === 'function') {
      mediaQuery.addEventListener('change', () => {
        applyColorScheme(getStoredScheme(), true);
      });
    }

    window.addEventListener('storage', (event) => {
      if (event.key === STORAGE_KEY) {
        applyColorScheme(getStoredScheme(), true);
      }
    });
  })();
</script>
<?php /**PATH C:\laragon\www\depo\resources\views/components/_theme-script.blade.php ENDPATH**/ ?>