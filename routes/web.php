<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ProductBookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



/*
|--------------------------------------------------------------------------
| Frontend  Route Starts
|--------------------------------------------------------------------------
|
|
*/

// Route::get('/', function () {
//     return view('frontend.layouts.layout');
// })->name('home');


Route::get('/login',function(){
    return view('auth.login');
})->name('login');


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('media-insights', [HomeController::class, 'mediaInsights'])->name('media-insights');
Route::get('/case-studies', [HomeController::class,'caseStudies'])->name('case-studies');
Route::get('/case-study/{slug}', [HomeController::class,'caseStudyDetails'])->name('case.study.details');

Route::view('/about-us', 'frontend.about-us')->name('about-us');
Route::view('/residential-solar', 'frontend.residential-solar')->name('residential-solar');

Route::view('/c-i-solar-solutions', 'frontend.c-i-solar-solutions')->name('c-i-solar-solutions');
Route::view('/ground-mount-solar', 'frontend.ground-mount-solar')->name('ground-mount-solar');
Route::view('/utility-scale-projects', 'frontend.utility-scale-projects')->name('utility-scale-projects');
Route::view('/hybrid-bess-solutions', 'frontend.hybrid-bess-solutions')->name('hybrid-bess-solutions');
Route::view('/solar-opex-resco', 'frontend.solar-opex-resco')->name('solar-opex-resco');

Route::view('/projects', 'frontend.projects')->name('projects');
Route::view('/our-services', 'frontend.our-servicksces')->name('our-services');

// Route::view('/case-studies', 'frontend.case-studies')->name('case-studies');
Route::view('/partners', 'frontend.partners')->name('partners');
Route::view('/investors', 'frontend.investors')->name('investors');
// Route::view('/media-insights', 'frontend.media-insights')->name('media-insights');
Route::view('/careers', 'frontend.careers')->name('careers');
Route::view('/contact-us', 'frontend.contact-us')->name('contact-us');



Route::get('/sitemap.xml', [SitemapController::class,'index']);
Route::get('/robots.txt', [SitemapController::class,'robots']);




Route::post('/contact-submit', [HomeController::class, 'contactSubmit'])->name('contact.submit');
Route::view('/thank-you', 'frontend.thank-you')->name('thankyou');

Route::post('/appointment-submit',[HomeController::class, 'appointmentSubmit'])->name('appointment.submit');


Route::get('/gallery', [HomeController::class, 'Gallery'])->name('galleries');
Route::post('/gallery', [HomeController::class, 'Gallery'])->name('gallery');
Route::post('/contact/send', [HomeController::class, 'sendContact'])->name('contact.send');
Route::post('/send-enquiry', [HomeController::class, 'sendEnquiry'])->name('send.enquiry');

Route::get('/blogs', [HomeController::class, 'blogs'])->name('blogs');
Route::get('/blog/{slug}', [HomeController::class, 'show'])->name('blog.details');
Route::get('/category/{slug}', [HomeController::class, 'category'])->name('blog.category');



/*
|--------------------------------------------------------------------------
| Frontend  Route Ends
|--------------------------------------------------------------------------
|
|
*/


/*
|--------------------------------------------------------------------------
| Backend  Route Start
|--------------------------------------------------------------------------
|
|
*/


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::prefix('dashboard')->group(function () {
        Route::resource('categories', CategoryController::class);
    });
    Route::prefix('dashboard')->name('admin.')->middleware(['auth'])->group(function () {
        Route::resource('blogs', BlogController::class);
         Route::resource('gallery', \App\Http\Controllers\Admin\GalleryController::class);
         Route::resource('teams', \App\Http\Controllers\Admin\TeamsController::class);
         Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class);
         Route::resource('pages', \App\Http\Controllers\Admin\PageController::class);
         Route::resource('case-studies', CaseStudyController::class);
    });
    Route::prefix('dashboard')->name('admin.')->group(function () {
        Route::get('/product-bookings', [ProductBookingController::class, 'index'])->name('product.bookings');
        Route::delete('/product-bookings/{id}', [ProductBookingController::class, 'destroy'])->name('product.bookings.destroy');
    });
    Route::prefix('dashboard')->name('admin.')->group(function () {
        Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
        Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');
    });

    Route::post('/clear-cache', function () {
    Artisan::call('optimize:clear');
    return back()->with('success', 'Cache cleared successfully!');
})->name('cache.clear')->middleware('auth');



Route::get('/{slug}', [HomeController::class, 'pages'])->name('page.details');


});

require __DIR__ . '/auth.php';



