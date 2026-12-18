@if (session('sukses'))
    <div class="no-print mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/95 px-4 py-3.5 text-sm text-emerald-800 shadow-xs" data-flash>
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <div class="min-w-0 flex-1 font-medium leading-relaxed">{{ session('sukses') }}</div>
        <button type="button" onclick="this.closest('[data-flash]').remove()" class="-mr-1 -mt-0.5 rounded-lg p-1 text-emerald-600 transition hover:bg-emerald-100" aria-label="Tutup pesan">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
        </button>
    </div>
@endif

@if (session('error'))
    <div class="no-print mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/95 px-4 py-3.5 text-sm text-rose-800 shadow-xs" data-flash>
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <div class="min-w-0 flex-1 font-medium leading-relaxed">{{ session('error') }}</div>
        <button type="button" onclick="this.closest('[data-flash]').remove()" class="-mr-1 -mt-0.5 rounded-lg p-1 text-rose-600 transition hover:bg-rose-100" aria-label="Tutup pesan">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="no-print mb-5 rounded-2xl border border-rose-200 bg-rose-50/95 px-4 py-3.5 text-sm text-rose-800 shadow-xs" data-flash>
        <div class="flex items-start justify-between gap-2">
            <div class="flex items-center gap-2 font-semibold text-rose-900">
                <svg class="h-5 w-5 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
                <span>Mohon periksa kembali isian berikut:</span>
            </div>
            <button type="button" onclick="this.closest('[data-flash]').remove()" class="-mr-1 -mt-0.5 rounded-lg p-1 text-rose-600 transition hover:bg-rose-100" aria-label="Tutup pesan">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <ul class="mt-2 list-disc space-y-1 pl-7 text-rose-700">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
