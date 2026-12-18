import './bootstrap';
import { Html5Qrcode } from 'html5-qrcode';

window.Html5Qrcode = Html5Qrcode;

/** A small, reusable confirmation dialog for destructive/admin actions. */
document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('form[data-confirm]');
    if (!forms.length) return;

    const modal = document.createElement('div');
    modal.id = 'app-confirm-modal';
    modal.className = 'fixed inset-0 z-[70] hidden items-center justify-center p-4';
    modal.innerHTML = `
        <div data-confirm-close class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm"></div>
        <section class="modal-panel relative z-10 w-full max-w-md rounded-2xl border border-white/80 bg-white p-5 shadow-2xl shadow-slate-950/20 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="app-confirm-title">
            <div class="flex gap-3.5">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008ZM10.29 3.86 2.77 16.4A2.25 2.25 0 0 0 4.7 19.75h14.6a2.25 2.25 0 0 0 1.93-3.35L13.71 3.86a1.99 1.99 0 0 0-3.42 0Z" /></svg>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-teal-700">Konfirmasi tindakan</p>
                    <h2 id="app-confirm-title" class="mt-1 text-base font-bold text-slate-900">Lanjutkan perubahan?</h2>
                    <p id="app-confirm-message" class="mt-2 text-sm leading-relaxed text-slate-600"></p>
                </div>
            </div>
            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" data-confirm-close class="app-button min-h-10 border border-slate-200 bg-white px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="button" id="app-confirm-accept" class="app-button min-h-10 bg-slate-900 px-4 py-2 text-xs text-white shadow-sm hover:bg-slate-800">Ya, Lanjutkan</button>
            </div>
        </section>`;
    document.body.appendChild(modal);

    let activeForm = null;
    let lastTrigger = null;
    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        lastTrigger?.focus();
        activeForm = null;
    };

    forms.forEach((form) => form.addEventListener('submit', (event) => {
        if (form.dataset.confirmed === 'true') return;
        event.preventDefault();
        activeForm = form;
        lastTrigger = document.activeElement;
        modal.querySelector('#app-confirm-title').textContent = form.dataset.confirmTitle || 'Lanjutkan perubahan?';
        modal.querySelector('#app-confirm-message').textContent = form.dataset.confirm;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        modal.querySelector('#app-confirm-accept').focus();
    }));

    modal.querySelectorAll('[data-confirm-close]').forEach((button) => button.addEventListener('click', close));
    modal.querySelector('#app-confirm-accept').addEventListener('click', () => {
        if (!activeForm) return;
        activeForm.dataset.confirmed = 'true';
        activeForm.requestSubmit();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) close();
    });
});
