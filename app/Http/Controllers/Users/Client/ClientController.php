<?php

namespace App\Http\Controllers\Users\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(){
        return view("client.navigations.dashboard");
    }

    public function events(){
        return view("client.navigations.events");
    }
    public function dailyrecord(){
        return view("client.navigations.daily_record");
    }
}
