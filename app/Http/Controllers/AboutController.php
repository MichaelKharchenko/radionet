<?php

namespace App\Http\Controllers;

class AboutController extends Controller
{
    public function index()
    {
        return view('about', [
            'projectName' => 'RadioNet',
            'description' => 'Система обліку радіоелектронного обладнання',
            'version' => '1.0'
        ]);
    }
}