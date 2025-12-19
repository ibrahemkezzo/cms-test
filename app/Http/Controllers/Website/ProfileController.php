<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function info()
    {
            $user = Auth::user()->load('articles');
           $articles = $user->articles;

        return view('website.profile.taps.info',compact('user','articles'));
    }
    public function setting()
    {
            $user = Auth::user()->load('articles');
           $articles = $user->articles;

        return view('website.profile.taps.setting',compact('user','articles'));
    }


}
