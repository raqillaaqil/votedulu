<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller; // PASTIKAN INI
use App\Models\Poll;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // TAMBAHKAN INI

class VoteController extends Controller // PASTIKAN EXTENDS Controller
{
    // HAPUS constructor jika error
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }
    
    // Tampilkan detail polling untuk voting
    public function show($pollId)
    {
        // GANTI semua auth()->id() dengan Auth::id()
        $userId = Auth::id();
        
        // Jika user tidak login, redirect ke login
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $poll = Poll::findOrFail($pollId);
        
        // Cek apakah polling aktif
        if (!in_array($poll->status, ['active', 'Aktif'])) {
            return redirect()->route('user.polling-management')
                ->with('error', 'Polling sudah tidak aktif.');
        }
        
        // Cek apakah user sudah vote
        $hasVoted = Vote::where('poll_id', $poll->id)
            ->where('user_id', $userId) // PAKAI $userId
            ->exists();
            
        if ($hasVoted) {
            return redirect()->route('user.vote.result', $poll->id)
                ->with('info', 'Anda sudah melakukan voting untuk polling ini.');
        }
        
        // Load choices
        $poll->load('choices');
        
        return view('user.voting.detail', compact('poll'));
    }

    // Proses voting
    public function store(Request $request, $pollId)
    {
        // GANTI semua auth()->id() dengan Auth::id()
        $userId = Auth::id();
        
        // Jika user tidak login, redirect ke login
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $poll = Poll::findOrFail($pollId);
        
        $request->validate([
            'choice_id' => 'required|exists:poll_choices,id'
        ]);

        // Cek apakah user sudah vote
        $existingVote = Vote::where('poll_id', $poll->id)
            ->where('user_id', $userId) // PAKAI $userId
            ->first();

        if ($existingVote) {
            return redirect()->route('user.vote.show', $poll->id)
                ->with('error', 'Anda sudah melakukan voting untuk polling ini.');
        }

        // Cek apakah polling masih aktif
        if (!in_array($poll->status, ['active', 'Aktif'])) {
            return redirect()->route('user.polling-management')
                ->with('error', 'Polling sudah tidak aktif.');
        }

        try {
            DB::transaction(function () use ($request, $poll, $userId) {
                // Simpan vote
                Vote::create([
                    'poll_id' => $poll->id,
                    'choice_id' => $request->choice_id,
                    'user_id' => $userId, // PAKAI $userId
                    'voted_at' => now(),
                ]);

                // Update vote_count di poll_choice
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

    // Tampilkan hasil voting
    public function result($pollId)
    {
        // GANTI semua auth()->id() dengan Auth::id()
        $userId = Auth::id();
        
        // Jika user tidak login, redirect ke login
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $poll = Poll::findOrFail($pollId);
        
        // Cek apakah user sudah vote
        $hasVoted = Vote::where('poll_id', $poll->id)
            ->where('user_id', $userId) // PAKAI $userId
            ->exists();
            
        if (!$hasVoted) {
            return redirect()->route('user.vote.show', $poll->id)
                ->with('error', 'Anda belum melakukan voting pada polling ini.');
        }

        // Load choices
        $poll->load('choices');

        // Hitung votes untuk setiap choice
        $totalVotes = 0;
        
        foreach ($poll->choices as $choice) {
            // Hitung votes untuk choice ini
            $choice->votes_count = Vote::where('poll_id', $poll->id)
                ->where('choice_id', $choice->id)
                ->count();
            $totalVotes += $choice->votes_count;
        }

        $userVote = Vote::where('poll_id', $poll->id)
            ->where('user_id', $userId) // PAKAI $userId
            ->first();

        return view('user.voting.results', compact('poll', 'totalVotes', 'userVote'));
    }

    public function availablePolls()
    {
        // GANTI semua auth()->id() dengan Auth::id()
        $userId = Auth::id();
        
        // Jika user tidak login, redirect ke login
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        // Ambil semua polling yang aktif
        $polls = Poll::with(['category', 'choices'])
            ->where(function($query) {
                $query->where('status', 'Aktif')
                      ->orWhere('status', 'active');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Tambahkan atribut untuk mengecek apakah user sudah vote
        $polls->each(function ($poll) use ($userId) {
            $poll->hasUserVoted = Vote::where('poll_id', $poll->id)
                ->where('user_id', $userId) // PAKAI $userId
                ->exists();
        });

        return view('user.polling-management', compact('polls'));
    }
}