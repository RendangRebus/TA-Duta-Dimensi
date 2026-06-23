<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Process Material page
     */
    public function processMaterial()
    {
        return view('process-material');
    }

    /**
     * Form List page
     */
    public function formList()
    {
        return view('form-list');
    }

    /**
     * Roles page
     */
    public function roles()
    {
        return view('roles');
    }

    /**
     * Settings page
     */
    public function settings()
    {
        return view('settings');
    }
}
