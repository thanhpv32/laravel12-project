<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminMenuController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\ModuleFunctionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\BlockController;
use App\Http\Controllers\Admin\BlockContentController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OptionController;
use App\Http\Controllers\Admin\WidgetController;
use App\Http\Controllers\Admin\ComponentController;
use App\Http\Controllers\Admin\ComponentConfigController;
use App\Http\Controllers\Admin\WidgetConfigController;

use App\Http\Controllers\Admin\CmsTaxonomyController;
use App\Http\Controllers\Admin\CmsServiceController;
use App\Http\Controllers\Admin\CmsResourceController;
use App\Http\Controllers\Admin\CmsDoctorController;
use App\Http\Controllers\Admin\CmsPostController;
use App\Http\Controllers\Admin\CmsProductController;

use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\PopupController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\IntroductionController;
use App\Http\Controllers\Admin\RoyaltieController;
use App\Http\Controllers\Admin\LiveReportingController;
use App\Http\Controllers\Admin\LiveReportingDetailController;
use App\Http\Controllers\Admin\OnlineExchangeController;
use App\Http\Controllers\Admin\OnlineExchangeDetailController;
use App\Http\Controllers\Admin\ExpertController;
use App\Http\Controllers\Admin\CmsTranslateController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\SearchDetailController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\UploadImageController;
use UniSharp\LaravelFilemanager\Lfm;

Route::prefix('admin')
    ->group(function () {
        
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');

    Route::middleware(['web', 'auth:admin'])->group(function () {

        Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

        Route::get('/', [HomeController::class, 'index'])->name('home');
        // dd('CCCCC');
        Route::resources([
            'admins'                    => AdminController::class,
            'admin_menus'               => AdminMenuController::class,
            'modules'                   => ModuleController::class,
            'module_functions'          => ModuleFunctionController::class,
            'roles'                     => RoleController::class,
            'blocks'                    => BlockController::class,
            'block_contents'            => BlockContentController::class,
            'pages'                     => PageController::class,
            'menus'                     => MenuController::class,
            'options'                   => OptionController::class,
            'widgets'                   => WidgetController::class,
            'components'                => ComponentController::class,
            'component_configs'         => ComponentConfigController::class,
            'widget_configs'            => WidgetConfigController::class,

            'cms_taxonomys'             => CmsTaxonomyController::class,
            'cms_services'              => CmsServiceController::class,
            'address'                   => CmsResourceController::class,
            'cms_doctors'               => CmsDoctorController::class,
            'cms_posts'                 => CmsPostController::class,
            'cms_products'              => CmsProductController::class,

            'contacts'                  => ContactController::class,
            'bookings'                  => BookingController::class,
            'popups'                    => PopupController::class,
            'comment'                   => CommentController::class,
            'history'                   => HistoryController::class,
            'users'                     => UsersController::class,
            'introduction'              => IntroductionController::class,
            'royaltie'                  => RoyaltieController::class,
            'live_reporting'            => LiveReportingController::class,
            'live_reporting_detail'     => LiveReportingDetailController::class,
            'online_exchange'           => OnlineExchangeController::class,
            'online_exchange_detail'    => OnlineExchangeDetailController::class,
            'expert'                    => ExpertController::class,
            'cms_translate'             => CmsTranslateController::class,
            'search'                    => SearchController::class,
            'search_detail'             => SearchDetailController::class,
            'orders'                    => OrderController::class,
            'voucher'                   => VoucherController::class,
        ]);

        Route::controller(CmsProductController::class)->group(function () {
            Route::get('product/export', 'export')->name('product.export');
            Route::post('delete_product', 'deleteProduct')->name('cms_product.delete_product');
            Route::post('import/product', 'import')->name('cms_product.import.excel');
            Route::post('cms_product_save_ajax', 'saveAjax')->name('cms_product.save_ajax');
        });

        Route::get('user/export', [UsersController::class, 'export'])->name('user.export');
        Route::get('order/export', [OrderController::class, 'export'])->name('order.export');

        Route::get('cms_posts_featured', [CmsPostController::class, 'listFeatured'])
            ->name('cms_posts_featured.index');

        Route::post('cms_posts/update_sort', [CmsPostController::class, 'updateSort'])
            ->name('cms_posts.update_sort');

        Route::post('cms_posts/load_crawler', [CmsPostController::class, 'loadCrawler'])
            ->name('cms_posts.load_crawler');

        Route::post('cms_posts/load_featured', [CmsPostController::class, 'loadFeatured'])
            ->name('cms_posts.load_featured');

        Route::post('cms_posts/post_relative', [CmsPostController::class, 'postRelative'])
            ->name('cms_posts.post_relative');

        Route::post('cms_posts/update_featured', [CmsPostController::class, 'updateFeatured'])
            ->name('cms_posts.update_featured');

        Route::post('cms_posts/update_position', [CmsPostController::class, 'updatePosition'])
            ->name('cms_posts.update_position');

        Route::post('cms_posts/update_order', [CmsPostController::class, 'updateOrder'])
            ->name('cms_posts.update_order');
        
        Route::post('cms_posts/update_comment_status', [CommentController::class, 'updateStatus'])
        ->name('cms_posts.update_comment_status');

        Route::post('cms_posts/update_royaltie', [RoyaltieController::class, 'updateStatus'])
            ->name('cms_posts.update_royalties');

        Route::prefix('filemanager')->group(function () {
            Lfm::routes();
        });

        Route::post('upload-image', [UploadImageController::class, 'upload'])
        ->name('admin.upload-image');

        Route::put('web/update/{id}', [OptionController::class, 'webUpdate'])
            ->name('web.update');

        Route::get('web_information', [OptionController::class, 'webInformation'])
            ->name('web.information');

        Route::get('web_image', [OptionController::class, 'webImage'])
            ->name('web.image');

        Route::get('web_social', [OptionController::class, 'webSocial'])
            ->name('web.social');

        Route::get('web_source', [OptionController::class, 'webSource'])
            ->name('web.source');

    });
});

