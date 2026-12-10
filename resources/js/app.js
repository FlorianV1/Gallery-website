const albumItems = document.getElementById('album-items');

if (albumItems) {
    initLightbox(JSON.parse(albumItems.textContent), document.getElementById('lightbox'));
}

/**
 * Saving a photo:
 * - iOS/iPadOS: a download lands in Files, where people never find it. The share sheet's
 *   "Save Image"/"Save Video" puts it in Photos, so we hand the file to navigator.share().
 *   Safari only allows share() right after a tap, so the file is fetched ahead of time
 *   (once a photo has been on screen for a moment) and shared instantly on tap.
 * - Everywhere else: a plain download link. Android drops it in Downloads, which the gallery app shows.
 */
function initLightbox(items, dialog) {
    const stage = dialog.querySelector('[data-stage]');
    const counter = dialog.querySelector('[data-counter]');
    const save = dialog.querySelector('[data-save]');
    const saveLabel = dialog.querySelector('[data-save-label]');
    const isIOS = /iP(hone|ad|od)/.test(navigator.userAgent)
        || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const canShareFiles = isIOS && typeof navigator.canShare === 'function';

    let index = 0;
    let prepared = null; // { index, file }
    let prepareTimer = null;
    let prepareAbort = null;

    function show(next) {
        index = (next + items.length) % items.length;
        const item = items[index];

        const media = document.createElement(item.video ? 'video' : 'img');
        media.src = item.src;
        if (item.video) {
            Object.assign(media, { controls: true, playsInline: true, autoplay: true });
        } else {
            media.alt = '';
        }
        stage.replaceChildren(media);

        counter.textContent = `${index + 1} / ${items.length}`;
        save.href = item.download;
        save.setAttribute('download', item.name);
        saveLabel.textContent = 'Save';

        prepared = null;
        clearTimeout(prepareTimer);
        prepareAbort?.abort();
        // Wait a beat so swiping through doesn't download every original on mobile data. Videos are big: only on tap.
        if (canShareFiles && !item.video) {
            prepareTimer = setTimeout(() => prepare(index).catch(() => {}), 1200);
        }

        // Warm up the neighbours so swiping feels instant.
        [index + 1, index - 1].forEach((n) => {
            const neighbour = items[(n + items.length) % items.length];
            if (!neighbour.video) new Image().src = neighbour.src;
        });
    }

    async function prepare(i) {
        if (prepared?.index === i) return prepared.file;

        prepareAbort = new AbortController();
        const item = items[i];
        const response = await fetch(item.download, { signal: prepareAbort.signal });
        if (!response.ok) throw new Error(`Download failed: ${response.status}`);
        const blob = await response.blob();
        const file = new File([blob], item.name, { type: blob.type || item.mime });

        if (index === i) prepared = { index: i, file };
        return file;
    }

    save.addEventListener('click', async (event) => {
        if (!canShareFiles) return; // Regular download link does the work.
        event.preventDefault();

        const i = index;
        const item = items[i];

        if (prepared?.index !== i) {
            saveLabel.textContent = 'Preparing…';
            try {
                await prepare(i);
            } catch (error) {
                if (error.name !== 'AbortError') window.location.href = item.download;
                return;
            }
            // Too late for share() now: Safari needs a fresh tap.
            if (index === i) saveLabel.textContent = 'Tap to save';
            return;
        }

        if (!navigator.canShare({ files: [prepared.file] })) {
            window.location.href = item.download;
            return;
        }

        try {
            await navigator.share({ files: [prepared.file] });
        } catch (error) {
            if (error.name !== 'AbortError') window.location.href = item.download;
        }
    });

    function open(i) {
        document.documentElement.style.overflow = 'hidden';
        dialog.showModal();
        show(i);
    }

    dialog.addEventListener('close', () => {
        document.documentElement.style.overflow = '';
        clearTimeout(prepareTimer);
        prepareAbort?.abort();
        stage.replaceChildren(); // Stops a playing video.
    });

    document.querySelectorAll('[data-open]').forEach((button) => {
        button.addEventListener('click', () => open(Number(button.dataset.open)));
    });
    dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close());
    dialog.querySelector('[data-prev]').addEventListener('click', () => show(index - 1));
    dialog.querySelector('[data-next]').addEventListener('click', () => show(index + 1));

    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') show(index - 1);
        if (event.key === 'ArrowRight') show(index + 1);
    });

    let touchStartX = null;
    stage.addEventListener('touchstart', (event) => {
        touchStartX = event.touches.length === 1 ? event.touches[0].clientX : null; // Ignore pinch-zoom.
    }, { passive: true });
    stage.addEventListener('touchend', (event) => {
        if (touchStartX === null) return;
        const distance = event.changedTouches[0].clientX - touchStartX;
        if (Math.abs(distance) > 50) show(index + (distance < 0 ? 1 : -1));
        touchStartX = null;
    });
}
