@props([
    'status' => 'published',
    'statusField' => 'fields[status]',
    'cancelUrl' => null,
    'previewUrl' => null,
    'deactivateUrl' => null,
    'deactivateFormId' => null,
    'deactivateLabel' => 'Nonaktifkan',
    'activateUrl' => null,
    'activateFormId' => null,
    'activateLabel' => 'Aktifkan Kembali',
    'publishedText' => 'Tampilkan di landing page',
    'draftText' => 'Simpan tanpa menampilkan di landing page',
])

<div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Status Publikasi') }}</h2>
    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Konten Published tampil di landing page. Draft hanya tersimpan di CMS.') }}</p>
    @if ($status === 'inactive')
        <p class="mt-3 rounded-[8px] border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] font-semibold leading-5 text-amber-800">{{ __('Section saat ini nonaktif dan tidak tampil di landing page. Simpan sebagai Draft atau Published untuk mengaktifkan kembali.') }}</p>
    @endif

    <div class="mt-4 grid gap-3 sm:grid-cols-2">
        <label class="cms-status-option relative block cursor-pointer">
            <input type="radio" name="{{ $statusField }}" value="published" @checked($status === 'published') class="peer sr-only">
            <span class="flex h-full flex-col rounded-[9px] border border-[#E1E8E3] bg-white p-4 transition peer-checked:border-forest-500 peer-checked:bg-forest-50 peer-checked:ring-2 peer-checked:ring-forest-500/10">
                <span class="flex items-center gap-2 text-sm font-bold text-forest-950">
                    <span class="cms-status-dot h-2 w-2 rounded-full bg-[#9AA8A1]"></span>
                    {{ __('Published') }}
                </span>
                <span class="mt-1 text-[10px] leading-4 text-[#8C9B94]">{{ __($publishedText) }}</span>
            </span>
        </label>

        <label class="cms-status-option relative block cursor-pointer">
            <input type="radio" name="{{ $statusField }}" value="draft" @checked($status === 'draft') class="peer sr-only">
            <span class="flex h-full flex-col rounded-[9px] border border-[#E1E8E3] bg-white p-4 transition peer-checked:border-forest-500 peer-checked:bg-forest-50 peer-checked:ring-2 peer-checked:ring-forest-500/10">
                <span class="flex items-center gap-2 text-sm font-bold text-forest-950">
                    <span class="cms-status-dot h-2 w-2 rounded-full bg-[#9AA8A1]"></span>
                    {{ __('Draft') }}
                </span>
                <span class="mt-1 text-[10px] leading-4 text-[#8C9B94]">{{ __($draftText) }}</span>
            </span>
        </label>
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-end gap-2 border-t border-[#EEF3F0] pt-5">
        @if ($cancelUrl)
            <a href="{{ $cancelUrl }}" class="inline-flex h-10 items-center rounded-[8px] border border-[#DDE7E1] bg-white px-4 text-[11px] font-bold text-[#5F7068] transition hover:bg-[#F5F8F6]">{{ __('Batal') }}</a>
        @endif
        @if ($previewUrl)
            <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-4 text-[11px] font-bold text-[#5F7068] transition hover:bg-[#F5F8F6]">
                <x-icon name="eye" class="h-3.5 w-3.5" />
                {{ __('Preview') }}
            </a>
        @endif
        @if ($status === 'inactive' && $activateUrl && $activateFormId)
            <button type="submit" form="{{ $activateFormId }}" data-cms-activate class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-forest-200 bg-forest-50 px-4 text-[11px] font-bold text-forest-700 transition hover:bg-forest-100">
                <x-icon name="check" class="h-3.5 w-3.5" />
                {{ __($activateLabel) }}
            </button>
        @elseif ($deactivateUrl && $deactivateFormId)
            <button type="submit" form="{{ $deactivateFormId }}" data-cms-deactivate class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-red-200 bg-red-50 px-4 text-[11px] font-bold text-red-600 transition hover:bg-red-100">
                <x-icon name="x" class="h-3.5 w-3.5" />
                {{ __($deactivateLabel) }}
            </button>
        @elseif ($deactivateUrl)
            <form method="POST" action="{{ $deactivateUrl }}" onsubmit="return confirm('{{ __('Nonaktifkan section ini? Section akan disembunyikan dari landing page.') }}')">
                @csrf
                <button type="submit" data-cms-deactivate class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-red-200 bg-red-50 px-4 text-[11px] font-bold text-red-600 transition hover:bg-red-100">
                    <x-icon name="x" class="h-3.5 w-3.5" />
                    {{ __($deactivateLabel) }}
                </button>
            </form>
        @endif
        <button type="submit" data-cms-submit-status="draft" class="inline-flex h-10 items-center rounded-[8px] border border-[#DDE7E1] bg-white px-4 text-[11px] font-bold text-[#4B5B54] transition hover:bg-[#F5F8F6]">
            {{ __('Simpan Draft') }}
        </button>
        <button type="submit" data-cms-submit-status="published" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
            <x-icon name="check" class="h-4 w-4" />
            {{ __('Simpan & Publish') }}
        </button>
    </div>
</div>

@once
    <script>
        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-cms-submit-status]');
            if (!button) return;

            const form = button.closest('form');
            if (!form) return;

            const target = [...form.querySelectorAll('input[type="radio"]')].find((radio) => radio.value === button.dataset.cmsSubmitStatus);
            if (target) target.checked = true;
        });
    </script>
@endonce
