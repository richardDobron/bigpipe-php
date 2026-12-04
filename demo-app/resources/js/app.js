import '../css/app.css';
import Primer from 'bigpipe-util/dist/Primer';
import AsyncRequest from 'bigpipe-util/dist/async/AsyncRequest';
import { registerModules, setModuleLoader } from 'bigpipe-util/dist/ModuleRegistry';
import Arbiter from 'bigpipe-util/dist/core/Arbiter';
import Toastr from './Toastr';
import Prism from 'prismjs';
import 'prismjs/components/prism-markup';
import 'prismjs/components/prism-css';
import 'prismjs/components/prism-clike';
import 'prismjs/components/prism-javascript';
import 'prismjs/components/prism-markup-templating';
import 'prismjs/components/prism-php';
import 'prismjs/components/prism-bash';
import 'prismjs/components/prism-json';
import 'prismjs/components/prism-jsx';
import 'prismjs/components/prism-typescript';
import 'prismjs/components/prism-tsx';
import 'prismjs/plugins/line-numbers/prism-line-numbers';

Prism.languages.blade = Prism.languages.markup;
Prism.languages.shell = Prism.languages.bash;
window.Prism = Prism;

Primer();

// The server calls modules by name, e.g. $response->call('tutorial/Image', 'set'). Eager, because
// they are called synchronously. The entrypoint itself is left out.
const modules = import.meta.glob(['./**/*.{js,jsx}', '!./app.js'], { eager: true });

setModuleLoader(name => (modules[`./${name}.js`] ?? modules[`./${name}.jsx`])?.default);

// The scripts the Bootloader loads are not in the bundle: they register their modules with this.
window.registerModules = registerModules;

// A response of a newer deploy: the next page is loaded in full, with the new scripts.
new Arbiter().subscribe('BigPipe/newRevision', () => {
    new Toastr().info('The next page you open loads it.', 'A new version of the demo is out');
});

// The errors of links and forms (rel="async"): show the message the server gave, with the status of an error the
// server sent with one, e.g. send(422) of the forms tutorial.
AsyncRequest.setDefaultErrorHandler((xhr, error) => {
    const summary = error.type === 'server' && error.status >= 400 ? `${error.summary} (${error.status})` : error.summary;

    new Toastr().error(error.description || summary, error.description ? summary : undefined);
});

const arbiter = new Arbiter();
let timer;

arbiter.subscribe('Quickling/send', () => {
    const bar = document.getElementById('progress');
    clearTimeout(timer);
    bar.classList.add('on');
    bar.style.transform = 'scaleX(0.3)';
    timer = setTimeout(() => (bar.style.transform = 'scaleX(0.7)'), 400);
});

arbiter.subscribe('Quickling/response', () => {
    const bar = document.getElementById('progress');
    clearTimeout(timer);
    bar.style.transform = 'scaleX(1)';
    setTimeout(() => {
        bar.classList.remove('on');
        bar.style.transform = 'scaleX(0)';
    }, 300);
});

function markActiveLink(path) {
    document.querySelectorAll('.topbar a[data-match]').forEach(link => {
        const active = new RegExp(link.dataset.match).test(path);

        link.classList.toggle('active', active);
        link.toggleAttribute('aria-current', active);
        if (active) {
            link.setAttribute('aria-current', 'page');
        }
    });
}

arbiter.subscribe('Quickling/firstResponse', ({ uri }) => markActiveLink(new URL(uri, location.href).pathname));

// A link to a part of another page, e.g. /#tutorials: scroll to it once that page is shown.
arbiter.subscribe('Quickling/response', ({ response }) => {
    if (response.is_last && location.hash) {
        setTimeout(() => document.getElementById(decodeURIComponent(location.hash.slice(1)))?.scrollIntoView());
    }
});

// The switch between light and dark. The <head> sets the theme before the first paint; a choice made here is
// remembered, and without one the page follows the system.
function setTheme(theme) {
    const root = document.documentElement;

    root.classList.add('switching-theme');
    root.dataset.theme = theme;
    setTimeout(() => root.classList.remove('switching-theme'), 50);

    const button = document.getElementById('theme-switch');
    if (button) {
        const next = theme === 'dark' ? 'light' : 'dark';
        button.setAttribute('aria-label', `Switch to the ${next} theme`);
        button.title = next === 'dark' ? 'Dark theme' : 'Light theme';
    }
}

function storedTheme() {
    try {
        return localStorage.getItem('theme');
    } catch (e) {
        return null;
    }
}

setTheme(document.documentElement.dataset.theme || 'light');

document.addEventListener('click', event => {
    if (!event.target.closest('#theme-switch')) {
        return;
    }

    const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    setTheme(theme);

    try {
        localStorage.setItem('theme', theme);
    } catch (e) {
        // Private mode: the choice lasts until the page is closed.
    }
});

matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => {
    if (!storedTheme()) {
        setTheme(event.matches ? 'dark' : 'light');
    }
});

function appearOnScroll() {
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('in');
            observer.unobserve(entry.target);
        }
    }), { threshold: 0.1, rootMargin: '0px 0px -6% 0px' });

    document.querySelectorAll('main .section-title, main section.page > .lead, main .compare, main .features, main .index-grid').forEach(element => {
        if (element.classList.contains('appear')) {
            return;
        }

        element.classList.add('appear');
        observer.observe(element);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', appearOnScroll);
} else {
    appearOnScroll();
}

arbiter.subscribe('Quickling/response', ({ response }) => response.is_last && setTimeout(appearOnScroll));

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => markActiveLink(location.pathname));
} else {
    markActiveLink(location.pathname);
}

document.addEventListener('click', event => {
    const menu = event.target.closest('.menu-panel a')?.closest('.menu');

    if (!menu) {
        return;
    }

    const reopen = () => menu.removeAttribute('data-closed');

    menu.setAttribute('data-closed', '');
    document.activeElement?.blur();
    menu.addEventListener('mouseleave', reopen, { once: true });
    menu.addEventListener('focusin', reopen, { once: true });
});
