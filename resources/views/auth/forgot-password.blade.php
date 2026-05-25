{{-- ============================================================
    Forgot Password Page — TRAVO branded split layout
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Forgot Password')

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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                    </div>
                    <h1 class="text-3xl font-serif italic text-white tracking-wide">Forgot Password?</h1>
                    <p class="text-travo-muted text-sm mt-2">Enter your email and we'll send you a password reset link.</p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="mb-6 text-sm text-travo-green bg-travo-green/10 border border-travo-green/20 p-4 rounded-xl">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

                    {{-- Email Address --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               required autofocus
                               class="form-input-dark"
                               placeholder="you@example.com">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-travo w-full">Send Reset Link</button>
                </form>

                {{-- Back to Login Link --}}
                <p class="text-center text-sm text-gray-400 mt-8">
                    <a href="{{ route('login') }}" class="text-travo-green font-semibold hover:text-travo-green-dark hover:underline transition-colors">← Back to Login</a>
                </p>
            </div>

            <!-- Right: Image -->
            <div class="hidden lg:block lg:col-span-6 relative overflow-hidden min-h-[500px] self-stretch">
                <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=800&q=80"
                     alt="TRAVO Desert Road Trip"
                     class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-travo-darker/80 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-travo-darker via-travo-darker/20 to-transparent flex flex-col justify-end p-12">
                    <span class="text-travo-green text-xs font-bold uppercase tracking-widest mb-2">Journey</span>
                    <h3 class="text-3xl font-serif italic text-white leading-tight mb-4">New roads lead to new horizons.</h3>
                    <p class="text-sm text-gray-300 max-w-sm">No worries! Recover your access and get back to mapping out your next global destination with TRAVO.</p>
                </div>
            </div>
        </div>
    </div>

@endsection
