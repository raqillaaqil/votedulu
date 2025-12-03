<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Poll;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        // Ambil semua polling yang tidak draft
        $polls = Poll::where('status', '!=', 'draft')
            ->orderBy('created_at', 'desc')
            ->get();

        // Tentukan status polling (Belum Dimulai, Aktif, Selesai)
        foreach ($polls as $poll) {
            if (now()->lt($poll->start_date)) {
                $poll->state = 'upcoming';
            } elseif (now()->between($poll->start_date, $poll->end_date)) {
                $poll->state = 'active';
            } else {
                $poll->state = 'finished';
            }
        }

        return view('user.dashboard', compact('polls'));
    }


    public function votingDetail($pollId)
    {
        $poll = Poll::with(['category', 'creator', 'choices'])
            ->findOrFail($pollId);

        // Cek apakah user sudah vote di polling ini
        $hasVoted = Vote::where('user_id', Auth::id())
            ->where('poll_id', $pollId)
            ->exists();

        if ($hasVoted) {
            return redirect()->route('user.voting.results', $pollId)
                ->with('info', 'Anda sudah melakukan voting pada polling ini.');
        }

        return view('user.voting-detail', compact('poll'));
    }

    public function votingResults($pollId)
    {
        $poll = Poll::with(['category', 'choices.votes'])
            ->findOrFail($pollId);

        return view('user.voting-results', compact('poll'));
    }

    // app/Http/Controllers/User/UserController.php

    public function pollingManagement()
    {
        $user = Auth::user();

        // UBAH NAMA VARIABEL MENJADI $polls
        $polls = Poll::with(['category', 'choices'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Mengirim variabel $polls
        return view('user.polling-management', compact('polls'));
    }

    public function resetPassword()
    {
        return view('user.reset-password');
    }

    public function profile()
    {
        $polls = \App\Models\Poll::where('status', 'active')->get();
        return view('user.profile', compact('polls'));
    }
}
