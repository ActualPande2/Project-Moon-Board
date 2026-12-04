const authExperience = document.querySelector('[data-auth-experience]');

if (authExperience) {
    const authDialog = authExperience.querySelector('.auth-dialog');
    const authForms = Array.from(authExperience.querySelectorAll('[data-auth-form]'));
    const authSwitchControls = Array.from(document.querySelectorAll('[data-auth-switch]'));
    const authFormByMode = new Map(authForms.map((form) => [form.dataset.authForm, form]));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const modeFadeDuration = reducedMotion.matches ? 180 : 260;
    const dialogFadeDuration = reducedMotion.matches ? 180 : 300;
    let activeMode = authExperience.dataset.authMode;
    let shouldReturnWithBack = false;
    let returnFocusTarget = null;
    let modeSwitchTimer = null;
    let isSwitchingMode = false;
    let isClosingDialog = false;
    let closeTimer = null;

    const isDialogOpen = () => authExperience.dataset.authOpen === 'true';

    const updateAuthAddress = (mode, { push = false, removeMode = false } = {}) => {
        const url = new URL(window.location.href);

        if (removeMode) {
            url.searchParams.delete('auth');
        } else {
            url.searchParams.set('auth', mode);
        }

        const nextState = {
            authPanel: !removeMode && shouldReturnWithBack,
            authMode: removeMode ? null : mode,
        };

        if (push) {
            window.history.pushState(nextState, '', url);
        } else {
            window.history.replaceState(nextState, '', url);
        }
    };

    const updateSwitchControls = (mode) => {
        authSwitchControls.forEach((control) => {
            const isActive = control.dataset.authSwitch === mode;

            control.classList.toggle('is-active', isActive);

            if (control instanceof HTMLButtonElement) {
                control.setAttribute('aria-pressed', String(isActive));
            }
        });
    };

    const activateForm = (mode) => {
        authForms.forEach((form) => {
            const isActive = form.dataset.authForm === mode;

            form.classList.toggle('is-active', isActive);
            form.setAttribute('aria-hidden', String(!isActive));
        });
    };

    const changeMode = (mode, { updateAddress = true, instant = false } = {}) => {
        if (!authFormByMode.has(mode) || isClosingDialog || (isSwitchingMode && !instant)) {
            return;
        }

        if (mode === activeMode && !instant) {
            return;
        }

        if (modeSwitchTimer !== null) {
            window.clearTimeout(modeSwitchTimer);
            modeSwitchTimer = null;
        }

        const currentForm = authFormByMode.get(activeMode);
        const nextForm = authFormByMode.get(mode);

        activeMode = mode;
        authExperience.dataset.authMode = mode;
        updateSwitchControls(mode);
        document.title = mode === 'register' ? 'Create an account' : 'Log in';

        if (updateAddress && isDialogOpen()) {
            updateAuthAddress(mode);
        }

        if (instant || !isDialogOpen() || !currentForm || currentForm === nextForm) {
            isSwitchingMode = false;
            activateForm(mode);

            return;
        }

        isSwitchingMode = true;
        currentForm.classList.remove('is-active');
        currentForm.setAttribute('aria-hidden', 'true');

        modeSwitchTimer = window.setTimeout(() => {
            activateForm(mode);
            isSwitchingMode = false;
            modeSwitchTimer = null;
        }, modeFadeDuration);
    };

    const setDialogOpen = (isOpen) => {
        authExperience.dataset.authOpen = String(isOpen);
        authExperience.setAttribute('aria-hidden', String(!isOpen));
        authExperience.setAttribute('aria-busy', 'false');
        authDialog.setAttribute('aria-hidden', String(!isOpen));

        if (isOpen) {
            authDialog.removeAttribute('inert');
        } else {
            authDialog.setAttribute('inert', '');
        }
    };

    const focusActiveForm = () => {
        const activeForm = authFormByMode.get(activeMode);
        const firstInput = activeForm?.querySelector('input');

        firstInput?.focus({ preventScroll: true });
    };

    const closeDialog = ({ fromHistory = false } = {}) => {
        if (!isDialogOpen() || isClosingDialog) {
            return;
        }

        isClosingDialog = true;

        if (modeSwitchTimer !== null) {
            window.clearTimeout(modeSwitchTimer);
            modeSwitchTimer = null;
        }

        isSwitchingMode = false;
        setDialogOpen(false);

        if (!fromHistory && shouldReturnWithBack && window.history.state?.authPanel === true) {
            window.history.back();
        } else if (!fromHistory) {
            updateAuthAddress(null, { removeMode: true });
        }

        shouldReturnWithBack = false;
        closeTimer = window.setTimeout(() => {
            isClosingDialog = false;
            closeTimer = null;
            returnFocusTarget?.focus({ preventScroll: true });
            returnFocusTarget = null;
        }, dialogFadeDuration);
    };

    const openDialog = (mode, trigger, { fromLocation = false } = {}) => {
        if (isClosingDialog || !authFormByMode.has(mode)) {
            return;
        }

        if (isDialogOpen()) {
            changeMode(mode);

            return;
        }

        if (closeTimer !== null) {
            window.clearTimeout(closeTimer);
            closeTimer = null;
            isClosingDialog = false;
        }

        returnFocusTarget = trigger instanceof HTMLElement ? trigger : null;
        shouldReturnWithBack = false;
        changeMode(mode, { updateAddress: false, instant: true });
        setDialogOpen(true);

        if (!fromLocation) {
            const url = new URL(window.location.href);
            const hasAuthMode = url.searchParams.has('auth');

            shouldReturnWithBack = !hasAuthMode;
            updateAuthAddress(mode, { push: shouldReturnWithBack });
        } else {
            shouldReturnWithBack = window.history.state?.authPanel === true;
        }

        window.requestAnimationFrame(focusActiveForm);
    };

    const requestedModeFromLocation = () => {
        const requestedMode = new URL(window.location.href).searchParams.get('auth');

        return authFormByMode.has(requestedMode) ? requestedMode : null;
    };

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const closeControl = event.target.closest('[data-auth-close]');

        if (closeControl) {
            closeDialog();

            return;
        }

        const switchControl = event.target.closest('[data-auth-switch]');

        if (!switchControl) {
            return;
        }

        event.preventDefault();

        if (isClosingDialog || isSwitchingMode) {
            return;
        }

        if (isDialogOpen()) {
            changeMode(switchControl.dataset.authSwitch);
        } else {
            openDialog(switchControl.dataset.authSwitch, switchControl);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeDialog();
        }
    });

    window.addEventListener('popstate', () => {
        if (isClosingDialog) {
            return;
        }

        const requestedMode = requestedModeFromLocation();

        if (!requestedMode) {
            shouldReturnWithBack = false;
            closeDialog({ fromHistory: true });

            return;
        }

        if (isDialogOpen()) {
            changeMode(requestedMode, { updateAddress: false, instant: true });
        } else {
            openDialog(requestedMode, null, { fromLocation: true });
        }
    });

    updateSwitchControls(activeMode);

    if (isDialogOpen()) {
        setDialogOpen(true);
        window.requestAnimationFrame(focusActiveForm);
    }
}
