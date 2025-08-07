<?php

namespace App\Http\Controllers;

use App\Models\Show\Show;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
//    public function __construct()
//    {
//        $this->middleware('auth');
//    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $shows = Show::select()->orderBy('id','DESC')->take(4)->get();
        $trending_shows = Show::select()->orderBy('name','DESC')->take(6)->get();
        $adventure_shows = Show::select()->orderBy('id','DESC')->where('genre','adventure')->take(6)->get();
        $recent_shows = Show::select()->orderBy('id','DESC')->take(6)->get();
        $live_shows = Show::select()->orderBy('id','DESC')->where('genre','adventure')->take(6)->get();
        //genre should be changed to action
        $foryous = Show::select()->orderBy('name','ASC')->take(4)->get();

        return view('home',compact('shows', 'trending_shows', 'adventure_shows','recent_shows',
        'live_shows','foryous',));
    }
}
