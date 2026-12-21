<?php

namespace App\Http\Controllers;

use App\Models\Capsule;
use Illuminate\Http\Request;

class CapsuleController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $sealedCapsules = $user->capsules()
            ->sealed()
            ->orderBy('unlock_at')
            ->get()
            ->each(function (Capsule $capsule) {
                // Defense-in-depth: never expose sealed content to the view layer.
                $capsule->setAttribute('message_body', null);
                $capsule->setAttribute('image_path', null);
            });

        $unlockedCapsules = $user->capsules()
            ->unlocked()
            ->orderByDesc('unlock_at')
            ->get();

        return view('capsules.index', compact('sealedCapsules', 'unlockedCapsules'));
    }

    public function create()
    {
        return view('capsules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_email' => ['nullable', 'email', 'max:255'],
            'message_body' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'mood_tag' => ['required', 'string', 'max:40'],
            'unlock_at' => ['required', 'date', 'after:now'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('capsules', 'public');
        }

        $capsule = $request->user()->capsules()->create([
            'title' => $validated['title'],
            'recipient_name' => $validated['recipient_name'],
            'recipient_email' => $validated['recipient_email'] ?? null,
            'message_body' => $validated['message_body'],
            'image_path' => $imagePath,
            'mood_tag' => $validated['mood_tag'],
            'unlock_at' => $validated['unlock_at'],
            'is_public' => $request->boolean('is_public'),
        ]);

        return redirect()
            ->route('vault')
            ->with('status', 'Your capsule "' . $capsule->title . '" has been sealed. Share link: ' . route('capsules.shared', $capsule->share_code));
    }

    public function showShared(string $shareCode)
    {
        $capsule = Capsule::with('user')->where('share_code', $shareCode)->firstOrFail();

        $isUnlocked = $capsule->isUnlocked();

        // Strict date-lock: strip sensitive content when sealed (UI + controller).
        if (! $isUnlocked) {
            $capsule->setAttribute('message_body', null);
            $capsule->setAttribute('image_path', null);
        }

        return view('capsules.show', [
            'capsule' => $capsule,
            'isUnlocked' => $isUnlocked,
            'isOwner' => auth()->check() && auth()->id() === $capsule->user_id,
        ]);
    }
}
