<?php

namespace App\Http\Controllers;

use App\Models\Capsule;

class HomeController extends Controller
{
    public function index()
    {
        $publicCapsules = Capsule::with('user')
            ->publicUnlocked()
            ->latest('unlock_at')
            ->take(6)
            ->get();

        $stats = [
            'total' => Capsule::count(),
            'unlocked' => Capsule::unlocked()->count(),
            'sealed' => Capsule::sealed()->count(),
        ];

        return view('home', compact('publicCapsules', 'stats'));
    }
}
