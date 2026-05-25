{{-- ============================================================
    Holiday Packages Listing — Search, Filter, Grid with Pagination
    ============================================================ --}}
@extends('layouts.app')

@section('title', 'Holiday Packages')
@section('meta_description', 'Browse curated holiday packages — honeymoon escapes, adventure treks, family fun, luxury retreats, and budget-friendly trips worldwide.')

@section('content')

    {{-- Page Header --}}
    <section class="relative -mt-16 md:-mt-20 pt-28 md:pt-32 pb-12 md:pb-16 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-travo-darkest via-travo-dark to-travo-darker"></div>
        <div class="travo-clouds absolute inset-0"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="travo-heading mb-4">Holiday Packages</h1>
            <p class="text-gray-400 max-w-xl mx-auto text-sm md:text-base">
                Curated travel experiences for every style and budget — from romantic getaways to adrenaline-fueled adventures.
            </p>
        </div>
    </section>

    {{-- AI Planner CTA Banner --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-20 mb-8">
        <a href="{{ route('ai-planner.index') }}"
           class="block bg-gradient-to-r from-travo-green/10 to-emerald-600/10 border border-travo-green/20 rounded-2xl p-5 md:p-6 backdrop-blur-sm hover:border-travo-green/40 transition-all duration-300 group">
            <div class="flex flex-col sm:flex-row items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-travo-green/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-travo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <div class="text-center sm:text-left flex-1">
                    <h3 class="text-white font-bold text-base mb-1 group-hover:text-travo-green transition-colors">✨ AI Trip Planner — Create Your Perfect Holiday</h3>
                    <p class="text-gray-400 text-sm">Let our AI design a personalized itinerary based on your preferences, budget, and travel style.</p>
                </div>
                <svg class="w-5 h-5 text-travo-green group-hover:translate-x-1 transition-transform flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>
    </section>

    {{-- Filtering Tabs & Sub-regions --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        @php
            $activeTab = 'all';
            if (request('type') === 'domestic' || (request('region') && in_array(request('region'), $domesticRegions))) {
                $activeTab = 'domestic';
            } elseif (request('type') === 'international' || (request('region') && in_array(request('region'), $internationalRegions))) {
                $activeTab = 'international';
            } elseif (request('category')) {
                $activeTab = 'categories';
            }
        @endphp

        <div class="border-b border-white/10 mb-6">
            <nav class="flex space-x-6 md:space-x-8 overflow-x-auto pb-1" aria-label="Tabs">
                <a href="{{ route('packages.index', request()->except('page', 'type', 'region', 'category')) }}"
                   class="pb-4 px-1 border-b-2 font-medium text-sm md:text-base whitespace-nowrap transition-all duration-200 {{ $activeTab === 'all' ? 'border-travo-green text-travo-green font-semibold' : 'border-transparent text-gray-400 hover:text-white hover:border-gray-300' }}">
                    🌐 All Packages
                </a>
                <a href="{{ route('packages.index', array_merge(request()->except('page', 'type', 'region', 'category'), ['type' => 'domestic'])) }}"
                   class="pb-4 px-1 border-b-2 font-medium text-sm md:text-base whitespace-nowrap transition-all duration-200 {{ $activeTab === 'domestic' ? 'border-travo-green text-travo-green font-semibold' : 'border-transparent text-gray-400 hover:text-white hover:border-gray-300' }}">
                    🇮🇳 Domestic Holidays
                </a>
                <a href="{{ route('packages.index', array_merge(request()->except('page', 'type', 'region', 'category'), ['type' => 'international'])) }}"
                   class="pb-4 px-1 border-b-2 font-medium text-sm md:text-base whitespace-nowrap transition-all duration-200 {{ $activeTab === 'international' ? 'border-travo-green text-travo-green font-semibold' : 'border-transparent text-gray-400 hover:text-white hover:border-gray-300' }}">
                    ✈️ International Holidays
                </a>
                <a href="{{ route('packages.index', array_merge(request()->except('page', 'type', 'region', 'category'), ['category' => $categories[0]])) }}"
                   class="pb-4 px-1 border-b-2 font-medium text-sm md:text-base whitespace-nowrap transition-all duration-200 {{ $activeTab === 'categories' ? 'border-travo-green text-travo-green font-semibold' : 'border-transparent text-gray-400 hover:text-white hover:border-gray-300' }}">
                    🏷️ Package Types
                </a>
            </nav>
        </div>

        {{-- Sub-filters (Chips) depending on active tab --}}
        @if($activeTab === 'domestic')
            <div class="flex gap-2 overflow-x-auto pb-3 scrollbar-hide">
                <a href="{{ route('packages.index', array_merge(request()->except('page', 'region'), ['type' => 'domestic'])) }}"
                   class="flex-shrink-0 px-4 py-2 rounded-full text-xs md:text-sm font-medium transition-all duration-200 {{ !request('region') ? 'bg-travo-green text-white shadow-lg shadow-travo-green/20' : 'bg-travo-mid/50 text-gray-400 hover:bg-travo-mid hover:text-white border border-white/5' }}">
                    All Regions
                </a>
                @foreach($domesticRegions as $region)
                    <a href="{{ route('packages.index', array_merge(request()->except('page', 'region'), ['type' => 'domestic', 'region' => $region])) }}"
                       class="flex-shrink-0 px-4 py-2 rounded-full text-xs md:text-sm font-medium transition-all duration-200 {{ request('region') === $region ? 'bg-travo-green text-white shadow-lg shadow-travo-green/20' : 'bg-travo-mid/50 text-gray-400 hover:bg-travo-mid hover:text-white border border-white/5' }}">
                        {{ $region }}
                    </a>
                @endforeach
            </div>
        @elseif($activeTab === 'international')
            <div class="flex gap-2 overflow-x-auto pb-3 scrollbar-hide">
                <a href="{{ route('packages.index', array_merge(request()->except('page', 'region'), ['type' => 'international'])) }}"
                   class="flex-shrink-0 px-4 py-2 rounded-full text-xs md:text-sm font-medium transition-all duration-200 {{ !request('region') ? 'bg-travo-green text-white shadow-lg shadow-travo-green/20' : 'bg-travo-mid/50 text-gray-400 hover:bg-travo-mid hover:text-white border border-white/5' }}">
                    All Regions
                </a>
                @foreach($internationalRegions as $region)
                    <a href="{{ route('packages.index', array_merge(request()->except('page', 'region'), ['type' => 'international', 'region' => $region])) }}"
                       class="flex-shrink-0 px-4 py-2 rounded-full text-xs md:text-sm font-medium transition-all duration-200 {{ request('region') === $region ? 'bg-travo-green text-white shadow-lg shadow-travo-green/20' : 'bg-travo-mid/50 text-gray-400 hover:bg-travo-mid hover:text-white border border-white/5' }}">
                        {{ $region }}
                    </a>
                @endforeach
            </div>
        @elseif($activeTab === 'categories')
            <div class="flex gap-2 overflow-x-auto pb-3 scrollbar-hide">
                @foreach($categories as $cat)
                    <a href="{{ route('packages.index', array_merge(request()->except('page', 'type', 'region'), ['category' => $cat])) }}"
                       class="flex-shrink-0 px-4 py-2 rounded-full text-xs md:text-sm font-medium transition-all duration-200 {{ request('category') === $cat ? 'bg-travo-green text-white shadow-lg shadow-travo-green/20' : 'bg-travo-mid/50 text-gray-400 hover:bg-travo-mid hover:text-white border border-white/5' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 md:pb-16">
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- Sidebar Filters --}}
            <aside class="lg:w-64 flex-shrink-0" x-data="{ filtersOpen: false }">
                <button @click="filtersOpen = !filtersOpen"
                        class="lg:hidden w-full flex items-center justify-between px-4 py-3 bg-travo-darker/80 rounded-xl border border-white/10 mb-4">
                    <span class="text-sm font-medium text-gray-300">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Filters
                    </span>
                    <svg class="w-4 h-4 text-gray-400 transition-transform" :class="filtersOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <form method="GET" action="{{ route('packages.index') }}"
                      class="space-y-5"
                      :class="filtersOpen ? 'block' : 'hidden lg:block'">

                    {{-- Hidden parameters to preserve tab state --}}
                    @if(request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                    @if(request('region'))
                        <input type="hidden" name="region" value="{{ request('region') }}">
                    @endif
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    {{-- Search --}}
                    <div class="bg-travo-darker/60 rounded-xl p-4 border border-white/5">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Search</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Search packages..."
                                   class="form-input-dark pl-10 text-sm">
                        </div>
                    </div>

                    {{-- Budget Filter --}}
                    <div class="bg-travo-darker/60 rounded-xl p-4 border border-white/5">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Budget Range</label>
                        <select name="budget" class="form-input-dark text-sm">
                            <option value="">Any Budget</option>
                            <option value="budget" {{ request('budget') === 'budget' ? 'selected' : '' }}>💰 Under $500</option>
                            <option value="mid" {{ request('budget') === 'mid' ? 'selected' : '' }}>💰💰 $500 - $2,000</option>
                            <option value="premium" {{ request('budget') === 'premium' ? 'selected' : '' }}>💰💰💰 $2,000 - $5,000</option>
                            <option value="luxury" {{ request('budget') === 'luxury' ? 'selected' : '' }}>👑 $5,000+</option>
                        </select>
                    </div>

                    {{-- Apply / Reset --}}
                    <div class="flex gap-3">
                        <button type="submit" class="btn-travo flex-1 text-center text-sm py-2.5">Apply</button>
                        <a href="{{ route('packages.index') }}" class="flex-1 text-center py-2.5 rounded-lg text-sm font-medium text-gray-400 bg-travo-mid/30 border border-white/5 hover:bg-travo-mid/50 hover:text-white transition-all">Reset</a>
                    </div>
                </form>
            </aside>

            {{-- Main Content --}}
            <div class="flex-1">
                {{-- Results Header --}}
                <div class="flex items-center justify-between mb-6">
                    <p class="text-sm text-gray-400">
                        <span class="font-semibold text-white">{{ $packages->total() }}</span>
                        {{ Str::plural('package', $packages->total()) }} found
                    </p>
                    <div class="flex items-center space-x-2">
                        <label class="text-sm text-gray-500">Sort:</label>
                        <select onchange="window.location.href = this.value" class="text-sm border border-white/10 rounded-lg px-3 py-1.5 bg-travo-darker text-white focus:ring-travo-green focus:border-travo-green">
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'featured', 'order' => 'desc']) }}"
                                    {{ request('sort', 'featured') === 'featured' ? 'selected' : '' }}>Featured</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'rating', 'order' => 'desc']) }}"
                                    {{ request('sort') === 'rating' ? 'selected' : '' }}>Top Rated</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price', 'order' => 'asc']) }}"
                                    {{ request('sort') === 'price' && request('order') === 'asc' ? 'selected' : '' }}>Price: Low → High</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price', 'order' => 'desc']) }}"
                                    {{ request('sort') === 'price' && request('order') === 'desc' ? 'selected' : '' }}>Price: High → Low</option>
                        </select>
                    </div>
                </div>

                {{-- Package Grid --}}
                @if($packages->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($packages as $package)
                            @include('components.package-card', ['package' => $package])
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $packages->links() }}
                    </div>
                @else
                    @include('components.empty-state', [
                        'icon' => '📦',
                        'title' => 'No packages found',
                        'description' => 'Try adjusting your filters or search terms.',
                        'actionUrl' => route('packages.index'),
                        'actionText' => 'Clear Filters',
                    ])
                @endif
            </div>
        </div>
    </div>

@endsection
