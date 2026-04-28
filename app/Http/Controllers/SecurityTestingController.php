<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class SecurityTestingController extends Controller
{
    /**
     * Dashboard / index for security testing tools.
     */
    public function index(): View
    {
        return view('security-testing.index');
    }

    /**
     * XSS test page placeholder.
     */
    public function xss(): View
    {
        return view('security-testing.xss');
    }

    /**
     * CSRF test page placeholder.
     */
    public function csrf(): View
    {
        return view('security-testing.csrf');
    }

    /**
     * Headers test page placeholder.
     */
    public function headers(): View
    {
        return view('security-testing.headers');
    }

    /**
     * Audit checklist placeholder.
     */
    public function audit(): View
    {
        return view('security-testing.audit');
    }
}
