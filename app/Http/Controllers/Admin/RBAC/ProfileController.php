<?php

namespace App\Http\Controllers\Admin\RBAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __construct()
    {
        // Optional: Protect the entire controller with 'auth' middleware
        $this->middleware('can:edit-profile');
    }

    public function index()
    {
        $user = Auth::user();
        return view('admin.rbac.profile.index', compact('user'));
    }
}
