const toggler = document.getElementById('toggler');
const navCollapse = document.getElementById('collapsibleNavId');

toggler.addEventListener('click', () => {
    toggler.classList.toggle('active');
    navCollapse.classList.toggle('show');
});
