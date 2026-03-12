(function () {
  function safeReadTheme() {
    try {
      var stored = localStorage.getItem('theme');
      return stored === 'dark' ? 'dark' : 'light';
    } catch (e) {
      return 'light';
    }
  }

  function applyTheme(theme) {
    var finalTheme = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', finalTheme);
    document.documentElement.classList.toggle('dark', finalTheme === 'dark');
    return finalTheme;
  }

  window.applyTheme = applyTheme;

  window.toggleTheme = function () {
    var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    var next = current === 'dark' ? 'light' : 'dark';
    applyTheme(next);
    try {
      localStorage.setItem('theme', next);
    } catch (e) {
      // ignore
    }
    window.dispatchEvent(new CustomEvent('theme:changed', { detail: { theme: next } }));
  };

  applyTheme(safeReadTheme());

  document.addEventListener('DOMContentLoaded', function () {
    applyTheme(safeReadTheme());
  });
})();
