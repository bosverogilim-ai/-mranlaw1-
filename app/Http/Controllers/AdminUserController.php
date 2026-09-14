<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $users = User::query()
            ->with(['lawyerProfile', 'clientProfile'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('admin.users', compact('users'));
    }
}
