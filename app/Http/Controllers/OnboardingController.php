<?php

namespace App\Http\Controllers;

use App\Models\{Product, Umkm, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash};

class OnboardingController extends Controller
{
    public function daftarForm()
    {
        return view('auth.register');
    }

    public function daftar(Request $r)
    {
        $d = $r->validate([
            'umkm_name' => 'required|string|max:150',
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ], [
            'email.unique' => 'Email sudah digunakan',
        ]);

        $user = DB::transaction(function () use ($d) {
            $umkm = Umkm::create([
                'name' => $d['umkm_name'],
                'limit_incoming' => 4.00,
                'limit_inprocess' => 3.00,
                'limit_final' => 2.00,
            ]);

            return User::create([
                'name' => $d['name'],
                'email' => $d['email'],
                'password' => Hash::make($d['password']),
                'role' => 'ow',
                'umkm_id' => $umkm->id,
                'is_active' => true,
            ]);
        });

        Auth::login($user);

        return redirect()->route('profil')->with('ok', 'Pendaftaran berhasil! Silakan lengkapi profil UMKM Anda.');
    }

    public function profil()
    {
        $umkm = Umkm::findOrFail(auth()->user()->umkm_id);
        return view('profil', ['umkm' => $umkm]);
    }

    public function profilUpdate(Request $r)
    {
        $umkm = Umkm::findOrFail(auth()->user()->umkm_id);
        $d = $r->validate([
            'name' => 'required|string|max:150',
            'industry' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:30',
            'limit_incoming' => 'required|numeric|min:0|max:100',
            'limit_inprocess' => 'required|numeric|min:0|max:100',
            'limit_final' => 'required|numeric|min:0|max:100',
        ]);

        $umkm->update($d);

        return back()->with('ok', 'Profil UMKM berhasil diperbarui.');
    }

    public function produk()
    {
        return view('produk', ['rows' => Product::orderBy('id')->get()]);
    }

    public function produkStore(Request $r)
    {
        $d = $r->validate([
            'sku' => 'required|max:20',
            'name' => 'required|max:100',
            'unit_price' => 'required|numeric|min:1',
        ]);

        $p = Product::create(['sku' => strtoupper($d['sku'])] + $d);

        return back()->with('ok', 'Produk ' . $p->sku . ' berhasil disimpan.');
    }

    public function tim()
    {
        $rows = User::where('umkm_id', auth()->user()->umkm_id)
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('tim', ['rows' => $rows]);
    }

    public function timStore(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:qc,sv,mm',
            'password' => 'nullable|min:6',
        ], [
            'email.unique' => 'Email sudah digunakan',
        ]);

        $plainPassword = $d['password'] ?: 'Pass1234';

        User::create([
            'name' => $d['name'],
            'email' => $d['email'],
            'password' => Hash::make($plainPassword),
            'role' => $d['role'],
            'umkm_id' => auth()->user()->umkm_id,
            'is_active' => true,
        ]);

        return back()->with('ok', 'Anggota tim ' . $d['name'] . ' berhasil ditambahkan (password awal: ' . $plainPassword . ').');
    }

    public function timToggle(User $user)
    {
        abort_unless($user->umkm_id === auth()->user()->umkm_id, 404);
        abort_if($user->id === auth()->id(), 422, 'Tidak dapat menonaktifkan akun sendiri.');

        $user->update(['is_active' => !$user->is_active]);

        return back()->with('ok', 'Status akun ' . $user->name . ' diperbarui.');
    }
}
