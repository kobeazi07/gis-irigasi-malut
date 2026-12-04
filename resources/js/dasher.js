const root = document.documentElement;
const systemTheme = matchMedia('(prefers-color-scheme: dark)');
const dialogInvokers = new WeakMap();

if (document.querySelector('[data-dasher-chart]')) {
    import('./dasher-charts.js');
}

function applyTheme(preference) {
    const theme = window.resolveDasherTheme(preference);

    root.dataset.dasherPreference = preference;
    root.dataset.dasherTheme = theme;

    for (const button of document.querySelectorAll('[data-dasher-theme-toggle]')) {
        button.setAttribute('aria-pressed', String(theme === 'dark'));
    }
    for (const option of document.querySelectorAll('[data-dasher-set-theme]')) {
        if (!option.closest('[data-dasher-theme-preview]')) {
            option.setAttribute('aria-pressed', String(option.dataset.dasherSetTheme === preference));
        }
    }
}

function rememberTheme(preference) {
    applyTheme(preference);
    try {
        localStorage.setItem('webgis-dasher-theme', preference);
    } catch {
        // The current page can still change theme when storage is unavailable.
    }
}

applyTheme(root.dataset.dasherPreference);

systemTheme.addEventListener('change', () => {
    if (root.dataset.dasherPreference === 'auto') applyTheme('auto');
});

window.addEventListener('pageshow', (event) => {
    if (event.persisted) applyTheme(window.readDasherPreference());
});

for (const button of document.querySelectorAll('[data-dasher-theme-toggle]')) {
    button.addEventListener('click', () => {
        rememberTheme(root.dataset.dasherTheme === 'dark' ? 'light' : 'dark');
    });
}

for (const option of document.querySelectorAll('[data-dasher-set-theme]')) {
    option.addEventListener('click', () => {
        rememberTheme(option.dataset.dasherSetTheme);
        const dropdown = option.closest('details[data-dasher-dropdown]');
        if (dropdown) {
            dropdown.open = false;
            dropdown.querySelector('summary').focus();
        }
    });
}

for (const trigger of document.querySelectorAll('[data-dasher-dialog-trigger]')) {
    const dialog = document.getElementById(trigger.getAttribute('aria-controls'));
    if (!(dialog instanceof HTMLDialogElement)) continue;

    trigger.addEventListener('click', () => {
        if (dialog.open) return;

        dialogInvokers.set(dialog, trigger);
        trigger.setAttribute('aria-expanded', 'true');
        dialog.showModal();
    });
}

for (const dialog of document.querySelectorAll('dialog')) {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', () => {
        const trigger = dialogInvokers.get(dialog);
        if (!trigger) return;

        trigger.setAttribute('aria-expanded', 'false');
        if (trigger.getClientRects().length) trigger.focus({ preventScroll: true });

        dialogInvokers.delete(dialog);
    });
}

for (const dropdown of document.querySelectorAll('details[data-dasher-dropdown]')) {
    const summary = dropdown.querySelector('summary');

    if (!dropdown.hasAttribute('data-dasher-dropdown-preview')) {
        document.addEventListener('click', (event) => {
            if (dropdown.open && !dropdown.contains(event.target)) dropdown.open = false;
        });
    }

    dropdown.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !dropdown.open) return;

        event.preventDefault();
        event.stopPropagation();
        dropdown.open = false;
        summary.focus();
    });
}

for (const tabs of document.querySelectorAll('[data-dasher-tabs]')) {
    const buttons = [...tabs.querySelector('[role="tablist"]').querySelectorAll('[role="tab"]')];

    function select(button) {
        for (const item of buttons) {
            const selected = item === button;
            item.setAttribute('aria-selected', String(selected));
            item.tabIndex = selected ? 0 : -1;
            const panel = document.getElementById(item.getAttribute('aria-controls'));
            if (panel) panel.hidden = !selected;
        }
    }

    for (const [index, button] of buttons.entries()) {
        button.addEventListener('click', () => select(button));
        button.addEventListener('keydown', (event) => {
            const targets = {
                ArrowLeft: (index - 1 + buttons.length) % buttons.length,
                ArrowRight: (index + 1) % buttons.length,
                Home: 0,
                End: buttons.length - 1,
            };
            if (!Object.hasOwn(targets, event.key)) return;

            event.preventDefault();
            const next = buttons[targets[event.key]];
            select(next);
            next.focus();
        });
    }
}

for (const carousel of document.querySelectorAll('[data-dasher-carousel]')) {
    const slides = [...carousel.querySelectorAll('[data-dasher-slide]')];
    const counter = carousel.querySelector('[data-dasher-carousel-counter]');

    for (const control of carousel.querySelectorAll('[data-dasher-carousel-step]')) {
        control.addEventListener('click', () => {
            const index = slides.findIndex((slide) => !slide.hidden);
            const next = (index + Number(control.dataset.dasherCarouselStep) + slides.length) % slides.length;
            slides.forEach((slide, position) => { slide.hidden = position !== next; });
            if (counter) counter.textContent = `${next + 1} / ${slides.length}`;
        });
    }
}

for (const toggle of document.querySelectorAll('[data-dasher-password-toggle]')) {
    const control = document.getElementById(toggle.getAttribute('aria-controls'));
    if (!(control instanceof HTMLInputElement)) continue;

    toggle.addEventListener('click', () => {
        const show = control.type === 'password';
        control.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(show));
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        toggle.querySelector('[data-dasher-password-show]').toggleAttribute('hidden', show);
        toggle.querySelector('[data-dasher-password-hide]').toggleAttribute('hidden', !show);
    });
}

for (const group of document.querySelectorAll('[data-dasher-otp]')) {
    const digits = [...group.querySelectorAll('[data-dasher-otp-digit]')];

    function distribute(value, index) {
        if (!value) return;

        const characters = [...value].slice(0, digits.length - index);
        characters.forEach((character, offset) => { digits[index + offset].value = character; });
        digits[Math.min(index + characters.length, digits.length - 1)].focus();
    }

    for (const [index, digit] of digits.entries()) {
        digit.addEventListener('input', () => {
            const value = digit.value.replace(/\D/g, '');
            digit.value = '';
            distribute(value, index);
        });

        digit.addEventListener('paste', (event) => {
            const value = event.clipboardData.getData('text').replace(/\D/g, '');
            event.preventDefault();
            distribute(value, index);
        });

        digit.addEventListener('keydown', (event) => {
            if (event.key === 'Backspace' && !digit.value && index > 0) {
                digits[index - 1].focus();
            }
        });
    }
}

for (const search of document.querySelectorAll('[data-dasher-search]')) {
    const dialog = search.closest('dialog');
    const results = [...dialog.querySelectorAll('[data-dasher-search-result]')];
    const empty = dialog.querySelector('[data-dasher-search-empty]');

    search.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && dialog.open) {
            event.preventDefault();
            dialog.close();
        }
    });

    for (const result of results) {
        result.addEventListener('click', (event) => {
            if (event.target.closest('a[href]')) dialog.close();
        });
    }

    search.addEventListener('input', () => {
        const query = search.value.trim().toLocaleLowerCase();
        for (const result of results) {
            result.hidden = !result.textContent.toLocaleLowerCase().includes(query);
        }
        if (empty) empty.hidden = results.some((result) => !result.hidden);
    });
}

const searchShortcut = document.querySelector('[data-dasher-search-shortcut]');
if (searchShortcut) {
    document.addEventListener('keydown', (event) => {
        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            searchShortcut.click();
        }
    });
}

for (const shortcut of document.querySelectorAll('[data-dasher-select-tab]')) {
    shortcut.addEventListener('click', () => {
        const tab = document.getElementById(shortcut.dataset.dasherSelectTab);
        if (tab) {
            tab.click();
            tab.focus();
        }
    });
}

for (const toggle of document.querySelectorAll('[data-dasher-read-all]')) {
    toggle.addEventListener('click', () => {
        const panel = toggle.closest('dialog');
        panel?.querySelectorAll('[data-dasher-unread]').forEach((marker) => marker.remove());
    });
}
