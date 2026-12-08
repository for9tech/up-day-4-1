<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function create()
    {
        $courses = [
            'Повышение квалификации',
            'Переподготовка',
            'Охрана труда',
        ];

        $payments = [
            'Банковская карта',
            'Электронный кошелек',
            'По счету для юр. лиц',
            'Рассрочка',
        ];

        return view('applications.create', compact('courses', 'payments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course' => 'required|in:Повышение квалификации,Переподготовка,Охрана труда',
            'start_date' => 'required|date|after_or_equal:today',
            'payment_method' => 'required|in:Банковская карта,Электронный кошелек,По счету для юр. лиц,Рассрочка',
        ]);

        Application::create([
            'user_id' => Auth::id(),
            'course' => $validated['course'],
            'start_date' => $validated['start_date'],
            'payment_method' => $validated['payment_method'],
            'status' => 'Новая',
        ]);

        return redirect()->route('cabinet')->with('success', 'Заявка успешно отправлена! Статус: Новая.');
    }
}
