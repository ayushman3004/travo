{{-- ============================================================
    Verify Email Page — TRAVO branded split layout
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Verify Email')

@section('content')

    <div class="min-h-[85vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative">
        <!-- Background decorative patterns -->
        <div class="absolute inset-0 pointer-events-none opacity-20 travo-crosses travo-dots"></div>

        <div class="w-full max-w-5xl bg-travo-darker/60 backdrop-blur-md rounded-3xl shadow-2xl border border-travo-light/10 overflow-hidden grid grid-cols-1 lg:grid-cols-12 relative z-10">
            <!-- Left: Content -->
            <div class="col-span-1 lg:col-span-6 p-8 sm:p-12 md:p-16 flex flex-col justify-center">
                {{-- Header --}}
                <div class="mb-8">
                    <div class="w-12 h-12 bg-travo-green/10 rounded-xl flex items-center justify-center mb-4 border border-travo-green/20">
                        <svg class="w-6 h-6 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l8-5.333a2 2 0 012.22 0l8 5.333A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-2.25-1.5a2 2 0 00-2.22 0l-2.25 1.5M12 14v2m-3 12h6" />
                        </svg>
                    </div>
                    <h1 class="text-3xl font-serif italic text-white tracking-wide">Verify Your Email</h1>
                    <p class="text-travo-muted text-sm mt-2 leading-relaxed">
                        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
                    </p>
                </div>

                {{-- Status Alert --}}
                @if (session('status') == 'verification-link-sent')
                    <div class="mb-6 text-sm text-travo-green bg-travo-green/10 border border-travo-green/20 p-4 rounded-xl">
                        A new verification link has been sent to the email address you provided during registration.
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-2">
                    <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="btn-travo w-full sm:w-auto">Resend Verification Email</button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto text-right">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto text-center text-sm text-gray-400 hover:text-white underline transition-colors focus:outline-none">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Image -->
            <div class="hidden lg:block lg:col-span-6 relative overflow-hidden min-h-[500px] self-stretch">
                <img src="https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=800&q=80"
                     alt="TRAVO Travel Adventure"
                     class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-travo-darker/80 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-travo-darker via-travo-darker/20 to-transparent flex flex-col justify-end p-12">
                    <span class="text-travo-green text-xs font-bold uppercase tracking-widest mb-2">Adventure</span>
                    <h3 class="text-3xl font-serif italic text-white leading-tight mb-4">Start your journey.</h3>
                    <p class="text-sm text-gray-300 max-w-sm">Unlock your passport to adventure. Verify your account and start planning your bucket-list trip with TRAVO.</p>
                </div>
            </div>
        </div>
    </div>

@endsection
