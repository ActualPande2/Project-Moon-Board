import './world-tree.js';
import './auth-panel.js';
import './lobcorp-transition.js';

document.querySelectorAll('[data-admin-tag-edit]').forEach((button) => {
    if (!(button instanceof HTMLButtonElement)) {
        return;
    }

    const tagId = button.dataset.adminTagEdit;
    const editForm = tagId ? document.getElementById(`edit-tag-${tagId}`) : null;
    const cancelButton = tagId ? document.querySelector(`[data-admin-tag-cancel="${tagId}"]`) : null;
    const nameInput = editForm?.querySelector('input[name="name"]');

    if (!(editForm instanceof HTMLFormElement) || !(nameInput instanceof HTMLInputElement)) {
        return;
    }

    const originalName = nameInput.value;

    button.addEventListener('click', () => {
        const isOpening = editForm.hidden;
        editForm.hidden = !isOpening;
        button.setAttribute('aria-expanded', String(isOpening));

        if (isOpening) {
            nameInput.focus();
        }
    });

    if (cancelButton instanceof HTMLButtonElement) {
        cancelButton.addEventListener('click', () => {
            nameInput.value = originalName;
            editForm.hidden = true;
            button.setAttribute('aria-expanded', 'false');
        });
    }
});

const profileDialog = document.querySelector('[data-profile-dialog]');

if (profileDialog instanceof HTMLDialogElement) {
    const openButton = document.querySelector('[data-profile-dialog-open]');
    const closeButtons = Array.from(profileDialog.querySelectorAll('[data-profile-dialog-close]'));

    if (openButton instanceof HTMLButtonElement) {
        openButton.setAttribute('aria-haspopup', 'dialog');
        openButton.setAttribute('aria-controls', profileDialog.id);
        openButton.setAttribute('aria-expanded', 'false');
        openButton.addEventListener('click', () => {
            profileDialog.showModal();
            openButton.setAttribute('aria-expanded', 'true');
        });

    }

    profileDialog.addEventListener('close', () => {
        if (openButton instanceof HTMLButtonElement) {
            openButton.setAttribute('aria-expanded', 'false');
        }

        profileDialog.querySelectorAll('[data-password-toggle]').forEach((button) => {
            const passwordInputId = button.getAttribute('aria-controls');
            const passwordInput = passwordInputId ? document.getElementById(passwordInputId) : null;

            if (passwordInput instanceof HTMLInputElement) {
                passwordInput.value = '';
                passwordInput.type = 'password';
            }

            button.setAttribute('aria-label', 'Show password');
            button.querySelector('[data-eye-open]')?.removeAttribute('hidden');
            button.querySelector('[data-eye-closed]')?.setAttribute('hidden', '');
        });
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            profileDialog.close();
        });
    });

    profileDialog.addEventListener('click', (event) => {
        if (event.target !== profileDialog) {
            return;
        }

        const bounds = profileDialog.getBoundingClientRect();
        const clickedBackdrop = event.clientX < bounds.left
            || event.clientX > bounds.right
            || event.clientY < bounds.top
            || event.clientY > bounds.bottom;

        if (clickedBackdrop) {
            profileDialog.close();
        }
    });

    if (profileDialog.hasAttribute('data-profile-open-on-load')) {
        profileDialog.showModal();
    }
}

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    if (!(button instanceof HTMLButtonElement)) {
        return;
    }

    const passwordInputId = button.getAttribute('aria-controls');
    const passwordInput = passwordInputId ? document.getElementById(passwordInputId) : null;
    const openEye = button.querySelector('[data-eye-open]');
    const closedEye = button.querySelector('[data-eye-closed]');

    if (!(passwordInput instanceof HTMLInputElement)) {
        return;
    }

    button.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'text';
        passwordInput.type = isVisible ? 'password' : 'text';
        button.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');

        if (openEye instanceof SVGElement) {
            openEye.toggleAttribute('hidden', !isVisible);
        }

        if (closedEye instanceof SVGElement) {
            closedEye.toggleAttribute('hidden', isVisible);
        }
    });
});

const reportDialog = document.querySelector('[data-report-dialog]');

if (reportDialog instanceof HTMLDialogElement) {
    const reportForm = reportDialog.querySelector('form');
    const reportableTypeInput = reportDialog.querySelector('[data-reportable-type-input]');
    const reportableIdInput = reportDialog.querySelector('[data-reportable-id-input]');
    const reportLabel = reportDialog.querySelector('[data-report-label]');
    const closeButtons = Array.from(reportDialog.querySelectorAll('[data-report-close]'));

    if (
        reportForm instanceof HTMLFormElement
        && reportableTypeInput instanceof HTMLInputElement
        && reportableIdInput instanceof HTMLInputElement
        && reportLabel instanceof HTMLElement
    ) {
        document.querySelectorAll('[data-report-open]').forEach((button) => {
            if (!(button instanceof HTMLButtonElement)) {
                return;
            }

            button.addEventListener('click', () => {
                reportableTypeInput.value = button.dataset.reportableType ?? '';
                reportableIdInput.value = button.dataset.reportableId ?? '';
                reportLabel.textContent = button.dataset.reportLabel ?? 'content';
                button.closest('details')?.removeAttribute('open');
                reportDialog.showModal();
            });
        });

        closeButtons.forEach((button) => {
            button.addEventListener('click', () => {
                reportDialog.close();
            });
        });

        reportDialog.addEventListener('close', () => {
            reportForm.reset();
            reportableTypeInput.value = '';
            reportableIdInput.value = '';
            reportForm.querySelector('[name="reason"]').value = '';
            reportForm.querySelector('[name="details"]').value = '';
            reportLabel.textContent = 'content';
        });

        reportDialog.addEventListener('click', (event) => {
            if (event.target !== reportDialog) {
                return;
            }

            const bounds = reportDialog.getBoundingClientRect();
            const clickedBackdrop = event.clientX < bounds.left
                || event.clientX > bounds.right
                || event.clientY < bounds.top
                || event.clientY > bounds.bottom;

            if (clickedBackdrop) {
                reportDialog.close();
            }
        });

        if (reportDialog.hasAttribute('data-report-open-on-load')) {
            reportLabel.textContent = reportableTypeInput.value === 'thread' ? 'post' : 'content';
            reportDialog.showModal();
        }
    }
}

document.querySelectorAll('[data-tag-picker]').forEach((picker) => {
    const dialog = picker.querySelector('[data-tag-dialog]');
    const openButton = picker.querySelector('[data-tag-picker-open]');
    const cancelButtons = Array.from(picker.querySelectorAll('[data-tag-picker-cancel]'));
    const doneButton = picker.querySelector('[data-tag-picker-done]');
    const triggerLabel = picker.querySelector('[data-tag-picker-trigger-label]');

    if (
        !(dialog instanceof HTMLDialogElement)
        || !(openButton instanceof HTMLButtonElement)
        || !(doneButton instanceof HTMLButtonElement)
    ) {
        return;
    }

    const getSelectedTag = () => dialog.querySelector('input[name="tag_id"]:checked');
    let savedTagId = getSelectedTag()?.value ?? '';

    const updateSelection = (input) => {
        if (!(input instanceof HTMLInputElement) || !triggerLabel) {
            return;
        }

        if (input.value === '') {
            triggerLabel.textContent = 'Add tags';
            return;
        }

        const tagName = input.closest('.discussion-tag-picker__option')?.querySelector('[data-tag-label]')?.textContent?.trim();

        if (tagName) {
            triggerLabel.textContent = tagName;
        }
    };

    const restoreSavedTag = () => {
        const savedInput = Array.from(dialog.querySelectorAll('input[name="tag_id"]'))
            .find((input) => input instanceof HTMLInputElement && input.value === savedTagId);

        if (savedInput instanceof HTMLInputElement) {
            savedInput.checked = true;
            updateSelection(savedInput);
        }
    };

    const cancelPicker = () => {
        restoreSavedTag();
        dialog.close();
    };

    openButton.setAttribute('aria-haspopup', 'dialog');
    openButton.setAttribute('aria-expanded', 'false');
    openButton.addEventListener('click', () => {
        savedTagId = getSelectedTag()?.value ?? '';
        dialog.showModal();
        openButton.setAttribute('aria-expanded', 'true');
    });

    cancelButtons.forEach((button) => {
        button.addEventListener('click', () => {
            cancelPicker();
        });
    });

    doneButton.addEventListener('click', () => {
        savedTagId = getSelectedTag()?.value ?? '';
        dialog.close();
    });

    dialog.addEventListener('cancel', restoreSavedTag);
    dialog.addEventListener('close', () => {
        openButton.setAttribute('aria-expanded', 'false');
    });

    dialog.addEventListener('click', (event) => {
        if (event.target !== dialog) {
            return;
        }

        const bounds = dialog.getBoundingClientRect();
        const clickedBackdrop = event.clientX < bounds.left
            || event.clientX > bounds.right
            || event.clientY < bounds.top
            || event.clientY > bounds.bottom;

        if (clickedBackdrop) {
            cancelPicker();
        }
    });

    dialog.querySelectorAll('input[name="tag_id"]').forEach((input) => {
        input.addEventListener('change', () => {
            if (input instanceof HTMLInputElement && input.checked) {
                updateSelection(input);
            }
        });
    });
});

// Keep the top-level composer and each nested comment's reply/edit forms collapsed
// until the matching action is selected.
const getCommentForms = (comment) => Array.from(comment.querySelectorAll('[data-comment-form]'))
    .filter((form) => form.closest('[data-comment-owner]') === comment);

document.addEventListener('click', (event) => {
    const target = event.target;

    if (!(target instanceof Element)) {
        return;
    }

    const openButton = target.closest('[data-comment-form-open]');

    if (openButton instanceof HTMLButtonElement) {
        const formType = openButton.dataset.commentFormOpen;
        let form = null;

        if (formType === 'new') {
            const composer = openButton.closest('[data-comment-composer]');

            if (composer) {
                form = composer.querySelector('[data-comment-form="new"]');
                openButton.hidden = true;
            }
        } else {
            const comment = openButton.closest('[data-comment-owner]');

            if (comment) {
                const forms = getCommentForms(comment);
                form = forms.find((candidate) => candidate.dataset.commentForm === formType) ?? null;

                forms.forEach((candidate) => {
                    candidate.hidden = candidate !== form;
                });

                const menu = openButton.closest('details');

                if (menu instanceof HTMLDetailsElement) {
                    menu.open = false;
                }
            }
        }

        if (form instanceof HTMLFormElement) {
            form.hidden = false;
            const textarea = form.querySelector('textarea');
            window.requestAnimationFrame(() => textarea?.focus());
        }
    }

    const cancelButton = target.closest('[data-comment-form-cancel]');

    if (cancelButton instanceof HTMLButtonElement) {
        const form = cancelButton.closest('form[data-comment-form]');

        if (form instanceof HTMLFormElement) {
            const formType = form.dataset.commentForm;
            form.querySelectorAll('textarea').forEach((textarea) => {
                textarea.value = formType === 'edit'
                    ? textarea.dataset.originalContent ?? ''
                    : '';
            });
            form.hidden = true;

            if (formType === 'new') {
                const trigger = form.closest('[data-comment-composer]')?.querySelector('[data-comment-form-open="new"]');

                if (trigger instanceof HTMLButtonElement) {
                    trigger.hidden = false;
                }
            }
        }
    }
});

document.addEventListener('click', (event) => {
    const target = event.target;

    if (!(target instanceof Element) || target.closest('.discussion-overflow-menu, .discussion-comment-menu')) {
        return;
    }

    document.querySelectorAll('.discussion-overflow-menu[open], .discussion-comment-menu[open]').forEach((menu) => {
        if (menu instanceof HTMLDetailsElement) {
            menu.open = false;
        }
    });
});

// Draw each reply tree's rail only as far as its last direct child card.
const drawReplyConnectors = () => {
    document.querySelectorAll('[data-reply-connectors]').forEach((container) => {
        const svg = container.querySelector(':scope > [data-reply-connector]');
        const path = svg?.querySelector('[data-reply-connector-path]');
        const cards = Array.from(container.children)
            .filter((child) => child.matches('.theatre-reply-node'))
            .map((node) => node.querySelector(':scope > .theatre-reply'))
            .filter((card) => card instanceof HTMLElement);

        if (!svg || !path || cards.length === 0) {
            return;
        }

        const containerBounds = container.getBoundingClientRect();
        const width = containerBounds.width;
        const height = containerBounds.height;

        if (width === 0 || height === 0) {
            return;
        }

        const railX = 0.5;
        const branches = cards.map((card) => {
            const bounds = card.getBoundingClientRect();

            return {
                // Carry the branch slightly over the card border to avoid a hairline gap.
                x: bounds.left - containerBounds.left + 1,
                y: bounds.top + bounds.height / 2 - containerBounds.top,
            };
        });
        const lastBranchY = branches[branches.length - 1].y;
        const pathSegments = [`M ${railX} 0 V ${lastBranchY}`];

        branches.forEach(({ x, y }) => {
            pathSegments.push(`M ${railX} ${y} H ${x}`);
        });

        svg.setAttribute('viewBox', `0 0 ${width} ${height}`);
        path.setAttribute('d', pathSegments.join(' '));
    });
};

// Draw an elbow from each comment to its direct replies. Each nested reply
// starts a separate connector, including when an ancestor is deleted.
const drawDiscussionCommentConnectors = () => {
    document.querySelectorAll('[data-comment-children]').forEach((container) => {
        const svg = container.querySelector(':scope > [data-comment-connector]');
        const path = svg?.querySelector('[data-comment-connector-path]');
        const comments = Array.from(container.children)
            .filter((child) => child.matches('.discussion-comment'));
        const parent = container.closest('.discussion-comment');
        const parentBody = parent?.querySelector(':scope > .discussion-comment__body');
        const source = parentBody?.querySelector(':scope > .discussion-comment__tools')
            ?? parentBody?.querySelector(':scope > .discussion-comment__deleted-copy');

        if (!(svg instanceof SVGSVGElement) || !(path instanceof SVGPathElement) || !(source instanceof HTMLElement) || comments.length === 0) {
            return;
        }

        const containerBounds = container.getBoundingClientRect();
        const sourceBounds = source.getBoundingClientRect();
        const sourceY = sourceBounds.bottom - containerBounds.top;
        const branches = comments.map((comment) => {
            const score = comment.querySelector(':scope > [data-vote-control] > [data-vote-score]');
            const avatar = comment.querySelector(':scope > .discussion-comment__body > .discussion-comment__meta > .discussion-comment__avatar');
            const meta = comment.querySelector(':scope > .discussion-comment__body > .discussion-comment__meta');
            const marker = score instanceof HTMLElement
                ? score
                : avatar instanceof HTMLElement
                    ? avatar
                    : meta;

            if (!(marker instanceof HTMLElement)) {
                return null;
            }

            const markerBounds = marker.getBoundingClientRect();
            const commentBounds = comment.getBoundingClientRect();

            return {
                x: commentBounds.left - containerBounds.left + 2,
                y: markerBounds.top + markerBounds.height / 2 - containerBounds.top,
            };
        }).filter((branch) => branch !== null);

        if (branches.length === 0) {
            return;
        }

        const railX = 0.5;
        const cornerRadius = 5;
        const lastBranchY = branches[branches.length - 1].y;
        const svgTop = Math.min(sourceY, lastBranchY - cornerRadius);
        const svgHeight = Math.max(1, lastBranchY - svgTop + 1);
        const pathSegments = [`M ${railX} ${sourceY - svgTop} V ${lastBranchY - cornerRadius - svgTop}`];

        branches.forEach(({ x, y }) => {
            const branchRadius = Math.min(cornerRadius, Math.max(0, x - railX));
            const relativeY = y - svgTop;

            pathSegments.push(
                `M ${railX} ${relativeY - branchRadius} Q ${railX} ${relativeY} ${railX + branchRadius} ${relativeY} H ${x}`,
            );
        });

        svg.style.top = `${svgTop}px`;
        svg.style.width = `${containerBounds.width}px`;
        svg.style.height = `${svgHeight}px`;
        svg.setAttribute('viewBox', `0 0 ${containerBounds.width} ${svgHeight}`);
        path.setAttribute('d', pathSegments.join(' '));
    });
};

let replyConnectorFrame = null;

const scheduleReplyConnectorDraw = () => {
    if (replyConnectorFrame !== null) {
        window.cancelAnimationFrame(replyConnectorFrame);
    }

    replyConnectorFrame = window.requestAnimationFrame(() => {
        drawReplyConnectors();
        drawDiscussionCommentConnectors();
        replyConnectorFrame = null;
    });
};

drawReplyConnectors();
drawDiscussionCommentConnectors();
window.addEventListener('resize', scheduleReplyConnectorDraw);
document.addEventListener('toggle', scheduleReplyConnectorDraw, true);

if ('ResizeObserver' in window) {
    const replyConnectorObserver = new ResizeObserver(scheduleReplyConnectorDraw);

    document.querySelectorAll('.theatre-reply, [data-reply-connectors], .discussion-comment, [data-comment-children]').forEach((element) => {
        replyConnectorObserver.observe(element);
    });
}

// Intercept vote forms so scores and selected vote buttons update without a page reload.
document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.matches('[data-vote-form]')) {
        return;
    }

    event.preventDefault();

    const control = form.closest('[data-vote-control]');

    if (!control || control.dataset.votePending === 'true') {
        return;
    }

    const buttons = Array.from(control.querySelectorAll('[data-vote-button]'));
    const score = control.querySelector('[data-vote-score]');
    const status = document.querySelector('[data-vote-status]');

    control.dataset.votePending = 'true';
    buttons.forEach((button) => {
        button.disabled = true;
    });

    try {
        const response = await fetch(form.action, {
            method: form.method.toUpperCase(),
            body: new FormData(form),
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'The vote could not be saved.');
        }

        if (score) {
            score.textContent = String(result.score);
        }

        buttons.forEach((button) => {
            const voteType = button.form?.querySelector('input[name="vote_type"]')?.value;
            const isActive = result.user_vote !== null && Number(result.user_vote) === Number(voteType);

            button.classList.toggle('is-active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });

        if (status) {
            status.textContent = result.message || 'Vote updated.';
        }
    } catch {
        if (status) {
            status.textContent = 'Your vote could not be saved. Please try again.';
        }
    } finally {
        delete control.dataset.votePending;
        buttons.forEach((button) => {
            button.disabled = false;
        });
    }
});
