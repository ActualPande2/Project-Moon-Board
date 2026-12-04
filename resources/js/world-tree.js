const worldPage = document.querySelector('[data-world-page]');

if (worldPage) {
    const treeLayers = Array.from(document.querySelectorAll('[data-tree-layer]'));
    const gameNodes = Array.from(document.querySelectorAll('[data-game-node]'));
    const gameDetails = Array.from(document.querySelectorAll('[data-game-details]'));
    const detailImages = Array.from(document.querySelectorAll('[data-detail-image]'));
    const worldStatus = document.querySelector('[data-world-status]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const pause = (duration) => new Promise((resolve) => window.setTimeout(resolve, duration));

    const setStatus = (message) => {
        if (worldStatus) {
            worldStatus.textContent = message;
        }
    };

    const enableNode = (node) => {
        node.dataset.interactive = 'true';
        node.removeAttribute('aria-disabled');
        node.removeAttribute('tabindex');
    };

    const revealNode = (node) => {
        node.classList.add('is-revealed');
        enableNode(node);
    };

    const positionGameDetails = (node) => {
        const details = gameDetails.find((banner) => banner.dataset.gameDetails === node.dataset.gameNode);

        if (!details) {
            return;
        }

        const nodeBounds = node.getBoundingClientRect();
        const nodeCenterY = nodeBounds.top + nodeBounds.height / 2;
        const inwardOffset = Math.min(window.innerHeight * 0.035, 36);
        const lowerBannerOffset = Math.min(window.innerHeight * 0.055, 52);
        const gameOffset = node.dataset.gameNode === 'limbus'
            ? inwardOffset
            : node.dataset.gameNode === 'lobotomy'
                ? -lowerBannerOffset
                : 0;

        details.style.setProperty('--game-banner-y', nodeCenterY + gameOffset + 'px');
    };

    const showGameDetails = (node) => {
        const activeBanner = gameDetails.find((banner) => banner.dataset.gameDetails === node.dataset.gameNode);

        if (!activeBanner) {
            return;
        }

        if (worldPage.dataset.activeGame === node.dataset.gameNode) {
            return;
        }

        positionGameDetails(node);
        worldPage.dataset.activeGame = node.dataset.gameNode;
        gameDetails.forEach((banner) => {
            const isActive = banner === activeBanner;

            banner.classList.toggle('is-active', isActive);
            banner.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        });

        const detailImage = activeBanner.querySelector('[data-detail-image]');

        if (detailImage && !detailImage.getAttribute('src')) {
            detailImage.setAttribute('src', detailImage.dataset.detailImage);
        } else if (detailImage?.complete && detailImage.naturalWidth > 0) {
            detailImage.classList.add('is-loaded');
        }
    };

    const hideGameDetails = (node) => {
        if (document.activeElement === node || node.matches(':hover')) {
            return;
        }

        clearGameDetails();
    };

    const clearGameDetails = () => {
        worldPage.removeAttribute('data-active-game');
        gameDetails.forEach((banner) => {
            banner.classList.remove('is-active');
            banner.setAttribute('aria-hidden', 'true');
        });
    };

    const resetGameDetails = () => {
        const focusedNode = gameNodes.find((node) => document.activeElement === node);
        focusedNode?.blur();
        clearGameDetails();
    };

    window.addEventListener('pagehide', resetGameDetails);
    window.addEventListener('pageshow', resetGameDetails);

    detailImages.forEach((image) => {
        image.addEventListener('load', () => {
            image.classList.add('is-loaded');
        });

        image.addEventListener('error', () => {
            image.classList.remove('is-loaded');
        });

        if (image.complete && image.naturalWidth > 0) {
            image.classList.add('is-loaded');
        }
    });

    const unlockNodes = () => {
        worldPage.dataset.ready = 'true';
        worldPage.setAttribute('aria-busy', 'false');
        gameNodes.forEach((node) => {
            enableNode(node);
        });
        setStatus('Choose a world');
    };

    gameNodes.forEach((node) => {
        node.addEventListener('pointerenter', () => showGameDetails(node));
        node.addEventListener('pointerleave', () => hideGameDetails(node));
        node.addEventListener('focus', () => showGameDetails(node));
        node.addEventListener('blur', () => hideGameDetails(node));
        node.addEventListener('click', (event) => {
            if (node.dataset.interactive !== 'true') {
                event.preventDefault();
            }
        });
    });

    window.addEventListener('resize', () => {
        const activeNode = gameNodes.find((node) => node.dataset.gameNode === worldPage.dataset.activeGame);

        if (activeNode) {
            positionGameDetails(activeNode);
        }
    });

    const loadLayer = async (element) => {
        const response = await fetch(element.dataset.source);

        if (!response.ok) {
            throw new Error('Unable to load a tree layer.');
        }

        const svgDocument = new DOMParser().parseFromString(await response.text(), 'image/svg+xml');
        const svg = svgDocument.querySelector('svg');

        if (!svg || svgDocument.querySelector('parsererror')) {
            throw new Error('The tree layer is not valid SVG.');
        }

        const artwork = document.importNode(svg, true);
        artwork.setAttribute('preserveAspectRatio', 'xMidYMid meet');
        artwork.setAttribute('focusable', 'false');
        artwork.setAttribute('aria-hidden', 'true');
        artwork.classList.add('tree-artwork');

        const paths = Array.from(artwork.querySelectorAll('path'));

        if (paths.length === 0) {
            throw new Error('The tree layer contains no paths.');
        }

        paths.forEach((path) => {
            const length = path.getTotalLength();
            path.style.strokeDasharray = length + 'px';
            path.style.strokeDashoffset = length + 'px';
        });

        element.replaceChildren(artwork);

        return { element, paths };
    };

    const drawLayer = (layer, duration, node) => {
        const animations = layer.paths.map((path) => {
            const length = path.getTotalLength();
            const animation = path.animate(
                [
                    { strokeDashoffset: length + 'px' },
                    { strokeDashoffset: '0px' },
                ],
                {
                    duration,
                    easing: 'cubic-bezier(0.38, 0.02, 0.22, 1)',
                    fill: 'forwards',
                },
            );

            return animation.finished.then(() => {
                path.style.strokeDashoffset = '0';
                animation.cancel();
            });
        });

        const nodeAppearance = pause(duration * 0.15).then(() => {
            revealNode(node);
        });

        return {
            drawing: Promise.all(animations),
            nodeAppearance,
        };
    };

    const showStaticTree = () => {
        treeLayers.forEach((element) => {
            const image = new Image();
            image.src = element.dataset.source;
            image.alt = '';
            image.className = 'tree-fallback';
            element.replaceChildren(image);
        });
    };

    const start = async () => {
        const loadedLayers = await Promise.all(
            treeLayers.map(async (element) => {
                try {
                    return await loadLayer(element);
                } catch {
                    return null;
                }
            }),
        );

        document.body.dataset.state = 'awakening';
        await pause(360);

        if (loadedLayers.some((layer) => layer === null)) {
            showStaticTree();
            gameNodes.forEach(revealNode);
            document.body.dataset.navigationReady = 'true';
            document.body.dataset.state = 'ready';
            unlockNodes();

            return;
        }

        const layerByName = new Map(
            treeLayers.map((element, index) => [element.dataset.treeLayer, loadedLayers[index]]),
        );

        const growth = [
            { name: 'roots', node: 'lobotomy', duration: 3000, status: 'Awakening the roots' },
            { name: 'trunk', node: 'ruina', duration: 4000, status: 'The trunk is taking shape' },
            { name: 'branches', node: 'limbus', duration: 5000, status: 'Reaching for the branches' },
        ];

        const activeDrawings = [];

        for (const stage of growth) {
            setStatus(stage.status);

            const node = document.querySelector('[data-game-node="' + stage.node + '"]');
            const duration = reducedMotion.matches ? Math.round(stage.duration * 0.68) : stage.duration;
            const stageAnimation = drawLayer(layerByName.get(stage.name), duration, node);

            activeDrawings.push(stageAnimation.drawing);
            await stageAnimation.nodeAppearance;
            await pause(80);

            if (stage.name === 'branches') {
                document.body.dataset.navigationReady = 'true';
            }
        }

        await Promise.all(activeDrawings);
        document.body.dataset.state = 'ready';
        unlockNodes();
    };

    start().catch(() => {
        showStaticTree();
        document.body.dataset.navigationReady = 'true';
        document.body.dataset.state = 'ready';
        gameNodes.forEach(revealNode);
        unlockNodes();
    });
}
