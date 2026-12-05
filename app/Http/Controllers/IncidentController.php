<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncidentController extends Controller
{
    public function index()
    {
        $incidents = Incident::latest()->get();
        return view('incidents.index', compact('incidents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'severity' => 'required|in:low,medium,high',
            'environment' => 'required|string|max:30',
            'notes' => 'nullable|string|max:1000',
        ]);

        Incident::create($validated);

        return redirect()->route('incidents.index')->with('status', 'Incident logged.');
    }

    public function health()
    {
        DB::connection()->getPdo();
        DB::select('SELECT 1');

        return response('OK', 200)->header('Content-Type', 'text/plain');
    }
}
