<?php

use App\Http\Controllers\Backend\AboutController;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\FooterController;
use App\Http\Controllers\Backend\HeaderController;
use App\Http\Controllers\Backend\HeroController;
use App\Http\Controllers\Backend\OnhoverController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\ServiceFaqController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


/*********************
 * Frontend Routes start here
 *********************/
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/about-us', [FrontendController::class, 'aboutUs'])->name('about_us');
Route::get('/contact-us', [FrontendController::class, 'contactUs'])->name('contact_us');
Route::get('/our-team', [FrontendController::class, 'ourTeam'])->name('our_team');
Route::get('/team-member-details', [FrontendController::class, 'TeamMemberDetails'])->name('team_details');
Route::get('/services', [FrontendController::class, 'services'])->name('services');
Route::get('/service/{slug}', [FrontendController::class, 'ServiceDetails'])->name('services.details');

Route::get('/blog', [FrontendController::class, 'blog'])->name('blog');
Route::get('/projects', [FrontendController::class, 'projects'])->name('projects');

/*********************
 * Frontend Routes end here
 *********************/


Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::prefix('admin')->group(function () {

        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('admin.profile');
        Route::post('/profile', [ProfileController::class, 'adminUserUpdate'])->name('admin.profile.update');
        Route::get('/profile/change-password', [ProfileController::class, 'AdminChangePassword'])->name('admin.change.password');
        Route::post('/profile/password-update', [ProfileController::class, 'AdminPasswordUpdate'])->name('admin.password.update');

        Route::get('/logout', [ProfileController::class, 'destroy'])->name('admin.logout');

        Route::prefix('footer')->group(function () {

            Route::get('/footer-bottom', [FooterController::class, 'FooterBottomIndex'])->name('footer.bottom.index');
            Route::post('/footer-bottom/update', [FooterController::class, 'FooterBottomUpdate'])->name('footer.bottom.update');
        });
        Route::prefix('header')->group(function () {

            Route::get('/', [HeaderController::class, 'HeaderIndex'])->name('header.index');
            Route::post('/update', [HeaderController::class, 'HeaderUpdate'])->name('header.update');
        });

        Route::prefix('hero')->group(function () {

            Route::get('/view', [HeroController::class, 'HeroView'])->name('hero.view');
            Route::post('/store', [HeroController::class, 'HeroStore'])->name('store.hero');
            Route::get('/edit/{id}', [HeroController::class, 'HeroEdit'])->name('edit.hero');
            Route::post('/update', [HeroController::class, 'HeroUpdate'])->name('update.hero');
            Route::get('/delete/{id}', [HeroController::class, 'HeroDelete'])->name('delete.hero');
            Route::get('/status/inactive/{id}', [HeroController::class, 'HeroStatusInactive'])->name('hero.status.inactive');
            Route::get('/status/active/{id}', [HeroController::class, 'HeroStatusActive'])->name('hero.status.active');
        });
        Route::prefix('onhover')->group(function () {

            Route::get('/view', [OnhoverController::class, 'OnhoverView'])->name('onhover.view');
            Route::post('/store', [OnhoverController::class, 'OnhoverStore'])->name('store.onhover');
            Route::get('/edit/{id}', [OnhoverController::class, 'OnhoverEdit'])->name('edit.onhover');
            Route::post('/update', [OnhoverController::class, 'OnhoverUpdate'])->name('update.onhover');
            Route::get('/delete/{id}', [OnhoverController::class, 'OnhoverDelete'])->name('delete.onhover');
            Route::get('/status/inactive/{id}', [OnhoverController::class, 'OnhoverStatusInactive'])->name('onhover.status.inactive');
            Route::get('/status/active/{id}', [OnhoverController::class, 'OnhoverStatusActive'])->name('onhover.status.active');
        });

        Route::prefix('about')->group(function () {

            Route::get('/', [AboutController::class, 'AboutIndex'])->name('about.index');
            Route::post('/update', [AboutController::class, 'AboutUpdate'])->name('about.update');
            Route::get('/slider', [AboutController::class, 'AboutSlider'])->name('about.slider');
            Route::get('/create', [AboutController::class, 'AboutSliderCreate'])->name('slider.create');
            Route::post('/slider-store', [AboutController::class, 'AboutSliderStore'])->name('about.slider.store');
            Route::get('/edit/{id}', [AboutController::class, 'AboutSliderEdit'])->name('slider.edit');
            Route::post('/slider-update', [AboutController::class, 'AboutSliderUpdate'])->name('about.slider.update');
            Route::get('/slider-delete/{id}', [AboutController::class, 'AboutSliderDelete'])->name('delete.about.slider');
            Route::get('/status/inactive/{id}', [AboutController::class, 'AboutSliderStatusInactive'])->name('about.status.inactive');
            Route::get('/status/active/{id}', [AboutController::class, 'AboutSliderStatusActive'])->name('about.status.active');
        });

        Route::prefix('banner')->group(function () {
            Route::get('/view', [BannerController::class, 'bannerView'])->name('banner.view');
            Route::post('/store', [BannerController::class, 'bannerStore'])->name('store.banner');
            Route::get('/edit/{id}', [BannerController::class, 'bannerEdit'])->name('edit.banner');
            Route::post('/update/{id}', [BannerController::class, 'bannerUpdate'])->name('update.banner');
            Route::get('/delete/{id}', [BannerController::class, 'bannerDelete'])->name('delete.banner');
            Route::get('/status/inactive/{id}', [BannerController::class, 'bannerStatusInactive'])->name('banner.status.inactive');
            Route::get('/status/active/{id}', [BannerController::class, 'bannerStatusActive'])->name('banner.status.active');
        });
        Route::prefix('service')->group(function () {
            Route::get('/all', [ServiceController::class, 'serviceView'])->name('service.view');
            Route::get('/create', [ServiceController::class, 'serviceCreate'])->name('service.create');
            Route::post('/store', [ServiceController::class, 'serviceStore'])->name('store.service');
            Route::get('/edit/{id}', [ServiceController::class, 'serviceEdit'])->name('edit.service');
            Route::post('/update', [ServiceController::class, 'ServiceDataUpdate'])->name('update.service');
            Route::post('/multi-image-update', [ServiceController::class, 'MultiImageUpdate'])->name('multi.image.update');

            Route::get('/delete-multi-image/{id}', [ServiceController::class, 'MultiImageDelete'])->name('service.multiimg.delete');

            Route::get('/delete/{id}', [ServiceController::class, 'serviceDelete'])->name('delete.service');
            Route::get('/status/inactive/{id}', [ServiceController::class, 'serviceStatusInactive'])->name('service.status.inactive');
            Route::get('/status/active/{id}', [ServiceController::class, 'serviceStatusActive'])->name('service.status.active');
        });
        Route::prefix('service/faq')->group(function () {
            Route::get('/view/{service_id}', [ServiceFaqController::class, 'serviceFaqView'])->name('service.faq.view');
            Route::post('/add-service-faq', [ServiceFaqController::class, 'store'])->name('add.service.faq');
            Route::delete('/delete-faq/{id}', [ServiceFaqController::class, 'destroy'])->name('delete.faq.service');
            Route::put('/update-faq/{id}',  [ServiceFaqController::class, 'update'])->name('update.faq.service');
        });
    });
});

require __DIR__ . '/auth.php';
