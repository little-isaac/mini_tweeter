<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
    /**
     * Display a listing of tweets (timeline).
     */
    public function index()
    {
        $tweets = Tweet::with('user')
            ->latest()
            ->paginate(15);

        return view('tweets.index', compact('tweets'));
    }

    /**
     * Show the form for creating a new tweet.
     */
    public function create()
    {
        return view('tweets.create');
    }

    /**
     * Store a newly created tweet.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:280'],
        ]);

        Auth::user()->tweets()->create($validated);

        return redirect()->route('tweets.index')
            ->with('success', 'Tweet posted!');
    }

    /**
     * Display the specified tweet.
     */
    public function show(Tweet $tweet)
    {
        $tweet->load('user');
        return view('tweets.show', compact('tweet'));
    }

    /**
     * Show the form for editing the specified tweet.
     */
    public function edit(Tweet $tweet)
    {
        if (auth()->id() !== $tweet->user_id) {
            abort(403);
        }
        return view('tweets.edit', compact('tweet'));
    }

    /**
     * Update the specified tweet.
     */
    public function update(Request $request, Tweet $tweet)
    {
        if (auth()->id() !== $tweet->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:280'],
        ]);

        $tweet->update($validated);

        return redirect()->route('tweets.index')
            ->with('success', 'Tweet updated!');
    }

    /**
     * Remove the specified tweet.
     */
    public function destroy(Tweet $tweet)
    {
        if (auth()->id() !== $tweet->user_id) {
            abort(403);
        }
        $tweet->delete();

        return redirect()->route('tweets.index')
            ->with('success', 'Tweet deleted.');
    }
}
