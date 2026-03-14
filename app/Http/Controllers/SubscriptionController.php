<?php

namespace App\Http\Controllers;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'areas' => 'required|array',
        ]);

        Subscription::create([
            'email' => $validated['email'],
            'areas' => json_encode($validated['areas']),
        ]);

        return redirect()->back()->with('success', 'Subscribed!');
    }
}