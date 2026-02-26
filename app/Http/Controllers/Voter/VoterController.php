<?php

namespace App\Http\Controllers\Voter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Candidate;
use App\Models\Vote;
class VoterController extends Controller
{
    public function index()
    {
        $candidates = Candidate::all();
        return view('vote.index', compact('candidates'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
        ]);
        $user = auth()->user();
        if (Vote::where('user_id', $user->id)->exists()) {
            return redirect()->back()->with('error', 'You have already voted.');
        }
        Vote::create([
            'user_id' => $user->id,
            'candidate_id' => $request->candidate_id,
        ]);
        return redirect()->route('vote.index')->with('success', 'Your vote has been cast successfully.');
    }
}
