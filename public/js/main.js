/* ================================
   Gestion du thème jour / nuit
   ================================ */

const html = document.documentElement;
const themeToggle = document.getElementById('themeToggle');
const themeIcon = document.getElementById('themeIcon');

// Charger le thème sauvegardé
const storedTheme = localStorage.getItem('theme');

if (storedTheme === 'dark') {
    html.setAttribute('data-theme', 'dark');
    themeIcon.src = "assets/img/icons/moon.png";
} else {
    html.setAttribute('data-theme', 'light');
    themeIcon.src = "assets/img/icons/sun.png";
}

// Changement de thème au clic
themeToggle.addEventListener('click', () => {
    const isDark = html.getAttribute('data-theme') === 'dark';

    if (isDark) {
        html.setAttribute('data-theme', 'light');
        themeIcon.src = "assets/img/icons/sun.png";
        localStorage.setItem('theme', 'light');
    } else {
        html.setAttribute('data-theme', 'dark');
        themeIcon.src = "assets/img/icons/moon.png";
        localStorage.setItem('theme', 'dark');
    }
});


/* ================================
   Navbar mobile
   ================================ */

const mobileMenuToggle = document.getElementById('mobileMenuToggle');
const mobileNav = document.getElementById('mobileNav');

mobileMenuToggle.addEventListener('click', () => {
    const isVisible = mobileNav.style.display === 'flex';
    mobileNav.style.display = isVisible ? 'none' : 'flex';
});


/* ================================
   Loader première visite
   ================================ */

window.addEventListener("load", () => {
    const loader = document.getElementById("loader");
    const site = document.getElementById("site-content");

    // Si pas de loader → déjà visité
    if (!loader) {
        site.classList.add("visible");
        return;
    }

    const delay = 3000; // durée première visite

    setTimeout(() => {
        loader.classList.add("fade-out");

        setTimeout(() => {
            loader.remove();
            site.classList.add("visible");

            // Cookie valable 30 jours
            document.cookie = "visited=true; max-age=" + 60 * 60 * 24 * 30;
        }, 600);

    }, delay);
});
