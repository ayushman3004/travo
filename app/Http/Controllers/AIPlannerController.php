<?php

namespace App\Http\Controllers;

use App\Models\AiGeneratedTrip;
use App\Services\OpenAITravelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AIPlannerController — handles the AI-powered trip planner form and results.
 */
class AIPlannerController extends Controller
{
    public function __construct(
        protected OpenAITravelService $aiService
    ) {}

    /**
     * Show the multi-step AI planner form.
     */
    public function index(): View
    {
        return view('ai-planner.index');
    }

    /**
     * Validate input, call AI service, store result, redirect to result page.
     */
    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'destination'      => ['required', 'string', 'max:255'],
            'budget'           => ['required', 'string', 'max:50'],
            'travelers'        => ['required', 'integer', 'min:1', 'max:20'],
            'duration'         => ['required', 'string', 'max:50'],
            'travel_style'     => ['required', 'string', 'max:50'],
            'interests'        => ['nullable', 'array'],
            'interests.*'      => ['string', 'max:100'],
            'food_preferences' => ['nullable', 'string', 'max:255'],
            'hotel_type'       => ['nullable', 'string', 'max:100'],
            'transportation'   => ['nullable', 'string', 'max:100'],
            'activities'       => ['nullable', 'array'],
            'activities.*'     => ['string', 'max:100'],
            'departure_city'   => ['nullable', 'string', 'max:255'],
            'travel_month'     => ['nullable', 'string', 'max:50'],
        ]);

        try {
            // Call AI service
            $result = $this->aiService->generate($validated);

            // Store in database
            $trip = AiGeneratedTrip::create([
                'user_id'          => auth()->id(),
                'preferences'      => $validated,
                'result'           => $result,
                'destination'      => $result['destination'] ?? $validated['destination'],
                'duration'         => $validated['duration'],
                'estimated_budget' => $result['budget_breakdown']['total'] ?? null,
            ]);

            return redirect()
                ->route('ai-planner.result', $trip->id)
                ->with('success', 'Your personalized trip has been generated! ✨');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'AI Trip Generation failed: ' . $e->getMessage());
        }
    }

    /**
     * Display the AI-generated trip result.
     */
    public function result(string $id): View
    {
        $trip = AiGeneratedTrip::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('ai-planner.result', compact('trip'));
    }
}
