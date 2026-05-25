{{-- ============================================================
    Reset Password Page — TRAVO branded split layout
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')

    <div class="min-h-[85vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative">
        <!-- Background decorative patterns -->
        <div class="absolute inset-0 pointer-events-none opacity-20 travo-crosses travo-dots"></div>

        <div class="w-full max-w-5xl bg-travo-darker/60 backdrop-blur-md rounded-3xl shadow-2xl border border-travo-light/10 overflow-hidden grid grid-cols-1 lg:grid-cols-12 relative z-10">
            <!-- Left: Form -->
            <div class="col-span-1 lg:col-span-6 p-8 sm:p-12 md:p-14 flex flex-col justify-center">
                {{-- Header --}}
                <div class="mb-6">
                    <div class="w-12 h-12 bg-travo-green/10 rounded-xl flex items-center justify-center mb-4 border border-travo-green/20">
                        <svg class="w-6 h-6 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h1 class="text-3xl font-serif italic text-white tracking-wide">Reset Password</h1>
                    <p class="text-travo-muted text-sm mt-2">Enter your new secure password below.</p>
                </div>

                <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-300 mb-1.5">Email Address</label>
                        <input id="email" type="email" name="email"
                               value="{{ old('email', $request->email) }}"
                               required autofocus autocomplete="username"
                               class="form-input-dark">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-300 mb-1.5">New Password</label>
                        <input id="password" type="password" name="password"
                               required autocomplete="new-password"
                               class="form-input-dark"
                               placeholder="Min 8 characters">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-300 mb-1.5">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               required autocomplete="new-password"
                               class="form-input-dark"
                               placeholder="Repeat new password">
                        @error('password_confirmation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-travo w-full mt-4">Reset Password</button>
                </form>
            </div>

            <!-- Right: Image -->
            <div class="hidden lg:block lg:col-span-6 relative overflow-hidden min-h-[500px] self-stretch">
                <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=800&q=80"
                     alt="TRAVO Alpine Mountain Valley"
                     class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-travo-darker/80 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-travo-darker via-travo-darker/20 to-transparent flex flex-col justify-end p-12">
                    <span class="text-travo-green text-xs font-bold uppercase tracking-widest mb-2">Security</span>
                    <h3 class="text-3xl font-serif italic text-white leading-tight mb-4">Climb new peaks.</h3>
                    <p class="text-sm text-gray-300 max-w-sm">Secure your credentials and look forward to your next mountain getaway or coastal escape with TRAVO.</p>
                </div>
            </div>
        </div>
    </div>

@endsection
