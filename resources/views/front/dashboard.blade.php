{{-- resources/views/front/dashboard.blade.php --}}
{{-- Halaman utama: extend layout & include partial --}}
@extends('layouts.master')

@section('content')
    {{-- Komponen navbar (opsional, kalau memang dipakai di project kamu) --}}
    <x-navbar />

    {{-- Muat konten dashboard dari partial --}}
    @include('front.partials.dashboard-content')
@endsection
