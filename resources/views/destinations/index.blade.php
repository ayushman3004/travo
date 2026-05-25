{{-- ============================================================
    Destination Listing Page — Search, Filter, Grid with Pagination
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Explore Destinations')
@section('meta_description', 'Browse and discover amazing travel destinations. Filter by category, budget, and season to find your perfect getaway.')

@section('content')

    {{-- Page Header --}}
    <section class="bg-gradient-to-br from-primary-950 to-ocean-900 py-12 md:py-16 -mt-16 md:-mt-20 pt-28 md:pt-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-4xl font-display font-bold text-white mb-3">
                Explore Destinations 🌍
            </h1>
            <p class="text-primary-200 max-w-xl mx-auto">
                Discover your next adventure from our curated collection of incredible places
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- Sidebar Filters --}}
            <aside class="lg:w-64 flex-shrink-0" x-data="{ filtersOpen: false }">
                {{-- Mobile Filter Toggle --}}
                <button @click="filtersOpen = !filtersOpen"
                        class="lg:hidden w-full flex items-center justify-between px-4 py-3 bg-white rounded-xl shadow-sm border border-gray-100 mb-4">
                    <span class="text-sm font-medium text-gray-700">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                        Filters
                    </span>
                    <svg class="w-4 h-4 transition-transform" :class="filtersOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>

                {{-- Filters Form --}}
                <form method="GET" action="{{ route('destinations.index') }}"
                      class="space-y-6"
                      :class="filtersOpen ? 'block' : 'hidden lg:block'">

                    {{-- Search --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Search</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Search destinations..."
                                   class="form-input-styled pl-10"
                                   id="filter-search-input">
                        </div>
                    </div>

                    {{-- Category Filter --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Category</label>
                        <div class="space-y-2">
                            @foreach($categories as $cat)
                                <label class="flex items-center cursor-pointer group">
                                    <input type="radio" name="category" value="{{ $cat }}"
                                           {{ request('category') === $cat ? 'checked' : '' }}
                                           class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500">
                                    <span class="ml-2 text-sm text-gray-600 group-hover:text-primary-700 transition-colors">{{ $cat }}</span>
                                </label>
                            @endforeach
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="category" value=""
                                       {{ !request('category') ? 'checked' : '' }}
                                       class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-600 group-hover:text-primary-700 transition-colors">All Categories</span>
                            </label>
                        </div>
                    </div>

                    {{-- Budget Filter --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Budget</label>
                        <select name="budget" class="form-input-styled" id="filter-budget-select">
                            <option value="">Any Budget</option>
                            <option value="low" {{ request('budget') === 'low' ? 'selected' : '' }}>💰 Budget (Under $500)</option>
                            <option value="medium" {{ request('budget') === 'medium' ? 'selected' : '' }}>💰💰 Mid-Range ($300-$1500)</option>
                            <option value="high" {{ request('budget') === 'high' ? 'selected' : '' }}>💰💰💰 Luxury ($1000+)</option>
                        </select>
                    </div>

                    {{-- Season Filter --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Best Season</label>
                        <select name="season" class="form-input-styled" id="filter-season-select">
                            <option value="">Any Season</option>
                            @foreach($seasons as $season)
                                <option value="{{ $season }}" {{ request('season') === $season ? 'selected' : '' }}>{{ $season }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Apply / Reset --}}
                    <div class="flex gap-3">
                        <button type="submit" class="btn-primary flex-1 text-center">Apply</button>
                        <a href="{{ route('destinations.index') }}" class="btn-secondary flex-1 text-center">Reset</a>
                    </div>
                </form>
            </aside>

            {{-- Main Content --}}
            <div class="flex-1">
                {{-- Results Header --}}
                <div class="flex items-center justify-between mb-6">
                    <p class="text-sm text-gray-500">
                        <span class="font-semibold text-gray-700">{{ $destinations->total() }}</span>
                        {{ Str::plural('destination', $destinations->total()) }} found
                    </p>
                    <div class="flex items-center space-x-2">
                        <label class="text-sm text-gray-500">Sort by:</label>
                        <select onchange="window.location.href = this.value" class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 bg-white focus:ring-primary-500 focus:border-primary-500">
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'rating', 'order' => 'desc']) }}"
                                    {{ request('sort', 'rating') === 'rating' ? 'selected' : '' }}>Top Rated</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'order' => 'desc']) }}"
                                    {{ request('sort') === 'created_at' ? 'selected' : '' }}>Newest</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'name', 'order' => 'asc']) }}"
                                    {{ request('sort') === 'name' ? 'selected' : '' }}>Name A-Z</option>
                        </select>
                    </div>
                </div>

                {{-- Destination Grid --}}
                @if($destinations->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($destinations as $destination)
                            @include('components.destination-card', ['destination' => $destination])
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-10">
                        {{ $destinations->links() }}
                    </div>
                @else
                    @include('components.empty-state', [
                        'icon' => '🔍',
                        'title' => 'No destinations found',
                        'description' => 'Try adjusting your filters or search terms to find what you\'re looking for.',
                        'actionUrl' => route('destinations.index'),
                        'actionText' => 'Clear Filters',
                    ])
                @endif
            </div>
        </div>
    </div>

@endsection
