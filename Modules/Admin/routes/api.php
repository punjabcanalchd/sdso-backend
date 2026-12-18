<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\AdminController;
use Modules\Admin\Http\Controllers\DashboardController;
use Modules\Admin\Http\Controllers\MasterManagement\CircleController;
use Modules\Admin\Http\Controllers\MasterManagement\DesignationController;
use Modules\Admin\Http\Controllers\MasterManagement\DistrictController;
use Modules\Admin\Http\Controllers\MasterManagement\DivisionController;
use Modules\Admin\Http\Controllers\MasterManagement\OfficeController;
use Modules\Admin\Http\Controllers\MasterManagement\OfficeHierarchyController;
use Modules\Admin\Http\Controllers\MasterManagement\StateController;
use Modules\Admin\Http\Controllers\MasterManagement\SubDivisionController;
use Modules\Admin\Http\Controllers\SDSO\DamHeadWorksController;
use Modules\Admin\Http\Controllers\SDSO\DamHeadWorksReadingController;
use Modules\Admin\Http\Controllers\Logs\ExceptionLogsController;
use Modules\Admin\Http\Controllers\Logs\ActivityLogsController;
use Modules\Admin\Http\Controllers\MenuController;
use Modules\Admin\Http\Controllers\Others\PageController;
use Modules\Admin\Http\Controllers\Others\SliderController;
use Modules\Admin\Http\Controllers\PermissionController;
use Modules\Admin\Http\Controllers\RoleController;
use Modules\Admin\Http\Controllers\Others\SliderImageController;
use Modules\Admin\Http\Controllers\UserManagement\UserController;
use Modules\Admin\Http\Controllers\UserRoleController;
use Modules\Admin\Http\Controllers\AdditionalRoleController;
use Modules\Admin\Http\Controllers\Others\NoticeboardController;
use Modules\Admin\Http\Controllers\Others\EmailTemplateController;
use Modules\Admin\Http\Controllers\Others\SmsTemplateController;
use Modules\Admin\Http\Controllers\Others\SandesTemplateController;
use Modules\Admin\Http\Controllers\Others\MediaCategoryController;
use Modules\Admin\Http\Controllers\Others\MediaGalleryController;
use Modules\Admin\Http\Controllers\Others\NoticeboardCategoryController;
use Modules\Admin\Http\Controllers\Others\TranslationController;
use Modules\Admin\Http\Controllers\Others\ClientQueryController;
use Modules\Admin\Http\Controllers\Others\YoutubeController;
use Modules\Admin\Http\Controllers\SettingController;


// Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
//     Route::apiResource('admins', AdminController::class)->names('admin');
// });

// will be used in future after spatie integration
// Route::prefix('admin')->group(function () {
//     Route::get('/dashboard', [DashboardController::class, 'index']);
//     Route::prefix('users')->group(function () {
//         Route::get('/', [UserController::class,'index'])->middleware('permission:users.read');
//         Route::get('/{id}', [UserController::class,'show'])->middleware('permission:users.read');
//         Route::post('/', [UserController::class,'store'])->middleware('permission:users.create');
//         Route::post('/{id}/update', [UserController::class,'update'])->middleware('permission:users.update');
//         Route::post('/{id}/delete', [UserController::class,'destroy'])->middleware('permission:users.destroy');
//     });
// });

Route::middleware('auth:api')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.get_dashboard_data');
        Route::prefix('settings')->group(function () {
            // General Settings
            Route::get('/general', [SettingController::class, 'general']);
            Route::post('/general/update', [SettingController::class, 'updateGeneral']);

            // Layout Settings
            Route::get('/layout', [SettingController::class, 'layout']);
            Route::post('/layout/update', [SettingController::class, 'updateLayout']);

            // Footer Settings
            Route::get('/footer', [SettingController::class, 'footer']);
            Route::post('/footer/update', [SettingController::class, 'updateFooter']);

            // Manage Section Settings
            Route::get('/manage-section', [SettingController::class, 'manageSection']);
            Route::post('/manage-section/update', [SettingController::class, 'updateManageSection']);

            // Logo Settings
            Route::get('/logo', [SettingController::class, 'logo']);
            Route::post('/logo/update', [SettingController::class, 'updateLogo']);

            // Contact Us Settings
            Route::get('/contact-us', [SettingController::class, 'contactUs']);
            Route::post('/contact-us/update', [SettingController::class, 'updateContactUs']);

            // Meta Information Settings
            Route::get('/meta-information', [SettingController::class, 'metaInformation']);
            Route::post('/meta-information/update', [SettingController::class, 'updateMetaInformation']);

            // Additional Settings
            Route::get('/additional-settings', [SettingController::class, 'additionalSettings']);
            Route::post('/additional-settings/update', [SettingController::class, 'updateAdditionalSettings']);
        });
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('admin.get_all_users');
        Route::get('/{public_id}', [UserController::class, 'show'])->name('admin.get_user_details');
        Route::post('/', [UserController::class, 'store'])->name('admin.create_new_user');
        Route::post('/{public_id}/update', [UserController::class, 'update'])->name('admin.update_user_details');
        Route::post('/{public_id}/updateStatus', [UserController::class, 'updateStatus'])->name('admin.update_user_status');
        Route::post('/{public_id}/delete', [UserController::class, 'destroy'])->name('admin.delete_user');
    });
    Route::get('roles', [RoleController::class, 'index'])->name('admin.get_all_roles');
    Route::post('roles', [RoleController::class, 'store'])->name('admin.create_new_role');
    Route::post('roles/{public_id}/update', [RoleController::class, 'update'])->name('admin.update_role');
    Route::post('roles/{public_id}/delete', [RoleController::class, 'destroy'])->name('admin.delete_role');
    Route::get('permissions', [PermissionController::class, 'index'])->name('admin.get_all_permissions');
    Route::get('permissions/tree', [PermissionController::class, 'getTree'])->name('admin.get_permissions_tree');
    Route::get('roles/{public_id}/permissions/tree', [PermissionController::class, 'getRoleTree'])->name('admin.get_role_permissions_tree');
    Route::post('roles/{public_id}/permissions', [PermissionController::class, 'syncRolePermissions'])->name('admin.sync_role_permissions');
    Route::get('permissions/allowed-actions/{slug}', [PermissionController::class, 'allowedActions'])->name('admin.allowed_actions');
    Route::post('users/{public_id}/role', [UserRoleController::class, 'assignRoleToUser'])->name('admin.assign_role_to_user');
    Route::get('users/{public_id}/role', [UserRoleController::class, 'getUserRoleAndPermissions'])->name('admin.get_user_role_and_permissions');

    Route::prefix('pages')->group(function () {
        Route::get('/', [PageController::class, 'index'])->name('admin.pages');
        Route::get('/{public_id}', [PageController::class, 'show'])->name('admin.get_page_by_public_id');
        Route::post('/', [PageController::class, 'store'])->name('admin.create_new_page');
        Route::post('/{public_id}/update', [PageController::class, 'update'])->name('admin.update_page_details');
        Route::post('/{public_id}/status', [PageController::class, 'updateStatus']);
        Route::post('/{public_id}/delete', [PageController::class, 'destroy'])->name('admin.delete_page');
    });

        Route::prefix('sliders')->group(function () {
        // List
        Route::get('/', [SliderController::class, 'index']);  // Create
        Route::post('/', [SliderController::class, 'store']); // Details
        Route::get('/{public_id}', [SliderController::class, 'show']);  // Update
        Route::post('/{public_id}/update', [SliderController::class, 'update']); // Status
        Route::post('/{public_id}/status', [SliderController::class, 'updateStatus']);  // Delete
        Route::post('/{public_id}/delete', [SliderController::class, 'destroy' ]);
        Route::post('/toggle-animated-banner', [SliderController::class, 'toggleAnimatedBanner']);
    });

    // Video / YouTube Section (Edit & List only — no create/delete)
    Route::prefix('yt-section')->group(function () {
        Route::get('/', [YoutubeController::class, 'index'])->name('admin.yt_section.index');
        Route::get('/{public_id}', [YoutubeController::class, 'show'])->name('admin.yt_section.show');
        Route::post('/{public_id}/update', [YoutubeController::class, 'update'])->name('admin.yt_section.update');
        Route::post('/{public_id}/status', [YoutubeController::class, 'updateStatus'])->name('admin.yt_section.status');
    });

    
    // SliderImage
Route::prefix('slider-image')->group(function () {
    // Create form
    Route::get('/{slider_id}', [SliderImageController::class, 'index'])
        ->name('slider-image-admin');
    // Store
    Route::post('/{slider_id}', [SliderImageController::class, 'store'])
        ->name('slider-image-store');
    Route::post('/{slider_id}/create', [SliderImageController::class, 'store'])
        ->name('slider-image-create-post');

    // Get single slider image
    // Get single slider image by image ID
    Route::get('/edit/{image_id}', [SliderImageController::class, 'edit'])
        ->name('slider-image-show');

    // Update
    Route::post('/{slider_id}/{image_id}/update', [SliderImageController::class, 'update'])
        ->name('slider-image-update');

    // Delete
    Route::post('/{slider_id}/{image_id}/delete', [SliderImageController::class, 'destroy'])
        ->name('slider-image-delete');

    // Status
    Route::post('/{slider_id}/{image_id}/status', [SliderImageController::class, 'status'])
        ->name('slider-image-status');
});

    Route::prefix('states')->group(function () {
        Route::get('/', [StateController::class, 'index'])->name('admin.states');
        Route::get('/all', [StateController::class, 'getAllStates'])->name('admin.all_states');
        Route::get('/{public_id}', [StateController::class, 'show'])->name('admin.get_state_by_public_id');
        Route::post('/', [StateController::class, 'store'])->name('admin.create_new_state');
        Route::post('/{public_id}/update', [StateController::class, 'update'])->name('admin.update_state_details');
        Route::post('/{public_id}/delete', [StateController::class, 'destroy'])->name('admin.delete_state');
    });

    Route::prefix('districts')->group(function () {
        Route::get('/', [DistrictController::class, 'index'])->name('admin.districts');
        Route::get('/all', [DistrictController::class, 'getAllStates'])->name('admin.get_all_districts');
        Route::get('/{public_id}', [DistrictController::class, 'show'])->name('admin.get_district_by_public_id');
        Route::post('/', [DistrictController::class, 'store'])->name('admin.create_new_district');
        Route::post('/{public_id}/update', [DistrictController::class, 'update'])->name('admin.update_district_details');
        Route::post('/{public_id}/get-districts', [DistrictController::class, 'getDistrictsByState'])->name('admin.get_districts_by_state');
        Route::post('/{public_id}/delete', [DistrictController::class, 'destroy'])->name('admin.delete_district');
    });

    Route::prefix('office_hierarchy')->group(function () {
        Route::get('/', [OfficeHierarchyController::class, 'index'])->name('admin.office_hierarchy ');
        Route::get('/all', [OfficeHierarchyController::class, 'getAllOfficeLevels'])->name('admin.get_all_office_levels');
        Route::get('/{public_id}', [OfficeHierarchyController::class, 'show'])->name('admin.get_office_hierarchy_by_public_id');
        Route::post('/', [OfficeHierarchyController::class, 'store'])->name('admin.create_new_office_hierarchy');
        Route::post('/{public_id}/update', [OfficeHierarchyController::class, 'update'])->name('admin.update_office_hierarchy_details');
        Route::post('/{public_id}/delete', [OfficeHierarchyController::class, 'destroy'])->name('admin.delete_office_hierarchy');
    });

    Route::prefix('designation')->group(function () {
        Route::get('/', [DesignationController::class, 'index'])->name('admin.designation ');
        Route::get('/{public_id}', [DesignationController::class, 'show'])->name('admin.get_designation_by_public_id');
        Route::post('/', [DesignationController::class, 'store'])->name('admin.create_new_designation');
        Route::post('/{public_id}/update', [DesignationController::class, 'update'])->name('admin.update_designation_details');
        Route::post('/{public_id}/delete', [DesignationController::class, 'destroy'])->name('admin.delete_designation');
    });

    Route::prefix('circles')->group(function () {
        Route::get('/', [CircleController::class, 'index'])->name('admin.circle ');
        Route::get('/all', [CircleController::class, 'getAllCircles'])->name('admin.get_all_circles');
        Route::get('/{public_id}', [CircleController::class, 'show'])->name('admin.get_circle_by_public_id');
        Route::post('/', [CircleController::class, 'store'])->name('admin.create_new_circle');
        Route::post('/{public_id}/update', [CircleController::class, 'update'])->name('admin.update_circle_details');
        Route::post('/{public_id}/delete', [CircleController::class, 'destroy'])->name('admin.delete_circle');
    });

    Route::prefix('divisions')->group(function () {
        Route::get('/', [DivisionController::class, 'index'])->name('admin.divisions ');
        Route::get('/all', [DivisionController::class, 'getAllDivisions'])->name('admin.get_all_divisions');
        Route::get('/{public_id}', [DivisionController::class, 'show'])->name('admin.get_division_by_public_id');
        Route::post('/', [DivisionController::class, 'store'])->name('admin.create_new_division');
        Route::post('/{public_id}/update', [DivisionController::class, 'update'])->name('admin.update_division_details');
        Route::get('/{public_id}/getdivisions', [DivisionController::class, 'getDivisionsByCircle'])->name('admin.get_divisions_by_circle');
        Route::post('/{public_id}/delete', [DivisionController::class, 'destroy'])->name('admin.delete_division');
    });

    Route::prefix('subdivisions')->group(function () {
        Route::get('/', [SubDivisionController::class, 'index'])->name('admin.subdivisions ');
        Route::get('/all', [SubDivisionController::class, 'getAllSubDivisions'])->name('admin.get_all_subdivisions');
        Route::get('/{public_id}', [SubDivisionController::class, 'show'])->name('admin.get_subdivision_by_public_id');
        Route::post('/', [SubDivisionController::class, 'store'])->name('admin.create_new_subdivision');
        Route::post('/{public_id}/update', [SubDivisionController::class, 'update'])->name('admin.update_subdivision_details');
        Route::get('/{public_id}/getsubdivisions', [SubDivisionController::class, 'getSubdivisionsByDivision'])->name('admin.get_subdivisions_by_division');
        Route::post('/{public_id}/delete', [SubDivisionController::class, 'destroy'])->name('admin.delete_subdivision');
    });

    Route::prefix('offices')->group(function () {
        Route::get('/', [OfficeController::class, 'index'])->name('admin.offices ');
        Route::get('/all', [OfficeController::class, 'getAll'])->name('admin.get_all_offices');
        Route::get('/{public_id}', [OfficeController::class, 'show'])->name('admin.get_office_by_public_id');
        Route::post('/', [OfficeController::class, 'store'])->name('admin.create_new_office');
        Route::post('/{public_id}/update', [OfficeController::class, 'update'])->name('admin.update_office_details');
        Route::post('/{public_id}/delete', [OfficeController::class, 'destroy'])->name('admin.delete_office');
        Route::get('/{public_id}/getoffices', [OfficeController::class, 'getOfficesByHierarchy'])->name('admin.get_offices_by_hierarchy');
        Route::post('/{public_id}/get-offices', [OfficeController::class, 'getOffficesByDistrict'])->name('admin.get_offices_by_district');
    });

    Route::prefix('dam-headworks')->group(function () {
        Route::get('/', [DamHeadWorksController::class, 'index'])->name('admin.dam_headworks');
        Route::get('/all', [DamHeadWorksController::class, 'getAll'])->name('admin.get_all_dam_headworks');
        Route::get('/{public_id}', [DamHeadWorksController::class, 'show'])->name('admin.get_dam_headworks_by_public_id');
        Route::post('/', [DamHeadWorksController::class, 'store'])->name('admin.create_new_dam_headworks');
        Route::post('/{public_id}/update', [DamHeadWorksController::class, 'update'])->name('admin.update_dam_headworks_details');
    });

    Route::prefix('dam-headworks-readings')->group(function () {
        Route::get('/', [DamHeadWorksReadingController::class, 'index'])->name('admin.dam_headworks_readings');
        Route::get('/all', [DamHeadWorksReadingController::class, 'getAll'])->name('admin.get_all_dam_headworks_readings');
        Route::get('/{public_id}', [DamHeadWorksReadingController::class, 'show'])->name('admin.get_dam_headworks_reading_by_public_id');
        Route::post('/', [DamHeadWorksReadingController::class, 'store'])->name('admin.create_new_dam_headworks_reading');
        Route::post('/{public_id}/update', [DamHeadWorksReadingController::class, 'update'])->name('admin.update_dam_headworks_reading_details');
    });




    // Menu routes
    Route::prefix('menus')->group(function () {
        Route::get('/sidebar', [MenuController::class, 'sidebar'])->name('admin.get_sidebar_menu');
        Route::get('/', [MenuController::class, 'index'])->name('admin.get_all_menus');
        Route::get('/dropdown', [MenuController::class, 'dropdown'])->name('admin.get_menus_dropdown');
        Route::post('/', [MenuController::class, 'store'])->name('admin.create_new_menu');
        Route::get('/{public_id}', [MenuController::class, 'show'])->name('admin.get_menu_details');
        Route::post('/{public_id}/update', [MenuController::class, 'update'])->name('admin.update_menu_details');
        Route::post('/{public_id}/status', [MenuController::class, 'updateStatus'])->name('admin.update_menu_status');
        Route::post('/{public_id}/delete', [MenuController::class, 'destroy'])->name('admin.delete_menu');
    });

    Route::prefix('exception-logs')->group(function () {
        Route::get('/', [ExceptionLogsController::class, 'index'])->name('admin.exception-logs');
        Route::get('/{public_id}', [ExceptionLogsController::class, 'show'])->name('admin.exception-logs-by-public-id');
    });

    Route::prefix('activity-logs')->group(function () {
        Route::get('/', [ActivityLogsController::class, 'index'])->name('admin.activity-logs');
        Route::get('/{public_id}', [ActivityLogsController::class, 'show'])->name('admin.activity-logs-by-public-id');
    });

    //additional-roles
    Route::prefix('additional-roles')->group(function () {
    Route::get('/', [AdditionalRoleController::class, 'index'])->name('admin.get_additional_roles');
    Route::get('/{public_id}', [AdditionalRoleController::class, 'show'])->name('admin.get_additional_role');
    Route::post('/', [AdditionalRoleController::class, 'store'])->name('admin.create_additional_role');
    Route::post('/{public_id}/update', [AdditionalRoleController::class, 'update'])->name('admin.update_additional_role');
    Route::post('/{public_id}/delete', [AdditionalRoleController::class, 'destroy'])->name('admin.delete_additional_role');
    });

    // Noticeboard routes
    Route::prefix('noticeboard')->group(function () {
    Route::get('/', [NoticeboardController::class, 'index'])->name('admin.noticeboard.index');
    Route::get('/categories', [NoticeboardController::class, 'getCategories'])->name('admin.noticeboard.categories');
    Route::post('/', [NoticeboardController::class, 'store'])->name('admin.noticeboard.store');
    Route::post('/{id}/update', [NoticeboardController::class, 'update'])->name('admin.noticeboard.update');
    Route::post('/{id}/status', [NoticeboardController::class, 'updateStatus'])->name('admin.noticeboard.status');
    // Route::post('/{id}/delete', [NoticeboardController::class, 'destroy'])->name('admin.noticeboard.delete');
    });

    //emailtemplates
     Route::prefix('email-templates')->group(function () {
      Route::get('/', [EmailTemplateController::class, 'index'])->name('admin.email_templates.index');
      Route::post('/', [EmailTemplateController::class, 'store'])->name('admin.email_templates.store');
      Route::post('/{id}/update', [EmailTemplateController::class, 'update'])->name('admin.email_templates.update');
      Route::post('/{id}/status', [EmailTemplateController::class, 'updateStatus'])->name('admin.email_templates.status');
      Route::post('/{public_id}/delete', [EmailTemplateController::class, 'destroy'])->name('admin.delete_email_template');

     });

    //sms templates
    Route::prefix('sms-templates')->group(function () {
      Route::get('/', [SmsTemplateController::class, 'index'])->name('admin.sms_templates.index');
      Route::post('/', [SmsTemplateController::class, 'store'])->name('admin.sms_templates.store');
      Route::get('/{id}', [SmsTemplateController::class, 'show'])->name('admin.sms_templates.show');
      Route::post('/{id}/update', [SmsTemplateController::class, 'update'])->name('admin.sms_templates.update');
      Route::post('/{id}/status', [SmsTemplateController::class, 'updateStatus'])->name('admin.sms_templates.status');
      Route::post('/{public_id}/delete', [SmsTemplateController::class, 'destroy'])->name('admin.delete_sms_template');
     });

    //sandes templates
     Route::prefix('sandes-templates')->group(function () {
      Route::get('/', [SandesTemplateController::class, 'index'])->name('admin.sandes_templates.index');
      Route::post('/', [SandesTemplateController::class, 'store'])->name('admin.sandes_templates.store');
      Route::post('/{id}/update', [SandesTemplateController::class, 'update'])->name('admin.sandes_templates.update');
      Route::post('/{id}/status', [SandesTemplateController::class, 'updateStatus'])->name('admin.sandes_templates.status');
      Route::post('/{public_id}/delete', [SandesTemplateController::class, 'destroy'])->name('admin.delete_sandes_template');
     });

    //media categories
     Route::prefix('media-categories')->group(function () {
      Route::get('/', [MediaCategoryController::class, 'index'])->name('admin.media_categories.index');
      Route::get('/dropdown', [MediaCategoryController::class, 'dropdown'])->name('admin.media_categories.dropdown');
      Route::post('/', [MediaCategoryController::class, 'store'])->name('admin.media_categories.store');
      Route::get('/{id}', [MediaCategoryController::class, 'show'])->name('admin.media_categories.show');
      Route::post('/{id}/update', [MediaCategoryController::class, 'update'])->name('admin.media_categories.update');
      Route::put('/{id}', [MediaCategoryController::class, 'update'])->name('admin.media_categories.put_update');
      Route::post('/{id}/status', [MediaCategoryController::class, 'updateStatus'])->name('admin.media_categories.status');
      Route::post('/{id}/display-home', [MediaCategoryController::class, 'updateDisplayOnHome'])->name('admin.media_categories.display_home');
     });

    //media galleries
     Route::prefix('media-galleries')->group(function () {
      Route::get('/', [MediaGalleryController::class, 'index'])->name('admin.media_galleries.index');
      Route::post('/', [MediaGalleryController::class, 'store'])->name('admin.media_galleries.store');
      Route::post('/{id}/update', [MediaGalleryController::class, 'update'])->name('admin.media_galleries.update');
      Route::delete('/{id}', [MediaGalleryController::class, 'destroy'])->name('admin.media_galleries.destroy');
     });

    //noticeboard categories
     Route::prefix('noticeboard-categories')->group(function () {
      Route::get('/', [NoticeboardCategoryController::class, 'index'])->name('admin.noticeboard_categories.index');
      Route::post('/', [NoticeboardCategoryController::class, 'store'])->name('admin.noticeboard_categories.store');
      Route::get('/dropdown', [NoticeboardCategoryController::class, 'dropdown'])->name('admin.noticeboard_categories.dropdown');
      Route::get('/{id}', [NoticeboardCategoryController::class, 'show'])->name('admin.noticeboard_categories.show');
      Route::post('/{id}/update', [NoticeboardCategoryController::class, 'update'])->name('admin.noticeboard_categories.update');
      Route::put('/{id}', [NoticeboardCategoryController::class, 'update'])->name('admin.noticeboard_categories.put_update');
      Route::post('/{id}/status', [NoticeboardCategoryController::class, 'updateStatus'])->name('admin.noticeboard_categories.status');
      Route::post('/{id}/display-home', [NoticeboardCategoryController::class, 'updateDisplayOnHome'])->name('admin.noticeboard_categories.display_home');
     });

    // Translations
    Route::prefix('translations')->group(function () {
        Route::get('/', [TranslationController::class, 'index'])->name('admin.translations.index');
        Route::post('/', [TranslationController::class, 'store'])->name('admin.translations.store');
        Route::post('/create', [TranslationController::class, 'store'])->name('admin.translations.create');
        Route::get('/{key_id}', [TranslationController::class, 'show'])->name('admin.translations.show');
        Route::post('/update', [TranslationController::class, 'update'])->name('admin.translations.update');
        Route::post('/{key_id}/update', [TranslationController::class, 'updateSingle'])->name('admin.translations.update_single');
    });

    // Client Queries
    Route::prefix('client-queries')->group(function () {
        Route::get('/', [ClientQueryController::class, 'index'])->name('admin.client_queries.index');
        Route::get('/status-counts', [ClientQueryController::class, 'statusCounts'])->name('admin.client_queries.counts');
        Route::get('/{id}', [ClientQueryController::class, 'show'])->name('admin.client_queries.show');
        Route::post('/{id}/status', [ClientQueryController::class, 'updateStatus'])->name('admin.client_queries.status');
        Route::post('/{id}/remark', [ClientQueryController::class, 'addRemark'])->name('admin.client_queries.remark');
        Route::post('/{id}/delete', [ClientQueryController::class, 'destroy'])->name('admin.client_queries.destroy');
    });

    Route::prefix('client_queries')->group(function () {
        Route::get('/', [ClientQueryController::class, 'index']);
        Route::get('/status-counts', [ClientQueryController::class, 'statusCounts']);
        Route::get('/{id}', [ClientQueryController::class, 'show']);
        Route::post('/{id}/status', [ClientQueryController::class, 'updateStatus']);
        Route::post('/{id}/remark', [ClientQueryController::class, 'addRemark']);
        Route::post('/{id}/delete', [ClientQueryController::class, 'destroy']);
    });

});
