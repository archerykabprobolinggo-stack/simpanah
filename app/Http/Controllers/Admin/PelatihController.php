<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PelatihController extends Controller
{
    public function index(Request $request)
    {
        $query = User::whereIn('role', ['coach', 'pelatih']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('license_level', 'like', "%{$search}%");
            });
        }

        $pelatih = $query->latest()->paginate(10);

        return view('admin.pelatih.index', compact('pelatih'));
    }

    public function create()
    {
        return view('admin.pelatih.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                    => 'required|string|max:255',
            'email'                   => 'required|string|email|max:255|unique:users,email',
            'username'                => 'required|string|max:50|unique:users,username',
            'pob'                     => 'nullable|string|max:100',
            'birth_date'              => 'nullable|date',
            'phone'                   => 'nullable|string|max:20',
            'license_level'           => 'required|string',
            'license_number'          => 'nullable|string|max:100',
            'coaching_specialization' => 'nullable|string|max:255',
            'status'                  => 'required|in:aktif,nonaktif',
            'doc_certificate'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'photo'                   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'                    => $request->name,
            'email'                   => strtolower(trim($request->email)),
            'username'                => strtolower(trim($request->username)),
            'password'                => Hash::make('arkabpro'),
            'role'                    => 'coach',
            'is_athlete'              => $request->has('is_athlete') ? 1 : 0,
            'pob'                     => $request->pob,
            'birth_date'              => $request->birth_date,
            'phone'                   => $request->phone,
            'address'                 => $request->address,
            'license_level'           => $request->license_level,
            'license_number'          => $request->license_number,
            'coaching_specialization' => $request->coaching_specialization,
            'status'                  => $request->status,
        ];

        if ($request->has('is_athlete') && $request->filled('division')) {
            $data['division'] = $request->division;
        }

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('pelatih/photos', 'public');
        }

        if ($request->hasFile('doc_certificate')) {
            $data['doc_certificate'] = $request->file('doc_certificate')->store('pelatih/certificates', 'public');
        }

        User::create($data);

        return redirect()->route('admin.pelatih.index')
            ->with('success', 'Pelatih berhasil ditambahkan. Username: ' . strtolower(trim($request->username)) . ' | Password: arkabpro');
    }

    public function show($id)
    {
        $pelatih = User::whereIn('role', ['coach', 'pelatih'])->findOrFail($id);

        return view('admin.pelatih.show', compact('pelatih'));
    }

    public function edit($id)
    {
        $pelatih = User::whereIn('role', ['coach', 'pelatih'])->findOrFail($id);

        return view('admin.pelatih.edit', compact('pelatih'));
    }

    public function update(Request $request, $id)
    {
        $pelatih = User::whereIn('role', ['coach', 'pelatih'])->findOrFail($id);

        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|string|email|max:255|unique:users,email,' . $id,
            'username'        => 'required|string|max:50|unique:users,username,' . $id,
            'pob'             => 'nullable|string|max:100',
            'birth_date'      => 'nullable|date',
            'license_level'   => 'required|string',
            'status'          => 'required|in:aktif,nonaktif',
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'doc_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'                    => $request->name,
            'email'                   => strtolower(trim($request->email)),
            'username'                => strtolower(trim($request->username)),
            'is_athlete'              => $request->has('is_athlete') ? 1 : 0,
            'pob'                     => $request->pob,
            'birth_date'              => $request->birth_date,
            'phone'                   => $request->phone,
            'address'                 => $request->address,
            'license_level'           => $request->license_level,
            'license_number'          => $request->license_number,
            'coaching_specialization' => $request->coaching_specialization,
            'status'                  => $request->status,
            'division'                => $request->has('is_athlete') ? $request->division : null,
        ];

        if ($request->hasFile('photo')) {
            if ($pelatih->photo && Storage::disk('public')->exists($pelatih->photo)) {
                Storage::disk('public')->delete($pelatih->photo);
            }
            $data['photo'] = $request->file('photo')->store('pelatih/photos', 'public');
        }

        if ($request->hasFile('doc_certificate')) {
            if ($pelatih->doc_certificate && Storage::disk('public')->exists($pelatih->doc_certificate)) {
                Storage::disk('public')->delete($pelatih->doc_certificate);
            }
            $data['doc_certificate'] = $request->file('doc_certificate')->store('pelatih/certificates', 'public');
        }

        $pelatih->update($data);

        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelatih = User::whereIn('role', ['coach', 'pelatih'])->findOrFail($id);

        if ($pelatih->photo && Storage::disk('public')->exists($pelatih->photo)) {
            Storage::disk('public')->delete($pelatih->photo);
        }
        if ($pelatih->doc_certificate && Storage::disk('public')->exists($pelatih->doc_certificate)) {
            Storage::disk('public')->delete($pelatih->doc_certificate);
        }

        $pelatih->delete();

        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil dihapus.');
    }
}