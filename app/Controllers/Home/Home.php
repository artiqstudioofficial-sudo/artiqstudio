<?php

namespace App\Controllers\Home;

use App\Controllers\Base\BaseController;

class Home extends BaseController
{
    
    public function home()
    {
        return view('home/home');
    }
    
    public function contact()
    {
        return view('home/contact');
    }
    
    public function about()
    {
        return view('home/about');
    }

}