<?php

namespace App\Http\Controllers;

use App\Models\{AcceptanceCriterion, Organization, Product, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function team()
    {
        $rows = User::where('organization_id', auth()->user()->organization_id)
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('settings.team', ['rows' => $rows]);
    }

    public function teamStore(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:qc,sv,mm',
            'password' => 'nullable|min:6',
        ]);

        User::create([
            'organization_id' => auth()->user()->organization_id,
            'name' => $d['name'],
            'email' => $d['email'],
            'role' => $d['role'],
            'is_active' => true,
            'password' => Hash::make(($d['password'] ?? null) ?: 'Pass1234'),
        ]);

        return back()->with('ok', 'Team member ' . $d['name'] . ' added.');
    }

    public function teamToggle(User $user)
    {
        abort_unless($user->organization_id === auth()->user()->organization_id, 404);
        abort_if($user->id === auth()->id(), 422, 'Cannot deactivate your own account.');

        $user->update(['is_active' => !$user->is_active]);

        return back()->with('ok', $user->name . ' status updated.');
    }

    public function index(Request $r)
    {
        $org = Organization::findOrFail(auth()->user()->organization_id);
        return view('settings.index', [
            'org' => $org,
            'products' => Product::orderBy('sku')->get(),
            'tab' => $r->get('tab', 'profile'),
        ]);
    }

    public function updateProfile(Request $r)
    {
        $org = Organization::findOrFail(auth()->user()->organization_id);
        $d = $r->validate([
            'name' => 'required|string|max:150',
            'industry' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'limit_incoming' => 'required|numeric|min:0|max:100',
            'limit_inprocess' => 'required|numeric|min:0|max:100',
            'limit_final' => 'required|numeric|min:0|max:100',
        ]);

        $org->update($d);

        foreach (['incoming' => $d['limit_incoming'], 'in-process' => $d['limit_inprocess'], 'final' => $d['limit_final']] as $st => $val) {
            AcceptanceCriterion::updateOrCreate(
                ['organization_id' => $org->id, 'stage' => $st],
                ['max_defect_rate' => $val]
            );
        }

        return back()->with('ok', 'Workspace profile & acceptance thresholds saved.');
    }

    public function productStore(Request $r)
    {
        $d = $r->validate([
            'sku' => 'required|string|max:30',
            'name' => 'required|string|max:150',
            'category' => 'nullable|string|max:80',
            'unit_price' => 'required|numeric|min:0',
        ]);

        Product::create([
            'organization_id' => auth()->user()->organization_id,
            'sku' => strtoupper(trim($d['sku'])),
            'name' => trim($d['name']),
            'category' => trim((string) ($d['category'] ?? '')) ?: 'Garments',
            'unit_price' => $d['unit_price'],
        ]);

        return redirect()->route('settings.index', ['tab' => 'catalog'])->with('ok', 'Product added to catalog.');
    }
}
