'use strict';

const header = document.querySelector('.site-header');
const menuButton = header.querySelector('.menu-button');
const navigation = document.getElementById('nav');
const languageMenu = header.querySelector('.header-language');

function setMenu(open) {
    navigation.classList.toggle('open', open);
    menuButton.setAttribute('aria-expanded', String(open));
    menuButton.textContent = open ? 'Close' : 'Menu';
    if (!open) languageMenu.open = false;
}

menuButton.addEventListener('click', () => setMenu(!navigation.classList.contains('open')));
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    if (languageMenu.open) {
        languageMenu.open = false;
        languageMenu.querySelector('summary').focus();
    } else if (navigation.classList.contains('open') && menuButton.offsetWidth) {
        setMenu(false);
        menuButton.focus();
    }
});
document.addEventListener('click', (event) => {
    if (languageMenu.open && !languageMenu.contains(event.target)) languageMenu.open = false;
    if (navigation.classList.contains('open') && !header.contains(event.target)) setMenu(false);
});
document.addEventListener('focusin', (event) => {
    if (navigation.classList.contains('open') && !header.contains(event.target)) setMenu(false);
});
matchMedia('(max-width: 1180px)').addEventListener('change', () => setMenu(false));
header.classList.add('menu-ready');
function updateHeader() {
    header.classList.toggle('scrolled', scrollY > 40);
}
window.addEventListener('scroll', updateHeader, { passive: true });
updateHeader();

document.querySelector('[data-form-errors]')?.focus();

navigation.addEventListener('click', (event) => {
    const link = event.target.closest('a');
    if (link && link.pathname === location.pathname && link.hash) setMenu(false);
});

const specialityExplorer = document.querySelector('[data-specialities]');
if (specialityExplorer) {
    const tablist = specialityExplorer.querySelector('[data-speciality-tabs]');
    const tabs = [...tablist.querySelectorAll('button')];
    const panels = tabs.map((tab) => document.getElementById(tab.getAttribute('aria-controls')));
    let selected = -1;

    function selectSpeciality(index) {
        if (index === selected) return;
        tabs.forEach((tab, i) => {
            const active = i === index;
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            panels[i].hidden = !active;
            panels[i].classList.toggle('change-in', active);
        });
        selected = index;
    }

    tablist.setAttribute('role', 'tablist');
    tablist.setAttribute('aria-orientation', 'vertical');
    tablist.setAttribute('aria-labelledby', 'specialities-heading');
    tabs.forEach((tab, index) => {
        tab.setAttribute('role', 'tab');
        panels[index].setAttribute('role', 'tabpanel');
        panels[index].setAttribute('aria-labelledby', tab.id);
        panels[index].tabIndex = 0;
        tab.addEventListener('click', () => selectSpeciality(index));
    });
    tablist.addEventListener('keydown', (event) => {
        const next = {
            ArrowDown: (selected + 1) % tabs.length,
            ArrowUp: (selected + tabs.length - 1) % tabs.length,
            Home: 0,
            End: tabs.length - 1,
        }[event.key];
        if (next === undefined) return;
        event.preventDefault();
        selectSpeciality(next);
        tabs[next].focus();
    });
    panels[0].parentElement.classList.add('is-enhanced');
    selectSpeciality(0);
    tablist.hidden = false;
}

const ratePage = document.querySelector('[data-rates]');
if (ratePage) {
    const toolbar = ratePage.querySelector('[data-rates-controls]');
    const search = document.getElementById('charge-search');
    const category = document.getElementById('charge-category');
    const groups = [...ratePage.querySelectorAll('[data-rate-group]')];
    const result = ratePage.querySelector('[data-rate-result]');
    const empty = ratePage.querySelector('[data-rate-empty]');
    const formatCount = new Intl.NumberFormat(ratePage.lang);
    const normalize = (text) => text.normalize('NFKC').toLocaleLowerCase(ratePage.lang);

    function filterRates() {
        const words = normalize(search.value).trim().split(/\s+/u).filter(Boolean);
        let visible = 0;

        for (const group of groups) {
            const inCategory = !category.value || category.value === group.dataset.rateGroup;
            let groupCount = 0;
            for (const row of group.querySelectorAll('tbody tr')) {
                const label = normalize(row.cells[0].textContent + ' ' + (row.dataset.rateLabel ?? ''));
                const matches = inCategory && words.every((word) => label.includes(word));
                row.hidden = !matches;
                if (matches) groupCount++;
            }
            group.hidden = groupCount === 0;
            visible += groupCount;
        }

        result.textContent = result.dataset.resultTemplate.replace(':count', formatCount.format(visible));
        empty.hidden = visible !== 0;
    }

    search.addEventListener('input', filterRates);
    category.addEventListener('change', filterRates);
    ratePage.querySelector('[data-reset-rates]').addEventListener('click', () => {
        search.value = '';
        category.value = '';
        filterRates();
        search.focus();
    });

    for (const link of ratePage.querySelectorAll('[data-rate-jump]')) {
        link.addEventListener('click', (event) => {
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            const group = document.getElementById(link.dataset.rateJump).closest('[data-rate-group]');
            if (group.hidden) {
                search.value = '';
                category.value = '';
                filterRates();
            }
        });
    }

    ratePage.querySelector('[data-print-rates]').addEventListener('click', () => window.print());
    ratePage.querySelector('[data-download-rates]').addEventListener('click', () => {
        const firstTable = groups[0].querySelector('table');
        const [service, charge] = firstTable.tHead.rows[0].cells;
        const csv = [[category.labels[0].textContent.trim(), service.textContent.trim(), charge.textContent.trim() + ' (INR)']];
        for (const table of ratePage.querySelectorAll('[data-category]')) {
            for (const row of table.tBodies[0].rows) {
                csv.push([table.dataset.category, row.cells[0].textContent.trim(), row.dataset.rateAmount]);
            }
        }

        const escapeCell = (value) => {
            const safe = /^[\s]*[=+\-@]/u.test(value) ? "'" + value : value;
            return '"' + safe.replaceAll('"', '""') + '"';
        };
        const content = csv.map((row) => row.map(escapeCell).join(',')).join('\r\n');
        const url = URL.createObjectURL(new Blob(['\uFEFF', content], { type: 'text/csv;charset=utf-8' }));
        const link = document.createElement('a');
        link.href = url;
        const date = ratePage.querySelector('[data-rate-effective]').dateTime;
        const prefix = ratePage.querySelector('.rate-demo') ? 'sample-' : '';
        link.download = prefix + 'treatment-charges-' + ratePage.lang + '-' + date + '.csv';
        document.body.append(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    });

    ratePage.classList.add('rates-enhanced');
    toolbar.hidden = false;
    result.hidden = false;
    filterRates();
}
