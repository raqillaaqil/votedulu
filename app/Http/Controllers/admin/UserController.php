<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    {
        // GANTI get() MENJADI paginate()
        $users = User::withCount(['votes'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(10); // 10 users per page
        
        return view('admin.user-management.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);

        // Create user
        User::create($validated);

        return redirect()->route('admin.user-management')
            ->with('success', 'User berhasil dibuat');
    }

    public function edit(User $user)
    {
        return view('admin.user-management.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        // Update user
        $user->update($validated);

        return redirect()->route('admin.user-management')
            ->with('success', 'User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.user-management')
            ->with('success', 'User berhasil dihapus');
    }

    public function toggleStatus(User $user)
    {
        $user->update([
            'is_active' => !$user->is_active
        ]);

        return redirect()->back()
            ->with('success', 'Status user berhasil diubah');
    }

    // Trash - Tampilan data terhapus
public function trash()
{
    $users = User::onlyTrashed()
                ->withCount(['votes'])
                ->orderBy('deleted_at', 'desc')
                ->paginate(10);
    
    return view('admin.users.trash', compact('users'));
}

// Restore - Kembalikan data
public function restore($id)
{
    $user = User::onlyTrashed()->findOrFail($id);
    $user->restore();

    return redirect()->route('admin.users.trash')
        ->with('success', 'User berhasil dikembalikan!');
}

// Force Delete - Hapus permanen
public function forceDelete($id)
{
    $user = User::onlyTrashed()->findOrFail($id);
    $user->forceDelete();

    return redirect()->route('admin.users.trash')
        ->with('success', 'User berhasil dihapus permanen!');
}

public function exportExcel()
{
    return Excel::download(new UsersExport, 'users-' . date('Y-m-d') . '.xlsx');
}

public function exportCsv()
{
    return Excel::download(new UsersExport, 'users-' . date('Y-m-d') . '.csv');
}
}