@extends('admin.layouts.app')

@section('title', 'Informasi Kontak')

@section('content')
    <div class="mx-auto w-full max-w-[900px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Kontak & Footer / Informasi Kontak') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Informasi Kontak') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>
            </div>

            <a href="{{ route('contact') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                <x-icon name="eye" class="h-3.5 w-3.5 text-forest-700" />
                {{ __('Lihat Footer') }}
            </a>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <p class="font-bold">{{ __('Periksa kembali isian berikut:') }}</p>
                <ul class="mt-1 list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" enctype="multipart/form-data" class="mt-4">
            @csrf
            @method('PUT')

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Detail Kontak') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Informasi ini tampil pada kolom Kontak di footer landing page.') }}</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="field-address" class="block text-[12px] font-bold text-[#21362D]">{{ __('Alamat') }}</label>
                        <textarea id="field-address" name="fields[address]" rows="3" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.address', $data['address'] ?? '') }}</textarea>
                    </div>

                    <div>
                        <label for="field-phone-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Telepon') }}</label>
                        <input id="field-phone-label" type="text" name="fields[phone_label]" value="{{ old('fields.phone_label', $data['phone_label'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div>
                        <label for="field-email-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Email') }}</label>
                        <input id="field-email-label" type="text" name="fields[email_label]" value="{{ old('fields.email_label', $data['email_label'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div>
                        <label for="field-whatsapp-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Nomor WhatsApp') }}</label>
                        <input id="field-whatsapp-label" type="text" name="fields[whatsapp_label]" value="{{ old('fields.whatsapp_label', $data['whatsapp_label'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="field-whatsapp-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL WhatsApp') }}</label>
                        <input id="field-whatsapp-url" type="text" name="fields[whatsapp_url]" value="{{ old('fields.whatsapp_url', $data['whatsapp_url'] ?? '') }}" placeholder="https://wa.me/..." class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="field-maps-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Google Maps') }}</label>
                        <input id="field-maps-url" type="text" name="fields[maps_url]" value="{{ old('fields.maps_url', $data['maps_url'] ?? '') }}" placeholder="https://maps.google.com/..." class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="field-map-image-alt" class="block text-[12px] font-bold text-[#21362D]">{{ __('Alt text gambar peta') }}</label>
                        <input id="field-map-image-alt" type="text" name="fields[map_image_alt]" value="{{ old('fields.map_image_alt', $data['map_image_alt'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$data['status'] ?? 'published'"
                        status-field="fields[status]"
                        :cancel-url="route('admin.dashboard')"
                        :preview-url="route('contact')"
                    />
                </div>
            </section>
        </form>
    </div>
@endsection
