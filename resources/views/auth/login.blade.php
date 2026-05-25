{{-- ============================================================
    Login Page — TRAVO branded split layout
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Log In')

@section('content')

    <div class="min-h-[85vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative">
        <!-- Background decorative patterns -->
        <div class="absolute inset-0 pointer-events-none opacity-20 travo-crosses travo-dots"></div>

        <div class="w-full max-w-5xl bg-travo-darker/60 backdrop-blur-md rounded-3xl shadow-2xl border border-travo-light/10 overflow-hidden grid grid-cols-1 lg:grid-cols-12 relative z-10">
            <!-- Left: Form -->
            <div class="col-span-1 lg:col-span-6 p-8 sm:p-12 md:p-16 flex flex-col justify-center">
                {{-- Header --}}
                <div class="mb-8">
                    <div class="w-12 h-12 bg-travo-green/10 rounded-xl flex items-center justify-center mb-4 border border-travo-green/20">
                        <svg class="w-6 h-6 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h1 class="text-3xl font-serif italic text-white tracking-wide">Welcome Back</h1>
                    <p class="text-travo-muted text-sm mt-2">Log in to continue your travel journey</p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="mb-6 text-sm text-travo-green bg-travo-green/10 border border-travo-green/20 p-4 rounded-xl">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               required autofocus autocomplete="username"
                               class="form-input-dark"
                               placeholder="you@example.com">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-sm font-semibold text-gray-300">Password</label>
                            <a href="{{ route('password.request') }}" class="text-xs text-travo-green hover:text-travo-green-dark hover:underline transition-colors">Forgot password?</a>
                        </div>
                        <input id="password" type="password" name="password"
                               required autocomplete="current-password"
                               class="form-input-dark"
                               placeholder="••••••••">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Remember Me --}}
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember"
                               class="w-4 h-4 text-travo-green border-travo-light/30 bg-travo-dark rounded focus:ring-travo-green focus:ring-offset-travo-darker">
                        <span class="ml-2 text-sm text-gray-400 select-none hover:text-gray-300 transition-colors">Remember me</span>
                    </label>

                    {{-- Submit --}}
                    <button type="submit" class="btn-travo w-full mt-2">Log In</button>
                </form>

                {{-- Register Link --}}
                <p class="text-center text-sm text-gray-400 mt-8">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-travo-green font-semibold hover:text-travo-green-dark hover:underline transition-colors">Sign up for free</a>
                </p>
            </div>

            <!-- Right: Image -->
            <div class="hidden lg:block lg:col-span-6 relative overflow-hidden min-h-[500px] self-stretch">
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80"
                     alt="TRAVO Tropical Beach"
                     class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-travo-darker/80 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-travo-darker via-travo-darker/20 to-transparent flex flex-col justify-end p-12">
                    <span class="text-travo-green text-xs font-bold uppercase tracking-widest mb-2">Inspiration</span>
                    <h3 class="text-3xl font-serif italic text-white leading-tight mb-4">To travel is to live.</h3>
                    <p class="text-sm text-gray-300 max-w-sm">Discover handpicked destinations, local experiences, and unforgettable journeys around the globe with TRAVO.</p>
                </div>
            </div>
        </div>
    </div>

@endsection
