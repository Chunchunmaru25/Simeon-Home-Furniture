<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ModelController extends Controller
{
    public function view()
    {
        return view('users_customers.navigations.model-view');
    }
}
