<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $applications = Application::with('user')->latest()->get();

        return view('admin.index', compact('applications'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $validated = $request->validate([
            'status' => 'required|in:Новая,Идет обучение,Обучение завершено',
        ]);

        $application->update(['status' => $validated['status']]);

        return back()->with('success', 'Статус заявки обновлён.');
    }
}
