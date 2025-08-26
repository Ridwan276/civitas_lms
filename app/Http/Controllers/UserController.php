<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // Tampilkan daftar mahasiswa
    public function index(Request $request)
    {
        $role = $request->query('role', 'mahasiswa'); // default mahasiswa
        $users = User::where('role', $role)->get();
        return view('users.index', compact('users', 'role'));
    }

    // Form tambah mahasiswa
    public function create()
    {
        return view('users.create');
    }

    // Simpan mahasiswa baru
    public function store(Request $request)
    {
        $role = $request->input('role', $request->query('role', 'mahasiswa'));

        $rules = [
            'name' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        if ($role === 'dosen') {
            $rules['nip'] = 'required|unique:users';
        } else {
            $rules['nim'] = 'required|unique:users';
        }

        $request->validate($rules);

        $data = $request->all();
        $data['role'] = $role;

        // Generate username, email, password default
        if ($role === 'dosen') {
            $data['username'] = 'dosen_' . strtolower(preg_replace('/\s+/', '', $data['name'])) . rand(100,999);
            $data['email'] = $data['username'] . '@demo.com';
            $data['password'] = Hash::make('dosen12345');
            $data['nim'] = null;
        } else {
            $data['username'] = 'mhs_' . strtolower(preg_replace('/\s+/', '', $data['name'])) . rand(100,999);
            $data['email'] = $data['username'] . '@demo.com';
            $data['password'] = Hash::make('mahasiswa12345');
            $data['nip'] = null;
        }

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('profile_photos', 'public');
        }

        User::create($data);

        return redirect()->route('users.index', ['role' => $role])->with('success', ucfirst($role) . ' berhasil ditambahkan!');
    }

    // Form edit mahasiswa
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Update mahasiswa
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nim' => 'required|unique:users,nim,' . $user->id,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $data = $request->all();
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('profile_photos', 'public');
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
        }
        $user->update($data);
        return redirect()->route('users.index')->with('success', 'Mahasiswa berhasil diupdate!');
    }

    // Hapus mahasiswa
    public function destroy(User $user)
    {
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Mahasiswa berhasil dihapus!');
    }
} 