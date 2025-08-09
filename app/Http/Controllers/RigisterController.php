<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RigisterController extends Controller
{

    function create()
    {
        return view('register.create');
    }

    function store(RegisterRequest $request)
    {

        $user = User::create($request->validated());
        $uploadedFile = $request->file('avatar');
        $filename = $user->id . '.' . $uploadedFile->getClientOriginalExtension();

        $path = Storage::disk('public')->putFileAs(
            'avatars',
            $uploadedFile,
            $filename
        );

        $user->avatar = $path;
        $user->save();

        Auth::login($user, true);
        return redirect()->route('home');
    }
}
