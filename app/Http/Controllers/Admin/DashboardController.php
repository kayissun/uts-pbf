<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Resident;
use App\Models\User;
use App\Models\Letter;
use App\Models\LetterTemplate;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'residents' => Resident::count(),
            'letters' => Letter::count(),
            'pending' => Letter::where('status', 'pending')->count(),
            'completed' => Letter::where('status', 'completed')->count(),
            'users' => User::count(),
            'templates' => LetterTemplate::count(),
        ];
        $recent = Letter::with(['resident', 'letterTemplate'])->latest()->limit(8)->get();
        $chart = Letter::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        return view('admin.dashboard', compact('stats', 'recent', 'chart'));
    }
}
