<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $services = Service::active()->orderBy('id')->get();

        return view('public.home', compact('services'));
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function services(): View
    {
        $services = Service::active()->orderBy('id')->get();

        return view('public.services', compact('services'));
    }
}
