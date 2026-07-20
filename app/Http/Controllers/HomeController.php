<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $demoUser = User::where('email', env('DEMO_EMAIL'))
            ->first();

        $demoCache = $demoUser?->geocaches()->oldest()->first();

        return view('home', [
            'demoCache' => $demoCache,
        ]);
    }
}
