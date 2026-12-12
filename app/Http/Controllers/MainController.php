<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;

class MainController extends Controller
{
    public function index(){
        return view('index');
    }

    public function package()
    {
        $packages = Package::where('status', 'available')->get();

        return view('package', compact('packages'));
    }
}
