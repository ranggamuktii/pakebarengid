<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminSecretController extends Controller
{
    public function show(Request $request)
    {
        // Show a simple token input form. The middleware will store intended URL.
        return view('admin.secret');
    }

    public function store(Request $request)
    {
        $requiredToken = env('ADMIN_ACCESS_TOKEN');

        // If no token is configured, just mark as ok and redirect back
        if (! $requiredToken) {
            $request->session()->put('admin_secret_ok', true);

            return redirect()->to($request->session()->pull('admin_intended_url', url('/')));
        }

        $request->validate([
            'admin_token' => 'required|string',
        ]);

        if ($request->input('admin_token') === $requiredToken) {
            $request->session()->put('admin_secret_ok', true);

            return redirect()->to($request->session()->pull('admin_intended_url', url('/')));
        }

        return back()->withErrors(['admin_token' => 'Invalid token provided.']);
    }
}
