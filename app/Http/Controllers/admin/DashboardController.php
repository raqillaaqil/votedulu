<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poll;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
 public function index()
{
    $totalPolls = Poll::count();
    $activePolls = Poll::where('status', 'active')->count();
    $totalUsers = User::where('role', 'user')->count();
    $totalVotes = Vote::count();
    
    // Hitung partisipasi
    $votersWhoVoted = User::where('role', 'user')->has('votes')->count();
    $participationRate = $totalUsers > 0 ? round(($votersWhoVoted / $totalUsers) * 100) : 0;
    
    // TAMBAHKAN relasi creator
    $recentPolls = Poll::with('creator') // LOAD relasi creator
        ->latest()
        ->take(5)
        ->get();
    
    $popularPolls = Poll::withCount('votes')
        ->orderBy('votes_count', 'desc')
        ->take(5)
        ->get();
    
    return view('admin.dashboard', compact(
        'totalPolls',
        'activePolls',
        'totalUsers',
        'totalVotes',
        'participationRate',
        'recentPolls',
        'popularPolls'
    ));
}
    
    public function getStats()
{
    $stats = [
        'active_users' => \App\Models\User::where('is_active', true)->count(),
        'today_votes' => \App\Models\Vote::whereDate('voted_at', today())->count(),
        'ongoing_polls' => \App\Models\Poll::where('status', 'active')
                            ->where('start_date', '<=', now())
                            ->where('end_date', '>=', now())
                            ->count(),
        'last_update' => now()->format('H:i:s')
    ];

    return response()->json($stats);
}

public function dashboard()
{
    $totalPolls = Poll::count();
    $totalVoters = User::count(); // atau User::where('is_voter', true)->count()
    $totalVotes = Vote::count();
    
    // Hitung partisipasi sederhana
    $votersWhoVoted = User::has('votes')->count();
    $participationRate = $totalVoters > 0 ? round(($votersWhoVoted / $totalVoters) * 100) : 0;
    
    return view('dashboard', compact(
        'totalPolls',
        'totalVoters',
        'totalVotes',
        'participationRate'
    ));
}


}