<?php

namespace App\Http\Controllers\Error;

use App\Http\Controllers\Controller;
use App\Models\rc;
use Illuminate\Http\Request;

class Error extends Controller
{
    public function Error_404()
    {
        return view('layouts.error.navigation.404');
    }

    public function Error_403()
    {
        return view('layouts.error.navigation.403');
    }

     public function Error_503()
    {
        return view('layouts.error.navigation.503');
    }
    public function Error_401()
    {
        return view('layouts.error.navigation.401');
    }
}
