<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $totalVoters =User::where('role', 'voter')->count();
        $totalVotes = Vote::count();
        $totalCandidates = Candidate::withCount('votes')->count();
        return view('admin.dashboard', 
        compact('totalVoters', 'totalVotes', 'totalCandidates'));
    }
    public function results()
    {
        $candidates = Candidate::withCount('votes')->get();
        return view('admin.results', compact('candidates'));
    }
}
