@extends('layouts.site')

@section('title', $product['name'].' | ISS')
@section('meta_description', $product['description'])

@section('content')
    <section class="bg-[#F4F5F5] px-5 py-12 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto grid w-full max-w-[1180px] gap-8 rounded-xl border border-[#DFE6E8] bg-white p-5 sm:p-8 lg:grid-cols-2 lg:items-center lg:gap-14 lg:p-12">
            <div class="flex min-h-[300px] items-center justify-center rounded-lg bg-[#EEF3EF] p-8 sm:min-h-[430px]"><img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="max-h-[390px] w-full object-contain"></div>
            <div><a href="{{ route('products') }}#catalog" class="text-xs font-semibold text-[#1B84A3]">← {{ __('Kembali ke katalog') }}</a><p class="mt-8 text-[10px] font-bold uppercase tracking-[0.16em] text-[#1B84A3]">{{ $product['brand'] }}</p><h1 class="mt-3 font-serif text-4xl font-medium text-[#0A303E]">{{ $product['name'] }}</h1><p class="mt-4 text-sm leading-7 text-[#5B6B70]">{{ $product['description'] }}</p><a href="{{ route('contact') }}" class="mt-8 inline-flex h-11 items-center rounded-md bg-[#0A6655] px-5 text-sm font-semibold text-white">{{ __('Hubungi kami') }}</a></div>
        </div>
    </section>
@endsection
