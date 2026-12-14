<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function toggle(User $user)
    {
        abort_if($user->id === auth()->id(), 422, 'Tidak dapat menonaktifkan akun sendiri.');
        $user->update(['is_active' => !$user->is_active]);

        return back()->with('ok', 'Status akun ' . $user->name . ' diperbarui.');
    }
}
