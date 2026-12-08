<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CabinetController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $applications = $user->applications()->latest()->get();
        $reviews = $user->reviews()->with('application')->latest()->get();

        return view('cabinet.index', compact('user', 'applications', 'reviews'));
    }

    public function storeReview(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|exists:applications,id',
            'review_text' => 'required|string|min:10|max:1000',
        ]);

        $application = Application::where('id', $validated['application_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($application->review) {
            return back()->with('error', 'Отзыв по этой заявке уже оставлен.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'application_id' => $application->id,
            'review_text' => $validated['review_text'],
        ]);

        return back()->with('success', 'Отзыв успешно добавлен.');
    }
}
