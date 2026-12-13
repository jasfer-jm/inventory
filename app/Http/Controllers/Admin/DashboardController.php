<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\User;
use App\Support\SecurityLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $file = SecurityLog::todayFile();
        $lines = is_file($file)
            ? array_slice(file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [], -50)
            : [];

        return view('admin.dashboard', [
            'userCount' => User::count(),
            'itemCount' => Item::count(),
            'users' => User::withCount('items')->orderBy('id')->get(),
            'logLines' => array_reverse($lines),
        ]);
    }
}
