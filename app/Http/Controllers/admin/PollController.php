<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poll;
use App\Models\Category;
use App\Models\PollChoice;
use App\Exports\PollsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;



class PollController extends Controller
{
    // INDEX - List semua polling
    public function index()
    {
        $polls = Poll::with(['category', 'creator', 'choices'])
            ->latest()
            ->paginate(10);

        return view('admin.polls.index', compact('polls'));
    }

    // CREATE - Form buat polling baru
    public function create()
    {
        $categories = Category::all();
        return view('admin.polls.create', compact('categories'));
    }

    // STORE - Simpan polling baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'choices' => 'required|array|min:2',
            'choices.*.text' => 'required|string|max:255',
            'choices.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024'
        ]);

        // Upload banner jika ada
        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('poll-banners', 'public');
        }

        // Buat polling
        // Buat polling
        $poll = Poll::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
'created_by' => Auth::id(),

            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'banner' => $bannerPath,
            'status' => 'active'
        ]);


        // Buat pilihan
        foreach ($request->choices as $choiceData) {
            $choiceImagePath = null;
            if (isset($choiceData['image']) && $choiceData['image']->isValid()) {
                $choiceImagePath = $choiceData['image']->store('choice-images', 'public');
            }

            PollChoice::create([
                'poll_id' => $poll->id,
                'choice_text' => $choiceData['text'],
                'image' => $choiceImagePath
            ]);
        }

        return redirect()->route('admin.polls.index')
            ->with('success', 'Polling berhasil dibuat!');
    }

    // SHOW - Detail polling
    public function show($id)
    {
        try {
            // Gunakan findOrFail untuk handling error
            $poll = Poll::with([
                'category',
                'creator',
                'votes',
                'choices' => function ($query) {
                    $query->withCount('votes');
                }
            ])->findOrFail($id);

            return view('admin.polls.show', compact('poll'));
        } catch (\Exception $e) {
            // Log error dan redirect back dengan pesan
            \Log::error('Error loading poll: ' . $e->getMessage());
            return redirect()->route('admin.polls.index')
                ->with('error', 'Gagal memuat detail voting: ' . $e->getMessage());
        }
    }


    // EDIT - Form edit polling
    public function edit(Poll $poll)
    {
        $categories = Category::all();
        $poll->load('choices');
        return view('admin.polls.edit', compact('poll', 'categories'));
    }

    // UPDATE - Update polling
    public function update(Request $request, Poll $poll)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive'
        ]);

        // Update banner jika ada
        if ($request->hasFile('banner')) {
            // Hapus banner lama jika ada
            if ($poll->banner) {
                Storage::disk('public')->delete($poll->banner);
            }
            $bannerPath = $request->file('banner')->store('poll-banners', 'public');
            $poll->banner = $bannerPath;
        }

        // Update data polling
        $poll->update([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
            'banner' => $poll->banner
        ]);

        return redirect()->route('admin.polls.index')
            ->with('success', 'Polling berhasil diupdate!');
    }

    // DESTROY - Hapus polling
    public function destroy(Poll $poll)
    {
        // Hapus banner jika ada
        if ($poll->banner) {
            Storage::disk('public')->delete($poll->banner);
        }

        $poll->delete();

        return redirect()->route('admin.polls.index')
            ->with('success', 'Polling berhasil dihapus!');
    }

    public function trash()
    {
        $polls = Poll::onlyTrashed()
            ->with(['category', 'creator'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('admin.polls.trash', compact('polls'));
    }

    // RESTORE - Kembalikan data
    public function restore($id)
    {
        $poll = Poll::onlyTrashed()->findOrFail($id);
        $poll->restore();

        return redirect()->route('admin.polls.trash')
            ->with('success', 'Polling berhasil dikembalikan!');
    }

    // FORCE DELETE - Hapus permanen
    public function forceDelete($id)
    {
        $poll = Poll::onlyTrashed()->findOrFail($id);

        // Hapus banner jika ada
        if ($poll->banner) {
            Storage::disk('public')->delete($poll->banner);
        }

        $poll->forceDelete();

        return redirect()->route('admin.polls.trash')
            ->with('success', 'Polling berhasil dihapus permanen!');
    }

    // EXPORT EXCEL
    public function exportExcel()
    {
        return Excel::download(new PollsExport, 'polls-' . date('Y-m-d-H-i') . '.xlsx');
    }

    // EXPORT CSV
    public function exportCsv()
    {
        return Excel::download(new PollsExport, 'polls-' . date('Y-m-d-H-i') . '.csv');
    }
}
