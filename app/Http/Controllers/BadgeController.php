<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Badge;
use Illuminate\Support\Facades\Auth;

class BadgeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $allBadges = Badge::all();
        $userBadges = $user->badges()->get();
        
        return view('badges.index', compact('allBadges', 'userBadges', 'user'));
    }
}