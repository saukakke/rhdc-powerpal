<?php

namespace App\Http\Controllers;
use App\Models\Outage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;  // For events

class OutageController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'area' => 'required|string',
            'duration_estimate' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        $outage = Outage::create([
            'area' => $validated['area'],
            'start_time' => now(),
            'duration_estimate' => $validated['duration_estimate'] ?? null,
            'note' => $validated['note'] ?? null,
        ]);

        broadcast(new \App\Events\OutageReported($outage))->toOthers();

        // Queue email notifications
        $subscribers = Subscription::whereJsonContains('areas', $outage->area)->get();
        foreach ($subscribers as $subscriber) {
            Mail::to($subscriber->email)->queue(new OutageAlert($outage));
        }

        return redirect()->back()->with('success', 'Outage reported! Alerts queued.');
    }

    public function dashboard()
    {
        $reports = Outage::orderBy('created_at', 'desc')->limit(50)->get();
        return view('dashboard', compact('reports'));
    }
}