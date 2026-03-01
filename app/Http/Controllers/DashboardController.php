<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $links = ShortLink::withClickStats()->latest()->get();

        return view('shortlinks.dashboard', compact('links'));
    }
}
