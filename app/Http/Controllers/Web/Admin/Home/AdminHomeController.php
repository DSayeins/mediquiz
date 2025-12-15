<?php

namespace App\Http\Controllers\Web\Admin\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminHomeController extends Controller
{
    public function __invoke(Request $request)
    {
        return view('admin.home.index');
    }
}
