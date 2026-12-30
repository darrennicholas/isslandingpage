@php
    $alignmentId = $alignmentId ?? 'field-text-alignment';
    $alignmentValue = old('fields[text_alignment]', $data['text_alignment'] ?? 'left');
    $alignmentOptions = [
        'left' => __('Kiri'),
        'center' => __('Tengah'),
        'right' => __('Kanan'),
        'justify' => __('Justify'),
    ];
@endphp

<div>
    <label for="{{ $alignmentId }}" class="block text-[12px] font-bold text-[#21362D]">{{ __('Perataan Teks') }}</label>
    <select id="{{ $alignmentId }}" name="fields[text_alignment]" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
        @foreach ($alignmentOptions as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($alignmentValue === $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Atur perataan teks pada bagian ini di halaman Tentang Kami.') }}</p>
</div>
