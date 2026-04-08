import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/**
 * Update a media-select field: hidden input, background preview, logo preview.
 * Dispatches a custom event so the Alpine component can update its own state.
 *
 * @param {string} targetId
 * @param {string} url
 */
function setMediaField(targetId, url) {
    const input = document.getElementById(targetId);
    const bgPreview = document.getElementById(`${targetId}_preview`);
    const logoPreview = document.getElementById(`${targetId}_logo_preview`);

    if (!input) {
        return;
    }

    input.value = url || '';

    if (bgPreview) {
        bgPreview.src = url || '';
    }

    if (logoPreview) {
        logoPreview.src = url || '';
    }

    // Notify the Alpine x-data component to update its hasLogo state.
    // Must dispatch on window: Alpine's @event.window listens on window,
    // and CustomEvents don't bubble up to window when dispatched on document.
    window.dispatchEvent(new CustomEvent('media-select-changed', {
        detail: { id: targetId, url: url || '' },
    }));
}

/**
 * Media select buttons — event delegation so it survives Alpine x-if re-renders.
 * No DOMContentLoaded needed: Vite injects this as type="module" which is already deferred.
 */
document.addEventListener('click', (e) => {
    const selectBtn = e.target.closest('.js-media-select');

    if (selectBtn) {
        const targetId = selectBtn.dataset.target;
        const frame = wp.media({
            title: 'Choisir une image',
            button: { text: 'Utiliser cette image' },
            library: { type: 'image' },
            multiple: false,
        });

        frame.on('select', () => {
            const attachment = frame.state().get('selection').first().toJSON();
            setMediaField(targetId, attachment.url || '');
        });

        frame.open();
        return;
    }

    const clearBtn = e.target.closest('.js-media-clear');

    if (clearBtn) {
        setMediaField(clearBtn.dataset.target, '');
    }
});
