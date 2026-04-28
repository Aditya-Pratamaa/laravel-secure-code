<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SecurityTestController extends Controller
{
    public function index()
    {
        return view('security-testing.index');
    }

    public function xssTest()
    {
        return view('security-testing.xss');
    }

    public function csrfTest()
    {
        return view('security-testing.csrf');
    }

    public function csrfTestPost(Request $request)
    {
        // Just redirect back with input to simulate POST handling
        return redirect()->back()->withInput();
    }

    public function headersTest()
    {
        return view('security-testing.headers');
    }

    public function auditChecklist()
    {
        return view('security-testing.audit');
    }
}
