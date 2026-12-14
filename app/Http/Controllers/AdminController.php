<?php

namespace App\Http\Controllers;

use App\Models\{AcceptanceCriterion, DefectType, Organization, Product, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function organizations(Request $r)
    {
        $q = Organization::withCount('users')->latest('id');
        if ($t = $r->q) {
            $q->where(fn($w) => $w->where('name', 'like', "%$t%")->orWhere('code', 'like', "%$t%"));
        }
        if ($r->industry) {
            $q->where('industry', $r->industry);
        }

        return view('admin.organizations', [
            'rows' => $q->get(),
            'industries' => Organization::distinct()->pluck('industry'),
            'f' => $r->only('q', 'industry'),
        ]);
    }

    public function users(Request $r)
    {
        $q = User::with('organization')->orderBy('organization_id')->orderBy('role');
        if ($t = $r->q) {
            $q->where(fn($w) => $w->where('name', 'like', "%$t%")->orWhere('email', 'like', "%$t%"));
        }

        return view('admin.users', [
            'rows' => $q->get(),
            'orgs' => Organization::orderBy('name')->get(),
            'f' => $r->only('q'),
        ]);
    }

    public function userStore(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,ow,qc,sv,mm',
            'organization_id' => 'nullable|exists:organizations,id',
            'password' => 'required|min:6',
        ]);

        if ($d['role'] !== 'admin' && empty($d['organization_id'])) {
            return back()->withErrors(['organization_id' => 'Non-admin users must belong to an organization.'])->withInput();
        }

        User::create([
            'name' => $d['name'],
            'email' => $d['email'],
            'role' => $d['role'],
            'organization_id' => $d['role'] === 'admin' ? null : $d['organization_id'],
            'is_active' => true,
            'password' => Hash::make($d['password']),
        ]);

        return back()->with('ok', 'User ' . $d['name'] . ' created.');
    }

    public function userToggle(User $user)
    {
        abort_if($user->id === auth()->id(), 422, 'Cannot deactivate your own account.');
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('ok', 'User status updated.');
    }

    public function masterData()
    {
        return view('admin.master', [
            'products' => Product::whereNull('organization_id')->orderBy('sku')->get(),
            'defectTypes' => DefectType::with('organization')->orderBy('name')->get(),
            'criteria' => AcceptanceCriterion::with('organization')->orderBy('organization_id')->get(),
        ]);
    }

    public function masterProductStore(Request $r)
    {
        $d = $r->validate([
            'sku' => 'required|string|max:30',
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:80',
            'unit_price' => 'required|numeric|min:0',
        ]);

        Product::create([
            'organization_id' => null,
            'sku' => strtoupper($d['sku']),
            'name' => $d['name'],
            'category' => $d['category'],
            'unit_price' => $d['unit_price'],
        ]);

        return back()->with('ok', 'Master product added.');
    }

    public function defectTypeStore(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:120',
            'default_severity' => 'required|in:Minor,Major',
        ]);

        DefectType::create([
            'organization_id' => null,
            'name' => $d['name'],
            'default_severity' => $d['default_severity'],
        ]);

        return back()->with('ok', 'Defect type added.');
    }
}
