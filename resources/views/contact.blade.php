@extends('layouts.site')

@section('title', __('Kontak Kami').' | ISS')
@section('meta_description', __('Hubungi PT Interskala Sehat Sejahtera untuk informasi produk, layanan, atau peluang kerja sama.'))

@section('content')
    @if (($contactPage['status'] ?? 'published') === 'published')
    <section class="relative flex min-h-[280px] items-center overflow-hidden bg-[#0A303E] sm:min-h-[340px]" aria-labelledby="contact-page-title">
        <img src="{{ asset($contactPage['banner_image'] ?? 'images/hero-building.jpg') }}" alt="{{ $contactPage['banner_alt'] ?? __('Gedung Interskala Sehat Sejahtera') }}" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-[#073442]/95 via-[#073442]/75 to-[#073442]/10"></div>
        <div class="relative mx-auto w-full max-w-[1120px] px-5 py-16 sm:px-8 sm:py-20">
            <p class="text-sm font-medium text-[#A9D9E0]"><a href="{{ route('home') }}" class="hover:text-white">{{ __('Beranda') }}</a> <span aria-hidden="true">//</span> {{ __('Kontak') }}</p>
            <h1 id="contact-page-title" class="mt-4 font-serif text-4xl font-medium text-white sm:text-5xl">{{ __('Kontak Kami') }}</h1>
        </div>
    </section>
    @endif

    @include('partials.site-contact')
    @include('partials.site-cta')
@endsection
