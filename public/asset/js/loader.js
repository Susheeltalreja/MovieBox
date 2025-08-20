window.addEventListener('load', function () {
  const loader = document.getElementById('preloader-wrapper');

  setTimeout(() => {
    if (loader) {
      loader.classList.add('hidden');

      loader.addEventListener('transitionend', () => {
        loader.style.display = 'none';

        document.body.classList.remove('loading');
        document.body.classList.add('loaded');
        document.documentElement.classList.remove('loading');
        document.documentElement.classList.add('loaded');

        document.body.style.overflow = 'auto';
        document.documentElement.style.overflow = 'auto';
      });
    } else {
      document.body.style.overflow = 'auto';
      document.documentElement.style.overflow = 'auto';
    }
  }, 2000);
});
