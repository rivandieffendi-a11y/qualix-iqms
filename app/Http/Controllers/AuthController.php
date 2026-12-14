<?php

namespace App\Http\Controllers;

use App\Models\{AcceptanceCriterion, DefectType, Organization, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash};

class AuthController extends Controller
{
    public function form()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $cred = $r->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($cred, $r->boolean('remember'))) {
            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been deactivated. Contact your administrator.'])->onlyInput('email');
            }
            $r->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $r)
    {
        $d = $r->validate([
            'organization_name' => 'required|string|max:150',
            'industry' => 'required|string|max:100',
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = DB::transaction(function () use ($d) {
            $words = preg_split('/\s+/', trim($d['organization_name']));
            $mono = strtoupper(substr($words[0] ?? 'Q', 0, 1) . substr($words[1] ?? ($words[0] ?? 'X'), 0, 1));
            $code = 'ORG-' . str_pad(Organization::withTrashed()->count() + 148, 4, '0', STR_PAD_LEFT);

            $org = Organization::create([
                'code' => $code,
                'name' => $d['organization_name'],
                'monogram' => $mono,
                'industry' => $d['industry'],
                'status' => 'Active',
                'limit_incoming' => 3.00,
                'limit_inprocess' => 2.50,
                'limit_final' => 1.00,
            ]);

            AcceptanceCriterion::create(['organization_id' => $org->id, 'stage' => 'incoming', 'max_defect_rate' => 3.00]);
            AcceptanceCriterion::create(['organization_id' => $org->id, 'stage' => 'in-process', 'max_defect_rate' => 2.50]);
            AcceptanceCriterion::create(['organization_id' => $org->id, 'stage' => 'final', 'max_defect_rate' => 1.00]);

            $defaultDefects = [
                ['Jahitan Loncat (Skip Stitch)', 'Major'],
                ['Noda Minyak Mesin', 'Minor'],
                ['Ukuran Melenceng (Out of Spec)', 'Major'],
                ['Kancing / Resleting Rusak', 'Minor'],
                ['Serat Kain Cacat', 'Major'],
            ];
            foreach ($defaultDefects as [$defectName, $severity]) {
                DefectType::create([
                    'organization_id' => $org->id,
                    'name' => $defectName,
                    'default_severity' => $severity,
                ]);
            }

            return User::create([
                'organization_id' => $org->id,
                'name' => $d['name'],
                'email' => $d['email'],
                'role' => 'ow',
                'is_active' => true,
                'password' => Hash::make($d['password']),
            ]);
        });

        Auth::login($user);

        return redirect()->route('dashboard')->with('ok', 'Workspace created successfully.');
    }

    public function switchAccount(Request $r)
    {
        $current = Auth::user();
        abort_unless(in_array($current->role, ['admin', 'ow'], true), 403, 'Only Platform Admin or SME Owner can switch accounts.');

        $r->validate(['user_id' => 'required|exists:users,id']);
        $target = User::findOrFail($r->user_id);
        abort_unless($target->is_active, 422, 'Cannot switch to an inactive account.');

        if ($current->role === 'ow') {
            abort_unless(
                $target->organization_id === $current->organization_id && $target->role !== 'admin',
                403,
                'Tenant isolation: you can only switch to users inside your own organization.'
            );
        }

        Auth::login($target);
        $r->session()->regenerate();

        return redirect()->route('dashboard')->with('ok', 'Switched session to ' . $target->name . ' (' . $target->role_label . ').');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }
}
