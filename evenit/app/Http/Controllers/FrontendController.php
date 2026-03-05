<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\AboutSlider;
use App\Models\Banner;
use App\Models\FooterBottom;
use App\Models\Header;
use App\Models\Hero;
use App\Models\Onhover;
use App\Models\Service;
use App\Models\ServiceFaq;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $footerBottomData = FooterBottom::first();
        $header = Header::find(1); // Assuming Header ID is 1
        $sliderData = Hero::where('status', 1)->latest()->get();
        $onhoverData = Onhover::where('status', 1)->latest()->limit(3)->get();
        $aboutData = About::first();
        $aboutAll = AboutSlider::where('status', 1)->latest()->get();
        $sliders = Banner::where('status', 1)->latest()->get();
        $services = Service::where('status', 1)->latest()->get();

        return view('frontend.index', compact(
            'footerBottomData',
            'header',
            'sliderData',
            'onhoverData',
            'aboutData',
            'sliders',
            'services',
            'aboutAll'
            ));
    }

    public function aboutUs()
    {

        $aboutData = About::first();
        return view('frontend.about_us',compact('aboutData'));

    }
    public function contactUs()
    {

        return view('frontend.contact-us');

    }
    public function ourTeam()
    {

        return view('frontend.our_team');

    }
    public function services()
    {
        $services = Service::where('status', 1)->latest()->get();
        return view('frontend.services',compact('services'));
    }
    public function blog()
    {
        return view('frontend.blog');
    }
    public function projects()
    {
        return view('frontend.projects');
    }
    public function ServiceDetails($slug)
    {
        $service = Service::where('slug', $slug)
            ->where('status', 1)
            ->with('faqs', 'multi_image')
            ->firstOrFail();
        // dd($service);
        $services = Service::where('status', 1)->latest()->get();

        return view('frontend.services-details',compact('service','services'));
    }

}
