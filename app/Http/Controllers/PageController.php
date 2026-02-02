<?php

namespace App\Http\Controllers;

use App\Models\AboutHighlight;
use App\Models\AboutSection;
use App\Models\Client;
use App\Models\CtaSection;
use App\Models\FooterInfo;
use App\Models\HeroSection;
use App\Models\Location;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $hero = HeroSection::first();
        $about = AboutSection::first();
        $highlights = AboutHighlight::orderBy('sort_order')->get();
        $services = Service::orderBy('sort_order')->get(); // Using standard orderBy if SortableTrait scopes aren't auto-magical enough or to be explicit
        $portfolios = Portfolio::orderBy('sort_order')->with('images')->get();
        $clients = Client::orderBy('sort_order')->get();
        $locations = Location::orderBy('sort_order')->get();
        $cta = CtaSection::first();
        $footer = FooterInfo::first();
        $settings = SiteSetting::pluck('value', 'key')->toArray();

        return view('welcome', compact(
            'hero', 
            'about', 
            'highlights', 
            'services', 
            'portfolios', 
            'clients', 
            'locations', 
            'cta', 
            'footer',
            'settings'
        ));
    }
}
