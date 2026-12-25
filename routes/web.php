<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ClientJobController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ManagePagesController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Check2faController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\MenuController as MenuPage;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\SettingsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/2fa', [Check2faController::class, 'index'])->name('check2fa');
Route::post('/2fa/verify/', [Check2faController::class, 'verifyCode'])->name('VerifyCodes');

Route::group(['prefix' => 'admins', 'as' => 'admin.'], function(){
Route::middleware(['check2fa', 'auth'])->group(function(){
    Route::get('/', [AdminDashboardController::class, 'index'])->name('index');
    Route::controller(MenuPage::class)->group(function(){
        Route::get('/website/menus', 'index')->name('menu.index');
        Route::get('/website/menu/create',  'create')->name('addMenu');
        Route::post('/website/menu/store', 'store')->name('MenuStore');
        Route::get('/menu/edit/{id}','edit')->name('menu.edit');
        Route::post('/website/menu/update/{id}',  'update')->name('MenuUpdate');
        Route::patch('/website/menu/disable/{id}',  'disable')->name('MenuDisable');
        Route::patch('/website/menu/enable/{id}',  'enable')->name('MenuEnable');
        Route::get('/website/submenu/create/{id}',  'subMenuCreate')->name('subMenu.Create');
        Route::post('/website/submenu/store/{id}', 'subMenuStore')->name('SubMenuStore');
        Route::get('/website/submenu/edit/{id}',  'subMenuEdit')->name('subMenu.edit');
        Route::post('/website/submenu/update/{id}', 'subMenuUpdate')->name('SubMenuUpdate');
        Route::delete('/website/submenu/delete/{id}',  'subMenuDelete')->name('subMenu.delete');

    });

    Route::controller(ManagePagesController::class)->group(function(){
        Route::get('/website/pages', 'index')->name('manage.pages');
        Route::get('/website/pages/create/',  'pagesCreate')->name('Pages.Create');
        Route::post('/website/pages/store/', 'pagesStore')->name('PagesStore');
        Route::get('/website/pages/edit/{id}',  'pagesEdit')->name('PagesEdit');
        Route::post('/website/pages/update/{id}', 'pagesUpdate')->name('PagesUpdate');
        Route::delete('/website/pages/delete/{id}',  'pagesDelete')->name('PagesDelete');
        Route::patch('/website/pages/activate/{id}',  'pagesActivate')->name('PagesActivate');
        Route::patch('/website/pages/disable/{id}',  'pagesDisable')->name('PagesDisable');
        Route::get('/website/pages/submenu/{id}',  'getSubMenus')->name('page.getSubmenu');
    });

    Route::controller(BlogController::class)->group(function(){
        Route::get('/wesite/blog', 'index')->name('blogs.index');
        Route::get('/wesite/blog/create', 'blogsCreate')->name('BlogsCreate');
        Route::post('/website/blog/store', 'blogsStore')->name('BlogsStore');
        Route::get('/website/blog/edit/{id}', 'blogsEdit')->name('BlogsEdit');
        Route::post('/website/blog/update/{id}', 'blogsUpdate')->name('BlogsUpdate');
        Route::delete('/wensite/blog/delete/{id}', 'blogsDelete')->name('BlogsDelete');
        Route::patch('/website/blog/activate/{id}', 'blogsActivate')->name('BlogsActivate');
        Route::patch('/webiste/blog/diabled/{id}', 'blogsDisable')->name('BlogsDisable');
    });
  
    Route::controller(JobsController::class)->group(function(){
        Route::get('/wesite/job', 'index')->name('Jobs.index');
        Route::get('/wesite/jobs/create', 'jobsCreate')->name('JobsCreate');
        Route::post('/website/jobs/store', 'jobsStore')->name('JobsStore');
        Route::get('/website/jobs/edit/{id}', 'jobsEdit')->name('JobsEdit');
        Route::post('/website/jobs/update/{id}', 'jobsUpdate')->name('JobsUpdate');
        Route::delete('/wensite/jobs/delete/{id}', 'jobsDelete')->name('JobsDelete');
        Route::patch('/website/jobs/activate/{id}', 'jobsActivate')->name('JobsActivate');
        Route::patch('/webiste/jobs/diabled/{id}', 'jobsDisable')->name('JobsDisable');
        Route::patch('/website/jobs/expire/{id}', 'jobsExpire')->name('JobsExpire');
        Route::patch('/website/jobs/reopen/{id}', 'jobsReopen')->name('JobsReopen');
        Route::get('/webiste/jobs/applied/{id}', 'jobsApplied')->name('JobsApplied');
        Route::delete('/website/jobs/applicants/delete/{id}', 'applicantDelete')->name('ApplicantDelete');
        Route::get('/webiste/jobs/download/{id}', 'downloadCV')->name('DownloadCV');
    });

    Route::controller(SettingsController::class)->group(function(){
        Route::get('/website/settings/index', 'index')->name('settings.index');
        Route::get('/website/settings/testimonias', 'testimonials')->name('settings.testimonials');
        Route::get('/website/settings/socials', 'socials')->name('settings.socials');
        Route::get('/website/settings/about', 'abouts')->name('settings.abouts');
        Route::get('/website/settings/add/testimonial', 'createTestimonial')->name('settings.createTestimonial');
        Route::post('/website/settings/store/testimonial', 'storeTestimonial')->name('settings.storeTestimonial');
        Route::get('/website/settings/edit/testimonial/{id}', 'editTestimonial')->name('settings.editTestimonial');
        Route::post('/website/settings/update/testimonial/{id}', 'updateTestimonial')->name('settings.updateTestimonial');
        Route::delete('/website/settings/delete/testimonial/{id}', 'deleteTestimonial')->name('settings.deleteTestimonial');
        Route::post('/website/settings/update/socials', 'updateSocials')->name('settings.updateSocials');
        Route::post('/website/settings/update/settings', 'updateSettings')->name('settings.updateSettings');
        Route::get('/website/admin/user', 'userAccount')->name('userAccount');
        Route::post('/website/admin/uuser/account', 'updateAccount')->name('UpdateAccount');
    });

    Route::controller(SliderController::class)->group(function(){
        Route::get('/website/settings/sliders/index', 'index')->name('settings.sliders');
        Route::get('/website/settings/sliders/create', 'createSlider')->name('sliderCreate');
        Route::post('/website/settings/sliders/store', 'storeSlider')->name('sliderStore');
        Route::get('/website/settings/sliders/edit/{id}', 'editSlider')->name('sliderEdit');
        Route::post('/website/settings/sliders/update/{id}', 'updateSlider')->name('sliderUpdate');
        Route::delete('/website/settings/sliders/delete/{id}', 'deleteSlider')->name('sliderDelete');
        Route::patch('/website/settings/sliders/activate/{id}', 'activateSlider')->name('sliderActivate');
        Route::patch('/website/settings/sliders/deactivate/{id}', 'deactivateSlider')->name('sliderDeactivate');
    });

    Route::controller(FaqController::class)->group(function(){
        Route::get('/website/faq/faq', 'index')->name('faq.index');
        Route::get('/website/faq/create', 'create')->name('faqCreate');
        Route::post('/website/faq/store', 'store')->name('faqStore');
        Route::get('/website/faq/edit/{id}', 'edit')->name('faqEdit');
        Route::post('/website/faq/update/{id}', 'update')->name('faqUpdate');
        Route::delete('/website/faq/delete/{id}', 'delete')->name('faqDelete');
    });

    Route::controller(CategoryController::class)->group(function(){
        Route::get('/website/category/index', 'index')->name('category.index');
        Route::get('/website/category/create', 'create')->name('categoryCreate');
        Route::post('/website/category/store', 'store')->name('categoryStore');
        Route::get('/website/category/edit/{id}', 'edit')->name('categoryEdit');
        Route::post('/website/category/update/{id}', 'update')->name('categoryUpdate');
        Route::delete('/website/category/delete/{id}', 'delete')->name('categoryDelete');
    });

});
});


Route::get('/', [DashboardController::class, 'index'])->name('index');
Route::get('/index', [DashboardController::class, 'index']);

Route::controller(PagesController::class)->group(function(){
Route::get('/page/{slug}', 'pages')->name('pages');
Route::get('/pages/{slug}',  'subPages')->name('subpages');
Route::get('/blog/details/{slug}',  'blogDetails')->name('blog.details');
Route::get('/jobs/industries/{slug}',  'jobCategory')->name('industries-category');
Route::post('/contactus/request', 'contactEmails')->name('contact-email');
});

Route::post('/jobs/apply/{slug}', [ClientJobController::class, 'applyJob'])->name('apply.job');
Route::get('/job/details/{slug}',  [ClientJobController::class, 'details'])->name('job-details');
Route::post('/request/services/',  [ClientJobController::class, 'requestService'])->name('request-service');
Route::get('/join/jasmines/{slug}',  [ClientJobController::class, 'joinOurTeam'])->name('joinJasmine');
Route::post('/join/team/{slug}',  [ClientJobController::class, 'joinTeam'])->name('join.team');

require __DIR__.'/auth.php';
