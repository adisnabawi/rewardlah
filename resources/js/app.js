import * as bootstrap from 'bootstrap';
import PerfectScrollbar from 'perfect-scrollbar';
import feather from 'feather-icons';

window.bootstrap = bootstrap;

const DESKTOP = window.matchMedia('(min-width: 992px)');
const COLLAPSED_KEY = 'rewardlah.sidebar.collapsed';

function initSidebar() {
    const sidebar = document.querySelector('.page-sidebar');
    if (!sidebar) return;

    new PerfectScrollbar(sidebar, { suppressScrollX: true });

    const body = document.body;
    const closeMobile = () => body.classList.remove('sidebar-open');

    // Desktop: collapsible, remembered between visits. Mobile: overlay drawer.
    const applyMode = () => {
        if (DESKTOP.matches) {
            closeMobile();
            body.classList.toggle('sidebar-hidden', localStorage.getItem(COLLAPSED_KEY) === '1');
        } else {
            body.classList.remove('sidebar-hidden');
        }
    };
    applyMode();
    DESKTOP.addEventListener('change', applyMode);

    document.getElementById('sidebar-toggle')?.addEventListener('click', (event) => {
        event.preventDefault();
        if (DESKTOP.matches) {
            const collapsed = body.classList.toggle('sidebar-hidden');
            localStorage.setItem(COLLAPSED_KEY, collapsed ? '1' : '0');
        } else {
            body.classList.toggle('sidebar-open');
        }
    });

    document.querySelectorAll('[data-sidebar-close]').forEach((el) => el.addEventListener('click', closeMobile));
    document.addEventListener('keydown', (event) => event.key === 'Escape' && closeMobile());
}

function initBootstrapComponents() {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));
    document.querySelectorAll('[data-bs-toggle="popover"]').forEach((el) => new bootstrap.Popover(el));
}

// Elements with data-confirm="message" ask before submitting/following.
function initConfirmations() {
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-confirm]');
        if (trigger && !window.confirm(trigger.dataset.confirm)) {
            event.preventDefault();
        }
    });
}

// Selects with data-autosubmit submit their form on change.
function initAutoSubmit() {
    document.querySelectorAll('select[data-autosubmit]').forEach((select) => {
        select.addEventListener('change', () => select.form?.submit());
    });
}

// Mentor booking: fill the modal from the clicked card's data attributes.
function initMentorBooking() {
    const modal = document.getElementById('bookModal');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', (event) => {
        const button = event.relatedTarget;
        if (!button) return;
        modal.querySelector('#mentor_id').value = button.dataset.mentorId;
        modal.querySelector('#mentor_name').value = button.dataset.mentorName;
    });

    // Re-open the modal after a failed validation so the user sees the errors.
    if (modal.dataset.reopen === 'true') {
        bootstrap.Modal.getOrCreateInstance(modal).show();
    }
}

// Profile: preview the chosen picture before uploading.
function initAvatarPreview() {
    const input = document.querySelector('[data-avatar-input]');
    if (!input) return;

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file || !file.type.startsWith('image/')) return;
        const url = URL.createObjectURL(file);
        document.querySelectorAll('[data-avatar-preview], #avatar-preview').forEach((img) => { img.src = url; });
    });
}

// New reward: preview the chosen image before uploading.
function initImagePreview() {
    const input = document.querySelector('[data-image-input]');
    const preview = document.querySelector('[data-image-preview]');
    if (!input || !preview) return;

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file || !file.type.startsWith('image/')) return;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    });
}

document.addEventListener('DOMContentLoaded', () => {
    feather.replace({ 'aria-hidden': 'true' });
    initSidebar();
    initBootstrapComponents();
    initConfirmations();
    initAutoSubmit();
    initMentorBooking();
    initAvatarPreview();
    initImagePreview();
});
