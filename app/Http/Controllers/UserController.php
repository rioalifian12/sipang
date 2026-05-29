<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = User::latest();

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('nip', 'LIKE', '%' . $search . '%')
                    ->orWhere('role', 'LIKE', '%' . $search . '%');
            });
        }

        $users = $query->paginate(10)->withQueryString();

        return view('dashboard.user.index', [
            'title' => 'User',
            'search' => $search,
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.user.create', [
            'title' => 'Tambah User',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|min:2|max:255',
            'nip' => 'required|unique:users|digits:9',
            'email' => 'required|unique:users|email',
            'password' => 'required|min:5|max:255',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);

        User::create($validatedData);

        return redirect('/dashboard/users')->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('dashboard.user.edit', [
            'title' => 'Edit User',
            'user' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'name' => 'required|min:2|max:255',
            'nip' => [
                'required',
                'digits:9',
                Rule::unique('users', 'nip')->ignore($user->id)
            ],
            'email' => [
                'required',
                'email:dns',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'password' => 'nullable|min:5|max:255',
            'role' => 'required|in:admin,user',
        ]);

        if ($request->filled('password')) {
            $validatedData['password']->Hash::make($request->password);
        } else {
            unset($validatedData['password']);
        }

        $user->update($validatedData);

        return redirect('/dashboard/users')->with('success', 'User berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->destroy($user->id);

        return redirect('/dashboard/users')->with('success', 'User berhasil dihapus!');
    }

    public function settings()
    {
        $user = auth()->user();

        return view('dashboard.settings.index', [
            'title' => 'Profile',
            'user' => $user
        ]);
    }

    public function updateSetting(Request $request)
    {
        $user = auth()->user();

        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|min:5',
        ]);

        if ($request->filled('password')) {
            $validatedData['password'] = Hash::make($request->password);
        } else {
            unset($validatedData['password']);
        }

        $user->update($validatedData);

        return redirect('/dashboard/settings')->with('success', 'Profil Anda berhasil diperbarui!');
    }

    public function export()
    {
        return Excel::download(new UserExport, 'users-' . now()->format('Ymd') . '.xlsx');
    }
}
