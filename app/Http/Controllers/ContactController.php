<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(ContactRequest $request)
    {
        $data = $request->validated();

        return redirect()
            ->route('contact.success')
            ->with('name', $data['name']);
    }

    public function success()
    {
        if (!session()->has('name')) {
            return redirect()->route('contact');
        }

        return view('success');
    }
}