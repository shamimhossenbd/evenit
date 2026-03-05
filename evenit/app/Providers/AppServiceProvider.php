<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\FooterBottom;
use App\Models\Header;
use App\Models\Hero;
use App\Models\AboutSlider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::share('footerBottomData', FooterBottom::first());
        View::share('header', Header::first());
        View::share('aboutAll', AboutSlider::where('status', 1)->latest()->get());
        View::share('sliderData', Hero::where('status', 1)->latest()->get());
    }
}
