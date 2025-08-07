<?php

namespace App\Http\Controllers\Anime;

use App\Http\Controllers\Controller;
use App\Models\Comment\Comment;
use App\Models\Episode\Episode;
use App\Models\Follow\Follow;
use App\Models\Show\Show;
use App\Models\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnimeController extends Controller
{
    public function animeDetails($id)
    {
        $followedShow = '';
        $show = Show::find($id);
        $random_shows = Show::all()->where('id','!=',$show->id)->take(5);
        $comments = Comment::select()->where('show_id',$show->id)->orderBy('id','DESC')->take(8)->get();
        if (isset(Auth::user()->id)) {
            $followedShow = Follow::where('user_id' , Auth::user()->id)->where('show_id' , $show->id)->count();
        }

        if (isset(Auth::user()->id)) {
            $validatedViews = View::where('show_id' , $show->id)->where('user_id' , Auth::user()->id)->count();
            if ($validatedViews == 0) {
                $views = View::create([
                    'show_id' => $show->id,
                    'user_id' => Auth::user()->id
                ]);
            }
        }
        $totalViews = View::where('show_id' , $show->id)->count();
        $totalComments = Comment::where('show_id' , $show->id)->count();
        return view('shows.anime-details', compact('show','random_shows','comments',
            'followedShow', 'totalViews','totalComments'));
    }

    public function insertComment(Request $request, $id)
    {
        $comment = Comment::create([
            'show_id' => $id,
            'user_name' => Auth::user()->name,
            'image' => Auth::user()->image,
            'comment' => $request->comment
        ]);
        return redirect()->back()->with(['message' => 'Comment added successfully!']);
    }

    public function follow(Request $request, $id)
    {
        Follow::create([
            'user_id' => Auth::user()->id,
            'show_id' => $id,
            'show_name' => $request->show_name,
            'show_image' => $request->show_image
        ]);
        return redirect()->back()->with(['follow' => 'Followed successfully!']);

    }

    public function animeWatching($show_id, $episode_id)
    {
        $show = Show::find($show_id);
        $episode = Episode::where('episode_name', $episode_id)->where('show_id' , $show_id)->first();
        $episodes = Episode::select()->where('show_id' , $show_id)->get();
        $comments = Comment::select()->where('show_id' , $show_id)->orderBy('id','DESC')->take(8)->get();
        return view('shows.anime-watching', compact('show', 'episode', 'episodes','comments'));
    }


    public function category($category_name)
    {
        $shows = Show::where('genre', $category_name)->get();
        $showsForYou = Show::select()->orderBy('name', 'ASC')->take(4)->get();
        return view('shows.category', compact('shows','category_name', 'showsForYou'));
    }

    public function searchShows(Request $request)
    {
        $show = $request->get('show');
        $searches = Show::where('name', 'LIKE', '%' . $show . '%')
            ->orWhere('genre', 'LIKE', '%'. $show. '%')->get();
        return \view('shows.search', compact('searches'));
    }
}
