@extends('layouts.master')
@section('content')
@php($user = $user ?? auth()->user())

<div class="w-full">
    <h1 class="text-2xl font-bold text-patungan-violet my-4">Settings / Profile</h1>

    {{-- Update Profile Information --}}
    <div class="bg-white border border-patungan-border rounded-xl p-6">
        @include('profile.partials.update-profile-information-form', ['user' => $user])
    </div>

    <div class="border border-patungan-border my-4"></div>

    {{-- Update Password --}}
    <div class="bg-white border border-patungan-border rounded-xl p-6">
        @include('profile.partials.update-password-form')
    </div>

    <div class="border border-patungan-border my-4"></div>

    {{-- Delete User --}}
    <div class="bg-white border border-patungan-border rounded-xl p-6">
        @include('profile.partials.delete-user-form')
    </div>
</div>
@endsection