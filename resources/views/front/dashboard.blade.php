{{-- resources/views/front/dashboard.blade.php --}}
{{-- Halaman utama: extend layout & include partial --}}
@extends('layouts.master')

@section('content')
    {{-- Muat konten dashboard dari partial --}}
    @include('profile.partials.dashboard-content')
@endsection
