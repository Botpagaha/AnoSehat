<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Makanan;
use App\Models\Menu;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_makanan' => Makanan::count(),
            'total_menu'    => Menu::count(),
            'total_user'    => User::where('role', 'user')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
