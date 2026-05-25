{{-- ============================================================
    Home Page — TRAVO Travel Theme
    Delegates to auth/guest landing views depending on session
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Travel and Explore')
@section('meta_description', 'TRAVO — Your trusted platform for discovering amazing destinations, planning trips, and creating unforgettable travel experiences.')

@section('content')

    @auth
        @include('home.auth')
    @else
        @include('home.guest')
    @endauth

@endsection
