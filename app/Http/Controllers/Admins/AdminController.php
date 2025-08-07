<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Models\Admin\Admin;
use App\Models\Category\Category;
use App\Models\Episode\Episode;
use App\Models\Show\Show;
use Faker\Core\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function viewLogin()
    {
        return view('admin.login');
    }

    public function checkLogin(Request $request)
    {
        $remember_me = $request->has('remember_me') ? true : false;

        if (auth()->guard('admin')->attempt(['email' => $request->input("email"), 'password' => $request->input("password")], $remember_me)) {

            return redirect() -> route('admin.dashboard');
        }
        return redirect()->back()->with(['error' => 'error logging in']);
    }

    public function index()
    {
        $shows = Show::all()->count();
        $episodes = Episode::all()->count();
        $admins = Admin::all()->count();
        $categories = Category::all()->count();
        return view('admin.index', compact(['shows', 'episodes', 'admins', 'categories']));
    }

    public function allAdmins()
    {
        $admins = Admin::all();
        return view('admin.allAdmins', compact(['admins']));

    }

    public function createAdmin()
    {
        return view('admin.create-admin');
    }

    public function addAdmin(Request $request)
    {
        $storeAdmin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        if ($storeAdmin) {
            return redirect()->route('admin.all')->with(['success' => 'Admin added successfully']);
        }
    }

    public function allShows()
    {
        $allShows = Show::all();
        return view('admin.all-shows',compact(['allShows']));
    }

    public function createShow()
    {
        $categories = Category::all();
        return view('admin.create-show', compact(['categories']));
    }

    public function storeShow(Request $request)
    {
        $request->validate([
            'name' => 'required | max:40',
            'image' => 'required | mimes:jpeg,jpg,png',
            'description' => 'required ',
            'date_aired' => 'required | max:40',
            'type' => 'required',
            'studios' => 'required | max:40',
            'status' => 'required | max:40',
            'genre' => 'required | max:40',
            'duration' => 'required | max:40',
            'quality' => 'required | max:40',
        ]);
        $destinationPath = 'assets/img/';
        $myimage = $request->image->getClientOriginalName().date('s');
        $request->image->move(public_path($destinationPath), $myimage);
        $storedShow = Show::create([
            'name' => $request->name,
           'image' => $myimage,
            'description' => $request->description,
            'date_aired' =>$request->date_aired,
            'type' => $request->type,
            'studios' => $request->studios,
            'status' => $request->status,
            'genre' => $request->genre,
            'duration' => $request->duration,
            'quality' => $request->quality
        ]);
        if ($storedShow) {
            return redirect()->route('admin.all.shows')->with(['success' => 'Show added successfully']);
        }
    }


    public function deleteShow($id)
    {
        $show = Show::find($id);
        if(\Illuminate\Support\Facades\File::exists(public_path('assets/img/' . $show->image))){
            \Illuminate\Support\Facades\File::delete(public_path('assets/img/' . $show->image));
        }else{
            //dd('File does not exists.');
        }
        $show->delete();
        if ($show) {
            return redirect()->route('admin.all.shows')->with(['success' => 'Show added successfully']);
        }
    }

    public function allGenres()
    {
        $genres = Category::all();
        return view('admin.allGenre', compact(['genres']));
    }

    public function deleteGenre($id)
    {
        $cat = Category::find($id);
        $cat->delete();
        if ($cat) {
            return redirect()->route('admin.all.genre')->with(['success' => 'Show Deleted successfully']);
        }

    }

    public function createGenre()
    {
        return view('admin.createGenre');
    }

    public function storeGenre(Request $request){
        $request->validate([
            'name' => 'required | max:40',
        ]);
        $cat = Category::create([
            'name' => $request->name
        ]);
        if ($cat) {
            return redirect()->route('admin.all.genre')->with(['success' => 'Show Deleted successfully']);
        }
    }

    public function allEpisodes()
    {
        $episodes = Episode::all();
        return view('admin.allEpisodes', compact(['episodes']));
    }

    public function createEpisode()
    {
        $shows = Show::all();
        return view('admin.createEpisode', compact(['shows']));
    }
    public function storeEpisode(Request $request)
    {

//        dd($request->all());
        $request->validate([
            'episode_name' => 'required|max:40',
            'thumbnail' => 'required',
            'video' => 'required',
            'show_id' => 'required|max:40',
        ]);


//        $destinationPath = 'assets/img/';
//        $myimage = uniqid() . '_' . $request->thumbnail->getClientOriginalName();
//        $request->thumbnail->move(public_path($destinationPath), $myimage);
//
//        $destinationPathVideo = 'assets/videos/';
//        $myVideo = uniqid() . '_' . $request->video->getClientOriginalName();
//        $path = $request->video->move(public_path($destinationPathVideo), $myVideo);
//

        $storedShow = Episode::create([
            'episode_name' => $request->episode_name,
            'thumbnail' => '',
            'video' => '',
            'show_id' =>$request->show_id,

        ]);
        if ($request->file('thumbnail') != null){
            $storedShow->update([
                'thumbnail' => $request->file('thumbnail')->store('thumbnails','public')
            ]);
        }
        if ($request->file('video') != null){
            $storedShow->update([
                'video' => $request->file('video')->store('videos','public')
            ]);
        }

        if ($storedShow) {
            return redirect()->route('admin.all.episodes')->with(['success' => 'Show added successfully']);
        }
    }

    public function deleteEpisode($id)
    {
        $episode = Episode::find($id);
        if(\Illuminate\Support\Facades\File::exists(public_path('storage/' . $episode->thumbnail))){
            \Illuminate\Support\Facades\File::delete(public_path('storage/' . $episode->thumbnail));
        }
        if(\Illuminate\Support\Facades\File::exists(public_path('storage/' . $episode->video))){
            \Illuminate\Support\Facades\File::delete(public_path('storage/' . $episode->video));
        }
        $episode->delete();
        if ($episode) {
            return redirect()->route('admin.all.episodes')->with(['success' => 'Episode Deleted successfully']);
        }

    }


}
