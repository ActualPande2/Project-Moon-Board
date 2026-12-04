const transitionOverlay = document.querySelector('[data-lobcorp-transition][data-arrival="false"]');
const arrivalOverlay = document.querySelector('[data-lobcorp-transition][data-arrival="true"]');

const wait = (duration) => new Promise((resolve) => window.setTimeout(resolve, duration));

const resetDepartureTransition = () => {
    if (!transitionOverlay) {
        return;
    }

    transitionOverlay.hidden = true;
    transitionOverlay.setAttribute('aria-hidden', 'true');
    transitionOverlay.classList.remove('is-powering-on', 'is-logo-blinking', 'is-booting', 'is-departing');
    delete transitionOverlay.dataset.active;
    document.body.removeAttribute('data-lobcorp-transitioning');

    const terminalStatus = transitionOverlay.querySelector('[data-terminal-status]');
    const progress = transitionOverlay.querySelector('.lobcorp-terminal__progress span');

    if (terminalStatus) {
        terminalStatus.textContent = 'Awaiting operator input.';
    }

    if (progress instanceof HTMLElement) {
        progress.style.removeProperty('width');
    }

    transitionOverlay.querySelectorAll('[data-boot-line]').forEach((line) => {
        line.hidden = true;
        line.classList.remove('is-visible', 'is-confirmed');

        const copy = line.querySelector('[data-line-copy]');
        const result = line.querySelector('[data-line-result]');

        if (copy instanceof HTMLElement) {
            copy.textContent = '';
        }

        if (result instanceof HTMLElement) {
            result.hidden = true;
        }
    });
};

window.addEventListener('pagehide', resetDepartureTransition);
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        resetDepartureTransition();
    }
});

const clearArrivalState = () => {
    const currentUrl = new URL(window.location.href);

    currentUrl.searchParams.delete('arrival');
    window.history.replaceState(window.history.state, '', currentUrl.pathname + currentUrl.search + currentUrl.hash);
};

if (arrivalOverlay) {
    clearArrivalState();

    window.setTimeout(() => {
        arrivalOverlay.remove();
        document.documentElement.removeAttribute('data-lobcorp-arrival');
    }, 550);
}

const isPlainNavigation = (event, anchor) => {
    return event.button === 0
        && !event.metaKey
        && !event.ctrlKey
        && !event.shiftKey
        && !event.altKey
        && !event.defaultPrevented
        && !anchor.hasAttribute('download')
        && (!anchor.target || anchor.target === '_self');
};

document.addEventListener('click', async (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const anchor = event.target.closest('[data-game-node="lobotomy"], [data-lobcorp-link]');

    if (!(anchor instanceof HTMLAnchorElement) || !isPlainNavigation(event, anchor)) {
        return;
    }

    if (anchor.matches('[data-game-node]') && anchor.dataset.interactive !== 'true') {
        return;
    }

    if (!transitionOverlay) {
        return;
    }

    event.preventDefault();

    if (transitionOverlay.dataset.active === 'true') {
        return;
    }

    transitionOverlay.dataset.active = 'true';
    transitionOverlay.hidden = false;
    transitionOverlay.setAttribute('aria-hidden', 'false');
    document.body.dataset.lobcorpTransitioning = 'true';
    transitionOverlay.getBoundingClientRect();

    const terminalStatus = transitionOverlay.querySelector('[data-terminal-status]');
    const progress = transitionOverlay.querySelector('.lobcorp-terminal__progress span');
    const bootLines = Array.from(transitionOverlay.querySelectorAll('[data-boot-line]'));

    requestAnimationFrame(() => {
        transitionOverlay.classList.add('is-powering-on');
    });

    try {
        await wait(250);
        transitionOverlay.classList.add('is-logo-blinking');
        await wait(150);
        transitionOverlay.classList.add('is-booting');

        for (const [index, line] of bootLines.entries()) {
            const copy = line.querySelector('[data-line-copy]');
            const result = line.querySelector('[data-line-result]');
            const message = copy?.dataset.lineCopy ?? '';

            line.hidden = false;
            line.classList.add('is-visible');

            if (copy instanceof HTMLElement) {
                copy.textContent = '';

                for (const character of message) {
                    copy.textContent += character;
                    await wait(4);
                }
            }

            await wait(20);

            if (result instanceof HTMLElement) {
                result.hidden = false;
                line.classList.add('is-confirmed');
            }

            if (progress instanceof HTMLElement) {
                progress.style.width = `${((index + 1) / bootLines.length) * 100}%`;
            }

            if (terminalStatus) {
                terminalStatus.textContent = `SYSTEM CHECK ${index + 1} OF ${bootLines.length} COMPLETE`;
            }

            if (index < bootLines.length - 1) {
                await wait(30);
            }
        }

        await wait(50);
        transitionOverlay.classList.add('is-departing');
        await wait(250);

        const destination = new URL(anchor.href, window.location.href);
        destination.searchParams.set('arrival', 'lobotomy');
        window.location.assign(destination.href);
    } catch {
        window.location.assign(anchor.href);
    }
});
