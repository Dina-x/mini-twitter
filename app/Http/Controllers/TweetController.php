<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTweetRequest;
use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
function index()
{
    $tweets = Tweet::query()
        ->withCount('likes') // يضيف likes_count
        ->with('likes')      // مهم عشان نعرف من ضغط لايك
         ->where('parent_tweet_id', null)
        ->orderByDesc('created_at')
        ->limit(20)
        ->get();

    return view('index', compact('tweets'));
}


function view(Tweet $tweet)
{
    $tweet->load(['likes', 'likes.user', 'childTweets.likes', 'childTweets.likes.user'])
          ->loadCount(['likes', 'childTweets']);

    return view('tweet.view', compact('tweet'));
}



    function store(StoreTweetRequest $request)
    {
        $tweet = Auth::user()->tweets()->create($request->validated());
        if ($tweet->parentTweet()->exists()) {
            $tweet->baseTweet()->associate($tweet->parentTweet->baseTweet->id)->save();
        }else {
            $tweet->baseTweet()->associate($tweet)->save();
        }

        return redirect()->back();
    }



public function like($id)
{
    if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'يجب تسجيل الدخول أولاً');
    }

    $tweet = Tweet::findOrFail($id);

    $like = $tweet->likes()->where('user_id', auth()->id())->first();

    if ($like) {
        $like->delete();
    } else {
        $tweet->likes()->create([
            'user_id' => auth()->id(),
        ]);
    }

    return back();
}



}
