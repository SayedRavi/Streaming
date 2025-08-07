<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Follow\Follow;
use App\Models\Show\Show;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    public function followedShows()
    {
        $followedShows = Follow::select()->orderBy('id', 'desc')->where('user_id', Auth::user()->id)->get();
        return view('users.followedShows', compact('followedShows'));
    }
}
