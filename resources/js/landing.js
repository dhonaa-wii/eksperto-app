const menu = document.querySelector('#mobile-menu');
const menuButton = document.querySelector('[aria-controls="mobile-menu"]');
const sectionLinks = document.querySelectorAll('header nav a[href^="#"]');

if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.replace('awaiting-scroll', 'scroll-revealed');
                observer.unobserve(entry.target);
            }
        }
    }, { rootMargin: '0px 0px -40px 0px' });

    const blocks = document.querySelectorAll('main section:not(#home) > .mx-auto > *');
    for (const block of blocks) {
        const items = block.matches('.grid:not(form), #faq-accordion') ? block.children : [block];
        for (const content of items) {
            if (!content.textContent.trim() && !content.querySelector('img')) continue;
            if (content.getBoundingClientRect().top < window.innerHeight - 40) continue;
            content.classList.add('awaiting-scroll');
            observer.observe(content);
        }
    }
}

function markNavigationTarget() {
    const target = window.location.hash || '#home';
    for (const link of sectionLinks) {
        if (link.hash === target) {
            link.setAttribute('aria-current', 'location');
        } else {
            link.removeAttribute('aria-current');
        }
    }
}

markNavigationTarget();
window.addEventListener('hashchange', markNavigationTarget);

function setMenu(open) {
    menu.hidden = !open;
    menuButton.setAttribute('aria-expanded', String(open));
}

menuButton.addEventListener('click', () => setMenu(menu.hidden));
menu.addEventListener('click', () => setMenu(false));
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !menu.hidden) {
        setMenu(false);
        menuButton.focus();
    }
});

document.querySelectorAll('.faq-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const expanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!expanded));
        button.nextElementSibling.classList.toggle('hidden', expanded);
        button.querySelector('.material-symbols-outlined').classList.toggle('rotate-180', !expanded);
    });
});

const search = document.querySelector('#job-search');
const cards = [...document.querySelectorAll('[data-job]')];

function filterJobs() {
    const fields = new FormData(search);
    const normalize = text => text.trim().toLowerCase();
    for (const card of cards) {
        const details = card.firstElementChild;
        const titleAndSkills = details.querySelector('h3').textContent + ' ' + details.lastElementChild.textContent;
        const location = card.lastElementChild.firstElementChild.firstElementChild.textContent.replace('location_on', '');
        card.hidden = !(normalize(titleAndSkills).includes(normalize(fields.get('keyword')))
            && normalize(location).includes(normalize(fields.get('location')))
            && (!fields.get('category') || fields.get('category') === details.querySelector('p').textContent.trim())
            && (!fields.get('employment') || fields.get('employment') === details.firstElementChild.lastElementChild.textContent.trim()));
    }
    const count = cards.filter(card => !card.hidden).length;
    document.querySelector('#search-result').textContent = count
        ? `${count} sample opportunit${count === 1 ? 'y' : 'ies'} found.`
        : 'No sample opportunities match. Try another skill or location, or clear your filters.';
}
search.addEventListener('submit', event => {
    event.preventDefault();
    filterJobs();
});
document.querySelectorAll('#industries a').forEach(link => {
    link.addEventListener('click', () => {
        search.reset();
        search.elements.category.value = link.parentElement.querySelector('h3').textContent.trim();
        filterJobs();
    });
});

const dialog = document.querySelector('#preview-dialog');
document.querySelectorAll('[data-preview]').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelector('#preview-title').textContent = button.textContent.trim();
        dialog.showModal();
    });
});
