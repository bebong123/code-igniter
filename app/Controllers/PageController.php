<?php

namespace App\Controllers;

class PageController extends BaseController
{
    // The router is looking for this exact name
    public function showPage()
    {
        return view('page');
    }
}