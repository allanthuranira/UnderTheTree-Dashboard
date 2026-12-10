<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;

class DashboardController extends Controller
{
    public function index()
    {
        $chapters = Chapter::ordered()->withCount(['cards', 'images', 'videos', 'stories'])->get();

        return view('admin.dashboard', compact('chapters'));
    }
}
