{{-- ============================================================
    Profile Edit Page — Update personal info, change password, delete account
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')

    <section class="bg-gradient-to-br from-primary-950 to-ocean-900 py-12 -mt-16 md:-mt-20 pt-28 md:pt-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-display font-bold text-white mb-2">Your Profile 👤</h1>
            <p class="text-primary-200">Manage your account settings and personal information</p>
        </div>
    </section>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

        {{-- Profile Information --}}
        <div class="bg-white rounded-2xl shadow-card p-6 md:p-8 border border-gray-100">
            <h2 class="text-xl font-display font-bold text-primary-950 mb-1">Profile Information</h2>
            <p class="text-sm text-gray-500 mb-6">Update your name, email, bio, and profile photo</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('patch')

                {{-- Avatar --}}
                <div class="flex items-center space-x-5">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-primary-400 to-ocean-500 flex items-center justify-center text-white text-2xl font-bold overflow-hidden flex-shrink-0">
                        @if($user->avatar)
                            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <label for="avatar" class="btn-secondary btn-sm cursor-pointer inline-block">
                            📷 Change Photo
                        </label>
                        <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*">
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG or WebP. Max 2MB.</p>
                        @error('avatar') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                           class="form-input-styled" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                           class="form-input-styled" required>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Bio --}}
                <div>
                    <label for="bio" class="block text-sm font-semibold text-gray-700 mb-2">Bio</label>
                    <textarea name="bio" id="bio" rows="3"
                              placeholder="Tell us about yourself as a traveler..."
                              class="form-input-styled">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                    <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                           placeholder="+1 (555) 000-0000"
                           class="form-input-styled">
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-primary">Save Changes</button>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="bg-white rounded-2xl shadow-card p-6 md:p-8 border border-gray-100">
            <h2 class="text-xl font-display font-bold text-primary-950 mb-1">Change Password</h2>
            <p class="text-sm text-gray-500 mb-6">Ensure your account uses a long, random password to stay secure</p>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                @method('put')

                <div>
                    <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">Current Password</label>
                    <input type="password" name="current_password" id="current_password" class="form-input-styled" autocomplete="current-password">
                    @error('current_password', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                    <input type="password" name="password" id="password" class="form-input-styled" autocomplete="new-password">
                    @error('password', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-input-styled" autocomplete="new-password">
                    @error('password_confirmation', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-primary">Update Password</button>
            </form>
        </div>

        {{-- Delete Account --}}
        <div class="bg-white rounded-2xl shadow-card p-6 md:p-8 border border-red-100" x-data="confirmModal">
            <h2 class="text-xl font-display font-bold text-red-700 mb-1">Delete Account</h2>
            <p class="text-sm text-gray-500 mb-6">
                Once your account is deleted, all of its data will be permanently removed. Please enter your password to confirm.
            </p>

            <button @click="show" class="px-5 py-2.5 text-sm font-semibold text-red-600 border-2 border-red-200 rounded-xl hover:bg-red-50 transition-colors">
                Delete My Account
            </button>

            {{-- Confirmation Modal --}}
            <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
                <div x-show="open"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     @click.outside="close"
                     class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-lg font-display font-bold text-red-700 mb-2">Are you sure?</h3>
                    <p class="text-sm text-gray-500 mb-5">This action cannot be undone. Enter your password to confirm.</p>

                    <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
                        @csrf
                        @method('delete')
                        <input type="password" name="password" placeholder="Your password"
                               class="form-input-styled" required>
                        @error('password', 'userDeletion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                        <div class="flex gap-3">
                            <button type="button" @click="close" class="btn-secondary flex-1">Cancel</button>
                            <button type="submit" class="flex-1 px-5 py-3 text-sm font-semibold text-white bg-red-600 rounded-xl hover:bg-red-700 transition-colors">
                                Yes, Delete Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
