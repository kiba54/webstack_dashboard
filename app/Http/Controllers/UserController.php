<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // Other methods...

    public function about()
    {
        return view('user.about');
    }


    public function contact()
{
    return view('user.contact');
}

public function digitalSkills()
{
    return view('user.digital-skills');
}


public function webDevelopment()
{
    return view('user.web-development');
}


public function coWorkingSpace()
{
    return view('user.co-working-space');
}


public function news()
{
    return view('user.news');
}

}