<?php

namespace App\Http\Controllers;

use App\Models\TimelineItem;

class AboutController extends Controller
{
    public function index()
    {
        return view('about.index', ['timeline' => TimelineItem::visible()->get()]);
    }
}
