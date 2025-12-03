<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Poll;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class VoteController extends Controller
{
    /**
     * Menampilkan daftar polling yang tersedia untuk user
     * Ini untuk halaman Polling Management di sidebar user
     */
    public function availablePolls()
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $polls = Poll::with(['category', 'choices'])
            ->where(function($query) {
                $query->where('status', 'Aktif')
                      ->orWhere('status', 'active');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($polls as $poll) {
            $hasVoted = Vote::where('poll_id', $poll->id)
                ->where('user_id', $userId)
                ->exists();
                
            $poll->hasUserVoted = $hasVoted;
        }

        return view('user.polling-management', compact('polls'));
    }
    
    /**
     * Menampilkan detail polling untuk voting
     */
    public function show($pollId)
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $poll = Poll::findOrFail($pollId);
        
        if (!in_array($poll->status, ['active', 'Aktif'])) {
            return redirect()->route('user.polling-management')
                ->with('error', 'Polling sudah tidak aktif.');
        }
        
        $hasVoted = Vote::where('poll_id', $poll->id)
            ->where('user_id', $userId)
            ->exists();
            
        if ($hasVoted) {
            return redirect()->route('user.vote.result', $poll->id)
                ->with('info', 'Anda sudah melakukan voting untuk polling ini.');
        }
        
        $poll->load('choices');
        
        return view('user.voting.detail', compact('poll'));
    }

    /**
     * Proses voting
     */
    public function store(Request $request, $pollId)
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $poll = Poll::findOrFail($pollId);
        
        $request->validate([
            'choice_id' => 'required|exists:poll_choices,id'
        ]);

        $existingVote = Vote::where('poll_id', $poll->id)
            ->where('user_id', $userId)
            ->first();

        if ($existingVote) {
            return redirect()->route('user.vote.show', $poll->id)
                ->with('error', 'Anda sudah melakukan voting untuk polling ini.');
        }

        if (!in_array($poll->status, ['active', 'Aktif'])) {
            return redirect()->route('user.polling-management')
                ->with('error', 'Polling sudah tidak aktif.');
        }

        try {
            DB::transaction(function () use ($request, $poll, $userId) {
                Vote::create([
                    'poll_id' => $poll->id,
                    'choice_id' => $request->choice_id,
                    'user_id' => $userId,
                    'voted_at' => now(),
                ]);

                DB::table('poll_choices')
                    ->where('id', $request->choice_id)
                    ->increment('vote_count');
            });

            return redirect()->route('user.vote.result', $poll->id)
                ->with('success', 'Vote berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan hasil voting
     */
    public function result($pollId)
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $poll = Poll::findOrFail($pollId);
        
        $hasVoted = Vote::where('poll_id', $poll->id)
            ->where('user_id', $userId)
            ->exists();
            
        if (!$hasVoted) {
            return redirect()->route('user.vote.show', $poll->id)
                ->with('error', 'Anda belum melakukan voting pada polling ini.');
        }

        $poll->load('choices');

        $totalVotes = 0;
        
        foreach ($poll->choices as $choice) {
            $choice->votes_count = Vote::where('poll_id', $poll->id)
                ->where('choice_id', $choice->id)
                ->count();
            $totalVotes += $choice->votes_count;
        }

        $userVote = Vote::where('poll_id', $poll->id)
            ->where('user_id', $userId)
            ->first();

        return view('user.voting.results', compact('poll', 'totalVotes', 'userVote'));
    }
}