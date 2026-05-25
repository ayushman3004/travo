<?php

namespace App\Http\Controllers;

use App\Models\HolidayPackage;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * HolidayPackageController — handles holiday package listing and detail pages.
 */
class HolidayPackageController extends Controller
{
    /**
     * Display a paginated listing of holiday packages with search & filters.
     */
    public function index(Request $request): View
    {
        $packages = HolidayPackage::query()
            ->search($request->input('search'))
            ->filterByType($request->input('type'))
            ->filterByRegion($request->input('region'))
            ->filterByCategory($request->input('category'))
            ->filterByBudget($request->input('budget'))
            ->orderBy($request->input('sort', 'featured'), $request->input('order', 'desc'))
            ->paginate(12)
            ->withQueryString();

        $categories = HolidayPackage::categories();

        $domesticRegions = HolidayPackage::where('type', 'domestic')
            ->whereNotNull('region')
            ->distinct()
            ->pluck('region')
            ->toArray();

        $internationalRegions = HolidayPackage::where('type', 'international')
            ->whereNotNull('region')
            ->distinct()
            ->pluck('region')
            ->toArray();

        return view('packages.index', compact('packages', 'categories', 'domesticRegions', 'internationalRegions'));
    }

    /**
     * Display a single holiday package with details and related packages.
     */
    public function show(string $id): View
    {
        $package = HolidayPackage::findOrFail($id);

        $related = HolidayPackage::where('category', $package->category)
            ->where('id', '!=', $package->id)
            ->limit(3)
            ->get();

        return view('packages.show', compact('package', 'related'));
    }
}
