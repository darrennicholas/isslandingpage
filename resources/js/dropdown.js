const ENHANCED_ATTRIBUTE = 'data-global-dropdown-ready';

let openInstance = null;

const closeOpenDropdown = (restoreFocus = false) => {
    if (!openInstance) return;

    const { wrapper, trigger, panel } = openInstance;
    panel.hidden = true;
    wrapper.classList.remove('is-open');
    trigger.setAttribute('aria-expanded', 'false');

    if (restoreFocus) {
        trigger.focus();
    }

    openInstance = null;
};

const enhanceSelect = (select) => {
    if (!(select instanceof HTMLSelectElement) || select.multiple || select.hasAttribute(ENHANCED_ATTRIBUTE)) {
        return;
    }

    select.setAttribute(ENHANCED_ATTRIBUTE, 'true');

    const wrapper = document.createElement('span');
    wrapper.className = `global-dropdown ${select.className}`.trim();
    select.className = 'global-dropdown-native';
    select.setAttribute('tabindex', '-1');

    select.parentNode.insertBefore(wrapper, select);
    wrapper.appendChild(select);

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'global-dropdown-trigger';
    trigger.setAttribute('role', 'combobox');
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');

    const valueLabel = document.createElement('span');
    valueLabel.className = 'global-dropdown-value';

    const chevron = document.createElement('span');
    chevron.className = 'global-dropdown-chevron';
    chevron.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';

    trigger.append(valueLabel, chevron);
    wrapper.appendChild(trigger);

    const panel = document.createElement('div');
    panel.className = 'global-dropdown-panel';
    panel.setAttribute('role', 'listbox');
    panel.hidden = true;
    document.body.appendChild(panel);

    const options = [...select.options];
    let activeIndex = Math.max(select.selectedIndex, 0);

    options.forEach((option, index) => {
        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'global-dropdown-option';
        item.dataset.index = String(index);
        item.setAttribute('role', 'option');
        item.disabled = option.disabled;
        item.textContent = option.textContent.trim();
        item.addEventListener('click', () => chooseOption(index));
        panel.appendChild(item);
    });

    const selectedLabel = () => {
        const option = select.options[select.selectedIndex];
        return option ? option.textContent.trim() : '';
    };

    const sync = () => {
        const label = selectedLabel();
        valueLabel.textContent = label !== '' ? label : '—';
        valueLabel.classList.toggle('is-placeholder', select.value === '' || label === '');
        trigger.disabled = select.disabled;
        trigger.setAttribute('aria-label', label !== '' ? label : select.name);

        panel.querySelectorAll('.global-dropdown-option').forEach((item, index) => {
            const selected = index === select.selectedIndex;
            item.classList.toggle('is-selected', selected);
            item.setAttribute('aria-selected', String(selected));
        });
    };

    const setActiveOption = (index) => {
        const items = [...panel.querySelectorAll('.global-dropdown-option')];
        if (items.length === 0) return;

        activeIndex = Math.max(0, Math.min(index, items.length - 1));

        items.forEach((item, itemIndex) => {
            item.classList.toggle('is-active', itemIndex === activeIndex);
        });

        items[activeIndex].scrollIntoView({
            block: 'nearest',
            behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
        });
    };

    const positionPanel = () => {
        const rect = trigger.getBoundingClientRect();
        const gap = 6;
        const viewportPadding = 12;
        const availableBelow = window.innerHeight - rect.bottom - gap - viewportPadding;
        const availableAbove = rect.top - gap - viewportPadding;
        const openAbove = availableBelow < 180 && availableAbove > availableBelow;
        const maxHeight = Math.max(120, Math.min(288, openAbove ? availableAbove : availableBelow));

        panel.style.width = `${rect.width}px`;
        panel.style.left = `${Math.max(viewportPadding, Math.min(rect.left, window.innerWidth - rect.width - viewportPadding))}px`;
        panel.style.maxHeight = `${maxHeight}px`;

        if (openAbove) {
            panel.style.top = 'auto';
            panel.style.bottom = `${window.innerHeight - rect.top + gap}px`;
        } else {
            panel.style.bottom = 'auto';
            panel.style.top = `${rect.bottom + gap}px`;
        }
    };

    const open = () => {
        if (select.disabled) return;
        if (openInstance && openInstance.trigger !== trigger) {
            closeOpenDropdown();
        }

        panel.hidden = false;
        wrapper.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
        positionPanel();
        setActiveOption(select.selectedIndex >= 0 ? select.selectedIndex : 0);
        openInstance = { wrapper, trigger, panel };
    };

    const close = (restoreFocus = false) => {
        if (openInstance?.trigger !== trigger) return;
        closeOpenDropdown(restoreFocus);
    };

    const chooseOption = (index) => {
        const option = select.options[index];
        if (!option || option.disabled) return;

        if (select.selectedIndex !== index) {
            select.selectedIndex = index;
            select.dispatchEvent(new Event('change', { bubbles: true }));
        } else {
            sync();
        }

        close(true);
    };

    trigger.addEventListener('click', () => {
        if (openInstance?.trigger === trigger) {
            close();
        } else {
            open();
        }
    });

    trigger.addEventListener('keydown', (event) => {
        const isOpen = openInstance?.trigger === trigger;

        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            if (!isOpen) {
                open();
                return;
            }
            setActiveOption(activeIndex + (event.key === 'ArrowDown' ? 1 : -1));
            return;
        }

        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            if (!isOpen) {
                open();
                return;
            }
            chooseOption(activeIndex);
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            close(true);
            return;
        }

        if (event.key === 'Tab') {
            close();
        }
    });

    select.addEventListener('change', sync);
    select.addEventListener('invalid', () => trigger.focus());

    if (select.id) {
        document.querySelectorAll(`label[for="${CSS.escape(select.id)}"]`).forEach((label) => {
            label.addEventListener('click', (event) => {
                event.preventDefault();
                open();
                trigger.focus();
            });
        });
    }

    sync();
};

const enhanceAll = (root = document) => {
    if (root instanceof HTMLSelectElement) {
        enhanceSelect(root);
        return;
    }

    root.querySelectorAll?.('select').forEach(enhanceSelect);
};

window.GlobalDropdown = {
    enhanceAll,
    closeAll: () => closeOpenDropdown(),
    refreshAll: () => document.querySelectorAll(`[${ENHANCED_ATTRIBUTE}]`).forEach((select) => select.dispatchEvent(new Event('change', { bubbles: false }))),
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => enhanceAll());
} else {
    enhanceAll();
}

new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
        mutation.addedNodes.forEach((node) => {
            if (node.nodeType === Node.ELEMENT_NODE) {
                enhanceAll(node);
            }
        });
    });
}).observe(document.body, { childList: true, subtree: true });

document.addEventListener('click', (event) => {
    if (!openInstance) return;
    if (openInstance.wrapper.contains(event.target) || openInstance.panel.contains(event.target)) return;
    closeOpenDropdown();
});

document.addEventListener('reset', (event) => {
    setTimeout(() => {
        event.target.querySelectorAll?.(`select[${ENHANCED_ATTRIBUTE}]`).forEach((select) => {
            select.dispatchEvent(new Event('change', { bubbles: false }));
        });
    });
}, true);

window.addEventListener('resize', () => {
    if (!openInstance) return;
    closeOpenDropdown();
});

window.addEventListener('scroll', (event) => {
    if (!openInstance) return;
    if (event.target instanceof Node && openInstance.panel.contains(event.target)) return;
    closeOpenDropdown();
}, true);
