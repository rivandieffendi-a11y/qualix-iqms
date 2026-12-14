<?php
namespace App\Http\Controllers;
use App\Models\{User,Umkm};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash,Schema};
class AdminUserController extends Controller {
 public function index() { return view('admin.users', ['rows' => User::orderBy('umkm_id')->orderBy('role')->get(), 'umkms' => Umkm::orderBy('name')->get()]); }
 public function store(Request $r) {
  $has = Schema::hasColumn('users', 'username');
  $d = $r->validate(['name' => 'required|max:100', 'email' => 'required|email|unique:users,email', 'username' => $has ? 'required|alpha_dash|max:40|unique:users,username' : 'nullable', 'role' => 'required|in:admin,ow,qc,sv,mm', 'umkm_id' => 'nullable|exists:umkms,id', 'password' => 'required|min:8']);
  if ($d['role'] !== 'admin' && empty($d['umkm_id'])) return back()->withErrors(['umkm_id' => 'Akun selain Admin wajib dipilihkan UMKM.'])->withInput();
  $row = ['name' => $d['name'], 'email' => $d['email'], 'password' => Hash::make($d['password']), 'role' => $d['role'], 'is_active' => 1, 'umkm_id' => $d['role'] === 'admin' ? null : $d['umkm_id']]; if ($has) $row['username'] = $d['username'];
  (new User)->forceFill($row)->save(); return back()->with('ok', 'Akun '.$d['name'].' dibuat.');
 }
 public function setUmkm(Request $r, User $user) {
  $d = $r->validate(['umkm_id' => 'required|exists:umkms,id']); abort_if($user->role === 'admin', 422);
  $user->forceFill(['umkm_id' => $d['umkm_id']])->save(); return back()->with('ok', 'UMKM akun '.$user->name.' diperbarui.');
 }
}
