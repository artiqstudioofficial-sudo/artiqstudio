<?php

namespace App\Controllers\Service;

use App\Controllers\Base\BaseController;

class Service extends BaseController
{
    
    public function services()
    {
        return view('service/services');
    }
    
    public function webandapps() 
    {
        return view('service/webandapps');
    }
    
     public function mobileapps() 
    {
        return view('service/mobileapps');
    }
    
    public function socialmediamanajemen() 
    {
        return view('service/socialmediamanajemen');
    }
    
    public function digitalads() 
    {
        return view('service/digitalads');
    }
    
    public function kontenkreator() 
    {
        return view('service/kontenkreator');
    }
    
    public function brand() 
    {
        return view('service/brand');
    }
    
    public function influencer() 
    {
        return view('service/influencer');
    }
    
    public function fotoproduk() 
    {
        return view('service/fotoproduk');
    }
    
    public function uiux() 
    {
        return view('service/uiux');
    }
    
    public function chatbot() 
    {
        return view('service/chatbot');
    }
    
    public function produkdigital() 
    {
        return view('service/produkdigital');
    }
    
    public function blog() 
    {
        return view('service/blog');
    }
    
    public function faq() 
    {
        return view('service/faq');
    }

}