{{-- ============================================================
    Profile Edit Page — Update personal info, change password, delete account
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')

    <div class="relative min-h-screen -mt-16 md:-mt-20 flex flex-col">

        {{-- Background Image --}}
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1920&q=85"
                 alt="Profile background"
                 class="w-full h-full object-cover"
                 style="object-position: center 40%;">
            <div class="absolute inset-0 bg-gradient-to-b from-travo-darkest/75 via-travo-darker/65 to-travo-darkest/95"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-travo-green/8 via-transparent to-ocean-900/20"></div>
        </div>

        {{-- Main Content --}}
        <div class="relative z-10 flex flex-col flex-1 px-4 sm:px-6 lg:px-8 max-w-3xl mx-auto w-full" style="padding-top: 140px; padding-bottom: 60px;">

            {{-- Page Header --}}
            <div class="mb-10 text-center">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-travo-green/15 border border-travo-green/25 text-travo-green text-xs font-bold uppercase tracking-widest mb-4 backdrop-blur-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Account Settings
                </div>
                <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-2 drop-shadow-[0_4px_20px_rgba(0,0,0,0.5)] tracking-tight">
                    Your Profile
                </h1>
                <p class="text-gray-300 text-sm md:text-base max-w-md mx-auto leading-relaxed">
                    Manage your account settings, personal details, and security.
                </p>
            </div>

            <div class="space-y-8">

                {{-- Profile Information --}}
                <div class="rounded-2xl p-6 md:p-8 border border-white/10 shadow-[0_10px_30px_rgba(0,0,0,0.3)]"
                     style="background: rgba(21, 34, 46, 0.65); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);">
                    
                    <div class="flex items-center gap-2.5 mb-1">
                        <svg class="w-5 h-5 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <h2 class="text-xl font-display font-bold text-white">Profile Information</h2>
                    </div>
                    <p class="text-sm text-gray-400 mb-6">Update your name, email, bio, and profile photo</p>

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @method('patch')

                        {{-- Avatar --}}
                        <div class="flex items-center space-x-5">
                            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-travo-green to-emerald-500 flex items-center justify-center text-white text-2xl font-bold overflow-hidden flex-shrink-0 shadow-lg border border-white/10">
                                @if($user->avatar)
                                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                @endif
                            </div>
                            <div>
                                <label for="avatar" class="px-4 py-2.5 text-xs font-bold text-gray-300 bg-white/5 border border-white/10 hover:bg-white/10 hover:text-white rounded-xl cursor-pointer inline-flex items-center gap-1.5 transition-all duration-200">
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Change Photo
                                </label>
                                <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*">
                                <p class="text-xs text-gray-500 mt-1.5">JPG, PNG or WebP. Max 2MB.</p>
                                @error('avatar') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Name --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-300 mb-2">Full Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                   class="form-input-dark" required>
                            @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                   class="form-input-dark" required>
                            @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Bio --}}
                        <div>
                            <label for="bio" class="block text-sm font-semibold text-gray-300 mb-2">Bio</label>
                            <textarea name="bio" id="bio" rows="3"
                                      placeholder="Tell us about yourself as a traveler..."
                                      class="form-input-dark">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-300 mb-2">Phone Number</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                                   placeholder="+1 (555) 000-0000"
                                   class="form-input-dark">
                            @error('phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white bg-travo-green hover:bg-travo-green-dark rounded-xl transition-all duration-300 shadow-[0_4px_15px_rgba(34,197,94,0.2)] hover:shadow-[0_6px_20px_rgba(34,197,94,0.35)] hover:-translate-y-0.5 active:translate-y-0">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Change Password --}}
                <div class="rounded-2xl p-6 md:p-8 border border-white/10 shadow-[0_10px_30px_rgba(0,0,0,0.3)]"
                     style="background: rgba(21, 34, 46, 0.65); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);">
                    
                    <div class="flex items-center gap-2.5 mb-1">
                        <svg class="w-5 h-5 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <h2 class="text-xl font-display font-bold text-white">Change Password</h2>
                    </div>
                    <p class="text-sm text-gray-400 mb-6">Ensure your account uses a long, random password to stay secure</p>

                    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                        @csrf
                        @method('put')

                        <div>
                            <label for="current_password" class="block text-sm font-semibold text-gray-300 mb-2">Current Password</label>
                            <input type="password" name="current_password" id="current_password" class="form-input-dark" autocomplete="current-password">
                            @error('current_password', 'updatePassword') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">New Password</label>
                            <input type="password" name="password" id="password" class="form-input-dark" autocomplete="new-password">
                            @error('password', 'updatePassword') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-300 mb-2">Confirm New Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-input-dark" autocomplete="new-password">
                            @error('password_confirmation', 'updatePassword') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white bg-travo-green hover:bg-travo-green-dark rounded-xl transition-all duration-300 shadow-[0_4px_15px_rgba(34,197,94,0.2)] hover:shadow-[0_6px_20px_rgba(34,197,94,0.35)] hover:-translate-y-0.5 active:translate-y-0">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Delete Account --}}
                <div class="rounded-2xl p-6 md:p-8 border border-red-500/25 shadow-[0_10px_30px_rgba(0,0,0,0.3)]"
                     style="background: rgba(21, 34, 46, 0.65); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);"
                     x-data="confirmModal"
                     x-init="open = @json($errors->userDeletion->isNotEmpty())">
                    
                    <div class="flex items-center gap-2.5 mb-1">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        <h2 class="text-xl font-display font-bold text-red-400">Delete Account</h2>
                    </div>
                    <p class="text-sm text-gray-400 mb-6">
                        Once your account is deleted, all of its data will be permanently removed. Please enter your password to confirm.
                    </p>

                    <button @click="show" class="px-5 py-2.5 text-sm font-semibold text-red-400 border border-red-500/30 rounded-xl hover:bg-red-500/10 hover:border-red-500/50 transition-all duration-200">
                        Delete My Account
                    </button>

                    {{-- Confirmation Modal --}}
                    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-md">
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             @click.outside="close"
                             class="rounded-2xl shadow-2xl max-w-md w-full p-6 border border-white/10"
                             style="background: rgba(21, 34, 46, 0.95); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);">
                            <h3 class="text-lg font-display font-bold text-red-400 mb-2">Are you sure?</h3>
                            <p class="text-sm text-gray-400 mb-5">This action cannot be undone. Enter your password to confirm.</p>

                            <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
                                @csrf
                                @method('delete')
                                <input type="password" name="password" placeholder="Your password"
                                       class="form-input-dark" required>
                                @error('password', 'userDeletion') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror

                                <div class="flex gap-3">
                                    <button type="button" @click="close" class="px-5 py-3 text-sm font-semibold text-gray-300 bg-white/5 border border-white/10 hover:bg-white/10 hover:text-white rounded-xl transition-colors flex-1">Cancel</button>
                                    <button type="submit" class="flex-1 px-5 py-3 text-sm font-semibold text-white bg-red-600 rounded-xl hover:bg-red-700 transition-colors">
                                        Yes, Delete Account
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
