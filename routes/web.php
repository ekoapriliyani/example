<?php

use App\Http\Controllers\IncomingBahanBakuController;
use App\Http\Controllers\IncomingProjectController;
use App\Http\Controllers\IncomingPvcHdpeController;
use App\Http\Controllers\IncomingWireRopeController;
use App\Http\Controllers\InspeksiBendingController;
use App\Http\Controllers\InspeksiChainlinkController;
use App\Http\Controllers\InspeksiChainlinkFgController;
use App\Http\Controllers\InspeksiChainlinkWipController;
use App\Http\Controllers\InspeksiCtController;
use App\Http\Controllers\InspeksiCtFgController;
use App\Http\Controllers\InspeksiCtWipController;
use App\Http\Controllers\InspeksiFencingController;
use App\Http\Controllers\InspeksiFencingFgController;
use App\Http\Controllers\InspeksiFencingWipController;
use App\Http\Controllers\InspeksiGabionanyamController;
use App\Http\Controllers\InspeksiGabionanyamFgController;
use App\Http\Controllers\InspeksiGabionanyamFgHandlingController;
use App\Http\Controllers\InspeksiGabionanyamWipController;
use App\Http\Controllers\InspeksiGabionframeController;
use App\Http\Controllers\InspeksiGabionframeFgController;
use App\Http\Controllers\InspeksiGabionframeFgHandlingController;
use App\Http\Controllers\InspeksiGabionframeWipController;
use App\Http\Controllers\InspeksiGabionpackingController;
use App\Http\Controllers\InspeksiGabionpackingFgController;
use App\Http\Controllers\InspeksiGabionrakitController;
use App\Http\Controllers\InspeksiGabionrakitFgController;
use App\Http\Controllers\InspeksiGabionrakitFgHandlingController;
use App\Http\Controllers\InspeksiGabionrakitWipController;
use App\Http\Controllers\InspeksiKawatDuriController;
use App\Http\Controllers\InspeksiKawatDuriFgController;
use App\Http\Controllers\InspeksiKawatDuriWipController;
use App\Http\Controllers\InspeksiKlipController;
use App\Http\Controllers\InspeksiKlipWipController;
use App\Http\Controllers\InspeksiPoundController;
use App\Http\Controllers\InspeksiPoundWipController;
use App\Http\Controllers\InspeksiPvcController;
use App\Http\Controllers\InspeksiPvcWipController;
use App\Http\Controllers\InspeksiRazorpackingController;
use App\Http\Controllers\InspeksiRazorpackingFgController;
use App\Http\Controllers\InspeksiShearingController;
use App\Http\Controllers\InspeksiShearingFgController;
use App\Http\Controllers\InspeksiShearingFgHandlingController;
use App\Http\Controllers\InspeksiShearingWipController;
use App\Http\Controllers\InspeksiSlittingController;
use App\Http\Controllers\InspeksiSlittingWipController;
use App\Http\Controllers\InspeksiWfController;
use App\Http\Controllers\InspeksiWfWipController;
use App\Http\Controllers\InspeksiWmController;
use App\Http\Controllers\InspeksiWmFgController;
use App\Http\Controllers\InspeksiWmFgHandlingController;
use App\Http\Controllers\InspeksiWmWipController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\LaporanIncomingController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MechanicalTestStandardController;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\OutgoingController;
use App\Http\Controllers\ProController;
use App\Http\Controllers\ProductCtController;
use App\Http\Controllers\ProductFencingController;
use App\Http\Controllers\ProductRazorController;
use App\Http\Controllers\ProductWmController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DaftarNgRejectController;
use App\Http\Controllers\LksController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceivingBiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SheetGalvanizeController;
use App\Http\Controllers\ShipmentBiController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\SubkonController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;





/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Artisan Command
|--------------------------------------------------------------------------
*/

Route::post('/sync-pro-reference', [DashboardController::class, 'syncPro'])
    ->middleware(['auth'])->name('sync.pro.reference');


/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::controller(ProfileController::class)->group(function () {

        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Daftar NG/REJECT
    |--------------------------------------------------------------------------
    */

    Route::get('/daftar-ng-reject', [DaftarNgRejectController::class, 'index'])
        ->name('daftar_ng_reject.index');

    Route::get('/daftar-ng-reject/export', [DaftarNgRejectController::class, 'export'])
        ->name('daftar_ng_reject.export');

    Route::get('/daftar-ng-reject/dashboard', [DaftarNgRejectController::class, 'dashboard'])
        ->name('daftar_ng_reject.dashboard');

    Route::get('/daftar-ng-reject/dashboard-data', [DaftarNgRejectController::class, 'dashboardData'])
        ->name('daftar_ng_reject.dashboard_data');


    /*
    |--------------------------------------------------------------------------
    | Export
    |--------------------------------------------------------------------------
    |
    | Dideklarasikan sebelum Route::resources agar tidak tertangkap oleh
    | route GET incomingbahanbaku/{incomingbahanbaku} (show).
    |
    */

    Route::get('incomingbahanbaku/export', [IncomingBahanBakuController::class, 'export'])
        ->name('incomingbahanbaku.export');


    /*
    |--------------------------------------------------------------------------
    | Laporan
    |--------------------------------------------------------------------------
    */

    Route::get('laporan/incoming', [LaporanIncomingController::class, 'index'])
        ->name('laporan.incoming');

    Route::get('laporan/incoming/export', [LaporanIncomingController::class, 'export'])
        ->name('laporan.incoming.export');


    /*
    |--------------------------------------------------------------------------
    | Master Resource
    |--------------------------------------------------------------------------
    */

    Route::resources([
        'productwm'          => ProductWmController::class,
        'productFencing'     => ProductFencingController::class,
        'productct'         => ProductCtController::class,
        'productRazor'       => ProductRazorController::class,
        'pro'                => ProController::class,
        'shipment'          => ShipmentController::class,
        'project'            => ProjectController::class,
        'incomingbahanbaku'  => IncomingBahanBakuController::class,
        'outgoing'  => OutgoingController::class,
        'incomingpvchdpe'    => IncomingPvcHdpeController::class,
        'incomingproject'    => IncomingProjectController::class,
        'incomingwirerope'   => IncomingWireRopeController::class,
        'sheetgalvanize'     => SheetGalvanizeController::class,
        'lab'                => LabController::class,

        'inspeksi_wm'        => InspeksiWmController::class,
        'inspeksi_ct'        => InspeksiCtController::class,
        'inspeksi_fencing'   => InspeksiFencingController::class,
        'inspeksi_wf'   => InspeksiWfController::class,
        'inspeksi_shearing'   => InspeksiShearingController::class,
        'inspeksi_gabionframe'   => InspeksiGabionframeController::class,
        'inspeksi_gabionanyam'   => InspeksiGabionanyamController::class,
        'inspeksi_gabionrakit'   => InspeksiGabionrakitController::class,
        'inspeksi_kawat_duri' => InspeksiKawatDuriController::class,
        'inspeksi_pvc' => InspeksiPvcController::class,
        'inspeksi_chainlink' => InspeksiChainlinkController::class,
        'inspeksi_slitting' => InspeksiSlittingController::class,
        'inspeksi_pound' => InspeksiPoundController::class,
        'inspeksi_klip' => InspeksiKlipController::class,
        'inspeksi_razorpacking' => InspeksiRazorpackingController::class,
        'inspeksi_gabionpacking' => InspeksiGabionpackingController::class,
    ]);


    /*
    |--------------------------------------------------------------------------
    | Import
    |--------------------------------------------------------------------------
    */

    Route::post('pro/import', [ProController::class, 'import'])
        ->name('pro.import');

    Route::post('project/import', [ProjectController::class, 'import'])
        ->name('project.import');

    /*
    |--------------------------------------------------------------------------
    | Shipment BI (Sybase)
    |--------------------------------------------------------------------------
    */

    Route::get('shipment-bi', [ShipmentBiController::class, 'index'])
        ->name('shipment_bi.index');

    /*
    |--------------------------------------------------------------------------
    | Receiving BI (Sybase)
    |--------------------------------------------------------------------------
    */

    Route::get('receiving-bi', [ReceivingBiController::class, 'index'])
        ->name('receiving_bi.index');


    /*
    |--------------------------------------------------------------------------
    | PRO Detail
    |--------------------------------------------------------------------------
    */

    Route::get('/pro/{id}/detail', [InspeksiWmController::class, 'getProDetail'])
        ->name('pros.detail');


    /*
    |--------------------------------------------------------------------------
    | WM
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_wm/{inspeksi_wm}/wip', [InspeksiWmWipController::class, 'create'])
        ->name('inspeksi_wm.wip');

    Route::post('/inspeksi_wm/wip', [InspeksiWmWipController::class, 'store'])
        ->name('inspeksi_wm_wip.store');

    Route::get('insepeksi_wm/wip/{wip}/edit', [InspeksiWmWipController::class, 'edit'])
        ->name('inspeksi_wm_wip.edit');

    Route::put('insepeksi_wm/wip/{wip}', [InspeksiWmWipController::class, 'update'])
        ->name('inspeksi_wm_wip.update');

    Route::delete('insepeksi_wm/wip/{wip}', [InspeksiWmWipController::class, 'destroy'])
        ->name('inspeksi_wm_wip.destroy');

    // FG
    Route::get('/inspeksi_wm/{inspeksi_wm}/fg', [InspeksiWmFgController::class, 'create'])
        ->name('inspeksi_wm.fg');

    Route::post('/inspeksi_wm/fg', [InspeksiWmFgController::class, 'store'])
        ->name('inspeksi_wm_fg.store');

    Route::get('insepeksi_wm/fg/{fg}/edit', [InspeksiWmFgController::class, 'edit'])
        ->name('inspeksi_wm_fg.edit');

    Route::put('insepeksi_wm/fg/{fg}', [InspeksiWmFgController::class, 'update'])
        ->name('inspeksi_wm_fg.update');

    Route::delete('insepeksi_wm/fg/{fg}', [InspeksiWmFgController::class, 'destroy'])
        ->name('inspeksi_wm_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_wm/fg/{fg}/qrcode', [InspeksiWmFgController::class, 'printQrcode'])
        ->name('inspeksi_wm_fg.qrcode');

    // FG Handling
    Route::post('inspeksi_wm/fg/{fg}/handling', [InspeksiWmFgHandlingController::class, 'store'])
        ->name('inspeksi_wm_fg_handling.store');

    Route::delete('inspeksi_wm/fg/{fg}/handling/{handling}', [InspeksiWmFgHandlingController::class, 'destroy'])
        ->name('inspeksi_wm_fg_handling.destroy');

    /*
    |--------------------------------------------------------------------------
    | CTCL
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_ct/{inspeksi_ct}/wip', [InspeksiCtWipController::class, 'create'])
        ->name('inspeksi_ct.wip');

    Route::post('/inspeksi_ct/wip', [InspeksiCtWipController::class, 'store'])
        ->name('inspeksi_ct_wip.store');

    Route::get('insepeksi_ct/wip/{wip}/edit', [InspeksiCtWipController::class, 'edit'])
        ->name('inspeksi_ct_wip.edit');

    Route::put('insepeksi_ct/wip/{wip}', [InspeksiCtWipController::class, 'update'])
        ->name('inspeksi_ct_wip.update');

    Route::delete('insepeksi_ct/wip/{wip}', [InspeksiCtWipController::class, 'destroy'])
        ->name('inspeksi_ct_wip.destroy');

    // FG
    Route::get('/inspeksi_ct/{inspeksi_ct}/fg', [InspeksiCtFgController::class, 'create'])
        ->name('inspeksi_ct.fg');

    Route::post('/inspeksi_ct/fg', [InspeksiCtFgController::class, 'store'])
        ->name('inspeksi_ct_fg.store');

    Route::get('insepeksi_ct/fg/{fg}/edit', [InspeksiCtFgController::class, 'edit'])
        ->name('inspeksi_ct_fg.edit');

    Route::put('insepeksi_ct/fg/{fg}', [InspeksiCtFgController::class, 'update'])
        ->name('inspeksi_ct_fg.update');

    Route::delete('insepeksi_ct/fg/{fg}', [InspeksiCtFgController::class, 'destroy'])
        ->name('inspeksi_ct_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_ct/fg/{fg}/qrcode', [InspeksiCtFgController::class, 'printQrcode'])
        ->name('inspeksi_ct_fg.qrcode');




    /*
    |--------------------------------------------------------------------------
    | Fencing
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_fencing/{inspeksi_fencing}/wip', [InspeksiFencingWipController::class, 'create'])
        ->name('inspeksi_fencing.wip');

    Route::post('/inspeksi_fencing/wip', [InspeksiFencingWipController::class, 'store'])
        ->name('inspeksi_fencing_wip.store');

    Route::get('insepeksi_fencing/wip/{wip}/edit', [InspeksiFencingWipController::class, 'edit'])
        ->name('inspeksi_fencing_wip.edit');

    Route::put('insepeksi_fencing/wip/{wip}', [InspeksiFencingWipController::class, 'update'])
        ->name('inspeksi_fencing_wip.update');

    Route::delete('insepeksi_fencing/wip/{wip}', [InspeksiFencingWipController::class, 'destroy'])
        ->name('inspeksi_fencing_wip.destroy');

    // FG
    Route::get('/inspeksi_fencing/{inspeksi_fencing}/fg', [InspeksiFencingFgController::class, 'create'])
        ->name('inspeksi_fencing.fg');

    Route::post('/inspeksi_fencing/fg', [InspeksiFencingFgController::class, 'store'])
        ->name('inspeksi_fencing_fg.store');

    Route::get('insepeksi_fencing/fg/{fg}/edit', [InspeksiFencingFgController::class, 'edit'])
        ->name('inspeksi_fencing_fg.edit');

    Route::put('insepeksi_fencing/fg/{fg}', [InspeksiFencingFgController::class, 'update'])
        ->name('inspeksi_fencing_fg.update');

    Route::delete('insepeksi_fencing/fg/{fg}', [InspeksiFencingFgController::class, 'destroy'])
        ->name('inspeksi_fencing_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_fencing/fg/{fg}/qrcode', [InspeksiFencingFgController::class, 'printQrcode'])
        ->name('inspeksi_fencing_fg.qrcode');



    /*
    |--------------------------------------------------------------------------
    | WF
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_wf/{inspeksi_wf}/wip', [InspeksiWfWipController::class, 'create'])
        ->name('inspeksi_wf.wip');

    Route::post('/inspeksi_wf/wip', [InspeksiWfWipController::class, 'store'])
        ->name('inspeksi_wf_wip.store');

    Route::get('insepeksi_wf/wip/{wip}/edit', [InspeksiWfWipController::class, 'edit'])
        ->name('inspeksi_wf_wip.edit');

    Route::put('insepeksi_wf/wip/{wip}', [InspeksiWfWipController::class, 'update'])
        ->name('inspeksi_wf_wip.update');

    Route::delete('insepeksi_wf/wip/{wip}', [InspeksiWfWipController::class, 'destroy'])
        ->name('inspeksi_wf_wip.destroy');


    /*
    |--------------------------------------------------------------------------
    | PVC
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_pvc/{inspeksi_pvc}/wip', [InspeksiPvcWipController::class, 'create'])
        ->name('inspeksi_pvc.wip');

    Route::post('/inspeksi_pvc/wip', [InspeksiPvcWipController::class, 'store'])
        ->name('inspeksi_pvc_wip.store');

    Route::get('insepeksi_pvc/wip/{wip}/edit', [InspeksiPvcWipController::class, 'edit'])
        ->name('inspeksi_pvc_wip.edit');

    Route::put('insepeksi_pvc/wip/{wip}', [InspeksiPvcWipController::class, 'update'])
        ->name('inspeksi_pvc_wip.update');

    Route::delete('insepeksi_pvc/wip/{wip}', [InspeksiPvcWipController::class, 'destroy'])
        ->name('inspeksi_pvc_wip.destroy');




    /*
    |--------------------------------------------------------------------------
    | Shearing
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_shearing/{inspeksi_shearing}/wip', [InspeksiShearingWipController::class, 'create'])
        ->name('inspeksi_shearing.wip');

    Route::post('/inspeksi_shearing/wip', [InspeksiShearingWipController::class, 'store'])
        ->name('inspeksi_shearing_wip.store');

    Route::get('insepeksi_shearing/wip/{wip}/edit', [InspeksiShearingWipController::class, 'edit'])
        ->name('inspeksi_shearing_wip.edit');

    Route::put('insepeksi_shearing/wip/{wip}', [InspeksiShearingWipController::class, 'update'])
        ->name('inspeksi_shearing_wip.update');

    Route::delete('insepeksi_shearing/wip/{wip}', [InspeksiShearingWipController::class, 'destroy'])
        ->name('inspeksi_shearing_wip.destroy');

    // FG
    Route::get('/inspeksi_shearing/{inspeksi_shearing}/fg', [InspeksiShearingFgController::class, 'create'])
        ->name('inspeksi_shearing.fg');

    Route::post('/inspeksi_shearing/fg', [InspeksiShearingFgController::class, 'store'])
        ->name('inspeksi_shearing_fg.store');

    Route::get('insepeksi_shearing/fg/{fg}/edit', [InspeksiShearingFgController::class, 'edit'])
        ->name('inspeksi_shearing_fg.edit');

    Route::put('insepeksi_shearing/fg/{fg}', [InspeksiShearingFgController::class, 'update'])
        ->name('inspeksi_shearing_fg.update');

    Route::delete('insepeksi_shearing/fg/{fg}', [InspeksiShearingFgController::class, 'destroy'])
        ->name('inspeksi_shearing_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_shearing/fg/{fg}/qrcode', [InspeksiShearingFgController::class, 'printQrcode'])
        ->name('inspeksi_shearing_fg.qrcode');

    // FG Handling
    Route::post('inspeksi_shearing/fg/{fg}/handling', [InspeksiShearingFgHandlingController::class, 'store'])
        ->name('inspeksi_shearing_fg_handling.store');

    Route::delete('inspeksi_shearing/fg/{fg}/handling/{handling}', [InspeksiShearingFgHandlingController::class, 'destroy'])
        ->name('inspeksi_shearing_fg_handling.destroy');


    /*
    |--------------------------------------------------------------------------
    | Gabionframe
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_gabionframe/{inspeksi_gabionframe}/wip', [InspeksiGabionframeWipController::class, 'create'])
        ->name('inspeksi_gabionframe.wip');

    Route::post('/inspeksi_gabionframe/wip', [InspeksiGabionframeWipController::class, 'store'])
        ->name('inspeksi_gabionframe_wip.store');

    Route::get('insepeksi_gabionframe/wip/{wip}/edit', [InspeksiGabionframeWipController::class, 'edit'])
        ->name('inspeksi_gabionframe_wip.edit');

    Route::put('insepeksi_gabionframe/wip/{wip}', [InspeksiGabionframeWipController::class, 'update'])
        ->name('inspeksi_gabionframe_wip.update');

    Route::delete('insepeksi_gabionframe/wip/{wip}', [InspeksiGabionframeWipController::class, 'destroy'])
        ->name('inspeksi_gabionframe_wip.destroy');

    // FG
    Route::get('/inspeksi_gabionframe/{inspeksi_gabionframe}/fg', [InspeksiGabionframeFgController::class, 'create'])
        ->name('inspeksi_gabionframe.fg');

    Route::post('/inspeksi_gabionframe/fg', [InspeksiGabionframeFgController::class, 'store'])
        ->name('inspeksi_gabionframe_fg.store');

    Route::get('insepeksi_gabionframe/fg/{fg}/edit', [InspeksiGabionframeFgController::class, 'edit'])
        ->name('inspeksi_gabionframe_fg.edit');

    Route::put('insepeksi_gabionframe/fg/{fg}', [InspeksiGabionframeFgController::class, 'update'])
        ->name('inspeksi_gabionframe_fg.update');

    Route::delete('insepeksi_gabionframe/fg/{fg}', [InspeksiGabionframeFgController::class, 'destroy'])
        ->name('inspeksi_gabionframe_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_gabionframe/fg/{fg}/qrcode', [InspeksiGabionframeFgController::class, 'printQrcode'])
        ->name('inspeksi_gabionframe_fg.qrcode');

    // FG Handling
    Route::post('inspeksi_gabionframe/fg/{fg}/handling', [InspeksiGabionframeFgHandlingController::class, 'store'])
        ->name('inspeksi_gabionframe_fg_handling.store');

    Route::delete('inspeksi_gabionframe/fg/{fg}/handling/{handling}', [InspeksiGabionframeFgHandlingController::class, 'destroy'])
        ->name('inspeksi_gabionframe_fg_handling.destroy');



    /*
    |--------------------------------------------------------------------------
    | Gabionanyam
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_gabionanyam/{inspeksi_gabionanyam}/wip', [InspeksiGabionanyamWipController::class, 'create'])
        ->name('inspeksi_gabionanyam.wip');

    Route::post('/inspeksi_gabionanyam/wip', [InspeksiGabionanyamWipController::class, 'store'])
        ->name('inspeksi_gabionanyam_wip.store');

    Route::get('insepeksi_gabionanyam/wip/{wip}/edit', [InspeksiGabionanyamWipController::class, 'edit'])
        ->name('inspeksi_gabionanyam_wip.edit');

    Route::put('insepeksi_gabionanyam/wip/{wip}', [InspeksiGabionanyamWipController::class, 'update'])
        ->name('inspeksi_gabionanyam_wip.update');

    Route::delete('insepeksi_gabionanyam/wip/{wip}', [InspeksiGabionanyamWipController::class, 'destroy'])
        ->name('inspeksi_gabionanyam_wip.destroy');

    // FG
    Route::get('/inspeksi_gabionanyam/{inspeksi_gabionanyam}/fg', [InspeksiGabionanyamFgController::class, 'create'])
        ->name('inspeksi_gabionanyam.fg');

    Route::post('/inspeksi_gabionanyam/fg', [InspeksiGabionanyamFgController::class, 'store'])
        ->name('inspeksi_gabionanyam_fg.store');

    Route::get('insepeksi_gabionanyam/fg/{fg}/edit', [InspeksiGabionanyamFgController::class, 'edit'])
        ->name('inspeksi_gabionanyam_fg.edit');

    Route::put('insepeksi_gabionanyam/fg/{fg}', [InspeksiGabionanyamFgController::class, 'update'])
        ->name('inspeksi_gabionanyam_fg.update');

    Route::delete('insepeksi_gabionanyam/fg/{fg}', [InspeksiGabionanyamFgController::class, 'destroy'])
        ->name('inspeksi_gabionanyam_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_gabionanyam/fg/{fg}/qrcode', [InspeksiGabionanyamFgController::class, 'printQrcode'])
        ->name('inspeksi_gabionanyam_fg.qrcode');

    // FG Handling
    Route::post('inspeksi_gabionanyam/fg/{fg}/handling', [InspeksiGabionanyamFgHandlingController::class, 'store'])
        ->name('inspeksi_gabionanyam_fg_handling.store');

    Route::delete('inspeksi_gabionanyam/fg/{fg}/handling/{handling}', [InspeksiGabionanyamFgHandlingController::class, 'destroy'])
        ->name('inspeksi_gabionanyam_fg_handling.destroy');


    /*
    |--------------------------------------------------------------------------
    | Gabionrakit
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_gabionrakit/{inspeksi_gabionrakit}/wip', [InspeksiGabionrakitWipController::class, 'create'])
        ->name('inspeksi_gabionrakit.wip');

    Route::post('/inspeksi_gabionrakit/wip', [InspeksiGabionrakitWipController::class, 'store'])
        ->name('inspeksi_gabionrakit_wip.store');

    Route::get('insepeksi_gabionrakit/wip/{wip}/edit', [InspeksiGabionrakitWipController::class, 'edit'])
        ->name('inspeksi_gabionrakit_wip.edit');

    Route::put('insepeksi_gabionrakit/wip/{wip}', [InspeksiGabionrakitWipController::class, 'update'])
        ->name('inspeksi_gabionrakit_wip.update');

    Route::delete('insepeksi_gabionrakit/wip/{wip}', [InspeksiGabionrakitWipController::class, 'destroy'])
        ->name('inspeksi_gabionrakit_wip.destroy');

    // FG
    Route::get('/inspeksi_gabionrakit/{inspeksi_gabionrakit}/fg', [InspeksiGabionrakitFgController::class, 'create'])
        ->name('inspeksi_gabionrakit.fg');

    Route::post('/inspeksi_gabionrakit/fg', [InspeksiGabionrakitFgController::class, 'store'])
        ->name('inspeksi_gabionrakit_fg.store');

    Route::get('insepeksi_gabionrakit/fg/{fg}/edit', [InspeksiGabionrakitFgController::class, 'edit'])
        ->name('inspeksi_gabionrakit_fg.edit');

    Route::put('insepeksi_gabionrakit/fg/{fg}', [InspeksiGabionrakitFgController::class, 'update'])
        ->name('inspeksi_gabionrakit_fg.update');

    Route::delete('insepeksi_gabionrakit/fg/{fg}', [InspeksiGabionrakitFgController::class, 'destroy'])
        ->name('inspeksi_gabionrakit_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_gabionrakit/fg/{fg}/qrcode', [InspeksiGabionrakitFgController::class, 'printQrcode'])
        ->name('inspeksi_gabionrakit_fg.qrcode');

    // FG Handling
    Route::post('inspeksi_gabionrakit/fg/{fg}/handling', [InspeksiGabionrakitFgHandlingController::class, 'store'])
        ->name('inspeksi_gabionrakit_fg_handling.store');

    Route::delete('inspeksi_gabionrakit/fg/{fg}/handling/{handling}', [InspeksiGabionrakitFgHandlingController::class, 'destroy'])
        ->name('inspeksi_gabionrakit_fg_handling.destroy');




    /*
    |--------------------------------------------------------------------------
    | Slitting
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_slitting/{inspeksi_slitting}/wip', [InspeksiSlittingWipController::class, 'create'])
        ->name('inspeksi_slitting.wip');

    Route::post('/inspeksi_slitting/wip', [InspeksiSlittingWipController::class, 'store'])
        ->name('inspeksi_slitting_wip.store');

    Route::get('insepeksi_slitting/wip/{wip}/edit', [InspeksiSlittingWipController::class, 'edit'])
        ->name('inspeksi_slitting_wip.edit');


    Route::put('inspeksi_slitting/wip/{wip}', [InspeksiSlittingWipController::class, 'update'])
        ->name('inspeksi_slitting_wip.update');

    Route::delete('/inspeksi_slitting/wip/{id}', [InspeksiSlittingWipController::class, 'destroy'])
        ->name('inspeksi_slitting_wip.destroy');



    /*
    |--------------------------------------------------------------------------
    | Pound
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_pound/{inspeksi_pound}/wip', [InspeksiPoundWipController::class, 'create'])
        ->name('inspeksi_pound.wip');

    Route::post('/inspeksi_pound/wip', [InspeksiPoundWipController::class, 'store'])
        ->name('inspeksi_pound_wip.store');

    Route::get('insepeksi_pound/wip/{wip}/edit', [InspeksiPoundWipController::class, 'edit'])
        ->name('inspeksi_pound_wip.edit');


    Route::put('inspeksi_pound/wip/{wip}', [InspeksiPoundWipController::class, 'update'])
        ->name('inspeksi_pound_wip.update');

    Route::delete('/inspeksi_pound/wip/{id}', [InspeksiPoundWipController::class, 'destroy'])
        ->name('inspeksi_pound_wip.destroy');



    /*
    |--------------------------------------------------------------------------
    | Klip
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_klip/{inspeksi_klip}/wip', [InspeksiKlipWipController::class, 'create'])
        ->name('inspeksi_klip.wip');

    Route::post('/inspeksi_klip/wip', [InspeksiKlipWipController::class, 'store'])
        ->name('inspeksi_klip_wip.store');

    Route::get('insepeksi_klip/wip/{wip}/edit', [InspeksiKlipWipController::class, 'edit'])
        ->name('inspeksi_klip_wip.edit');


    Route::put('inspeksi_klip/wip/{wip}', [InspeksiKlipWipController::class, 'update'])
        ->name('inspeksi_klip_wip.update');

    Route::delete('/inspeksi_klip/wip/{id}', [InspeksiKlipWipController::class, 'destroy'])
        ->name('inspeksi_klip_wip.destroy');


    /*
    |--------------------------------------------------------------------------
    | Razorpacking
    |--------------------------------------------------------------------------
    */

    // FG
    Route::get('/inspeksi_razorpacking/{inspeksi_razorpacking}/fg', [InspeksiRazorpackingFgController::class, 'create'])
        ->name('inspeksi_razorpacking.fg');

    Route::post('/inspeksi_razorpacking/fg', [InspeksiRazorpackingFgController::class, 'store'])
        ->name('inspeksi_razorpacking_fg.store');

    Route::get('insepeksi_razorpacking/fg/{fg}/edit', [InspeksiRazorpackingFgController::class, 'edit'])
        ->name('inspeksi_razorpacking_fg.edit');

    Route::put('insepeksi_razorpacking/fg/{fg}', [InspeksiRazorpackingFgController::class, 'update'])
        ->name('inspeksi_razorpacking_fg.update');

    Route::delete('insepeksi_razorpacking/fg/{fg}', [InspeksiRazorpackingFgController::class, 'destroy'])
        ->name('inspeksi_razorpacking_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_razorpacking/fg/{fg}/qrcode', [InspeksiRazorpackingFgController::class, 'printQrcode'])
        ->name('inspeksi_razorpacking_fg.qrcode');



    /*
    |--------------------------------------------------------------------------
    | Gabionpacking
    |--------------------------------------------------------------------------
    */

    // FG
    Route::get('/inspeksi_gabionpacking/{inspeksi_gabionpacking}/fg', [InspeksiGabionpackingFgController::class, 'create'])
        ->name('inspeksi_gabionpacking.fg');

    Route::post('/inspeksi_gabionpacking/fg', [InspeksiGabionpackingFgController::class, 'store'])
        ->name('inspeksi_gabionpacking_fg.store');

    Route::get('insepeksi_gabionpacking/fg/{fg}/edit', [InspeksiGabionpackingFgController::class, 'edit'])
        ->name('inspeksi_gabionpacking_fg.edit');

    Route::put('insepeksi_gabionpacking/fg/{fg}', [InspeksiGabionpackingFgController::class, 'update'])
        ->name('inspeksi_gabionpacking_fg.update');

    Route::delete('insepeksi_gabionpacking/fg/{fg}', [InspeksiGabionpackingFgController::class, 'destroy'])
        ->name('inspeksi_gabionpacking_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_gabionpacking/fg/{fg}/qrcode', [InspeksiGabionpackingFgController::class, 'printQrcode'])
        ->name('inspeksi_gabionpacking_fg.qrcode');




    /*
    |--------------------------------------------------------------------------
    | Kawat Duri
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_kawat_duri/{inspeksi_kawat_duri}/wip', [InspeksiKawatDuriWipController::class, 'create'])
        ->name('inspeksi_kawat_duri.wip');

    Route::post('/inspeksi_kawat_duri/wip', [InspeksiKawatDuriWipController::class, 'store'])
        ->name('inspeksi_kawat_duri_wip.store');

    Route::get('inspeksi_kawat_duri/wip/{wip}/edit', [InspeksiKawatDuriWipController::class, 'edit'])
        ->name('inspeksi_kawat_duri_wip.edit');

    Route::put('inspeksi_kawat_duri/wip/{wip}', [InspeksiKawatDuriWipController::class, 'update'])
        ->name('inspeksi_kawat_duri_wip.update');

    Route::delete('/inspeksi_kawat_duri/wip/{id}', [InspeksiKawatDuriWipController::class, 'destroy'])
        ->name('inspeksi_kawat_duri_wip.destroy');

    // FG
    Route::get('/inspeksi_kawat_duri/{inspeksi_kawat_duri}/fg', [InspeksiKawatDuriFgController::class, 'create'])
        ->name('inspeksi_kawat_duri.fg');

    Route::post('/inspeksi_kawat_duri/fg', [InspeksiKawatDuriFgController::class, 'store'])
        ->name('inspeksi_kawat_duri_fg.store');

    Route::get('insepeksi_kawat_duri/fg/{fg}/edit', [InspeksiKawatDuriFgController::class, 'edit'])
        ->name('inspeksi_kawat_duri_fg.edit');

    Route::put('insepeksi_kawat_duri/fg/{fg}', [InspeksiKawatDuriFgController::class, 'update'])
        ->name('inspeksi_kawat_duri_fg.update');

    Route::delete('insepeksi_kawat_duri/fg/{fg}', [InspeksiKawatDuriFgController::class, 'destroy'])
        ->name('inspeksi_kawat_duri_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_kawat_duri/fg/{fg}/qrcode', [InspeksiKawatDuriFgController::class, 'printQrcode'])
        ->name('inspeksi_kawat_duri_fg.qrcode');


    /*
    |--------------------------------------------------------------------------
    | Chainlink
    |--------------------------------------------------------------------------
    */

    // WIP
    Route::get('/inspeksi_chainlink/{inspeksi_chainlink}/wip', [InspeksiChainlinkWipController::class, 'create'])
        ->name('inspeksi_chainlink.wip');

    Route::post('/inspeksi_chainlink/wip', [InspeksiChainlinkWipController::class, 'store'])
        ->name('inspeksi_chainlink_wip.store');

    Route::get('inspeksi_chainlink/wip/{wip}/edit', [InspeksiChainlinkWipController::class, 'edit'])
        ->name('inspeksi_chainlink_wip.edit');

    Route::put('inspeksi_chainlink/wip/{wip}', [InspeksiChainlinkWipController::class, 'update'])
        ->name('inspeksi_chainlink_wip.update');

    Route::delete('/inspeksi_chainlink/wip/{id}', [InspeksiChainlinkWipController::class, 'destroy'])
        ->name('inspeksi_chainlink_wip.destroy');

    // FG
    Route::get('/inspeksi_chainlink/{inspeksi_chainlink}/fg', [InspeksiChainlinkFgController::class, 'create'])
        ->name('inspeksi_chainlink.fg');

    Route::post('/inspeksi_chainlink/fg', [InspeksiChainlinkFgController::class, 'store'])
        ->name('inspeksi_chainlink_fg.store');

    Route::get('insepeksi_chainlink/fg/{fg}/edit', [InspeksiChainlinkFgController::class, 'edit'])
        ->name('inspeksi_chainlink_fg.edit');

    Route::put('insepeksi_chainlink/fg/{fg}', [InspeksiChainlinkFgController::class, 'update'])
        ->name('inspeksi_chainlink_fg.update');

    Route::delete('insepeksi_chainlink/fg/{fg}', [InspeksiChainlinkFgController::class, 'destroy'])
        ->name('inspeksi_chainlink_fg.destroy');

    // FG QR Code
    Route::get('inspeksi_chainlink/fg/{fg}/qrcode', [InspeksiChainlinkFgController::class, 'printQrcode'])
        ->name('inspeksi_chainlink_fg.qrcode');


    /*
    |--------------------------------------------------------------------------
    | Incoming Bahan Baku - Inspeksi
    |--------------------------------------------------------------------------
    */

    Route::controller(IncomingBahanBakuController::class)->group(function () {

        Route::get('incomingbahanbaku/{id}/inspeksi', 'createInspeksi')
            ->name('incomingbahanbaku.inspeksi');

        Route::post('incomingbahanbaku/{id}/inspeksi', 'storeInspeksi')
            ->name('incomingbahanbaku.inspeksi.store');

        Route::get(
            'incomingbahanbaku/{incomingbahanbaku}/inspeksi/{inspeksi}/edit',
            'editInspeksi'
        )->name('incomingbahanbaku.inspeksi.edit');

        Route::put(
            'incomingbahanbaku/{incomingbahanbaku}/inspeksi/{inspeksi}',
            'updateInspeksi'
        )->name('incomingbahanbaku.inspeksi.update');

        Route::delete(
            'incomingbahanbaku/inspeksi/{inspeksi}',
            'destroyInspeksi'
        )->name('incomingbahanbaku.inspeksi.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | Mechanical Test
    |--------------------------------------------------------------------------
    */

    Route::controller(MechanicalTestStandardController::class)->group(function () {

        Route::get(
            'incomingbahanbaku/{incomingbahanbaku}/mechanicaltest/standard',
            'edit'
        )->name('incomingbahanbaku.mechanical_test.standard.edit');

        Route::put(
            'incomingbahanbaku/{incomingbahanbaku}/mechanicaltest/standard',
            'update'
        )->name('incomingbahanbaku.mechanical_test.standard.update');
    });

    Route::controller(IncomingBahanBakuController::class)->group(function () {

        Route::get('incomingbahanbaku/{id}/mechanicaltest', 'createMechanicalTest')
            ->name('incomingbahanbaku.mechanicaltest');

        Route::post('incomingbahanbaku/{id}/mechanicaltest', 'storeMechanicalTest')
            ->name('incomingbahanbaku.mechanical_test.store');

        Route::get(
            'incomingbahanbaku/mechanicaltest/{mechanicalTest}/edit',
            'editMechanicalTest'
        )->name('incomingbahanbaku.mechanical_test.edit');

        Route::put(
            'incomingbahanbaku/mechanicaltest/{mechanicalTest}',
            'updateMechanicalTest'
        )->name('incomingbahanbaku.mechanical_test.update');

        Route::delete(
            'incomingbahanbaku/mechanicaltest/{mechanicalTest}',
            'destroyMechanicalTest'
        )->name('incomingbahanbaku.mechanical_test.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | Incoming Wire Rope - Inspeksi & Mechanical Test
    |--------------------------------------------------------------------------
    */

    Route::controller(IncomingWireRopeController::class)->group(function () {

        Route::get('incomingwirerope/{id}/inspeksi', 'createInspeksi')
            ->name('incomingwirerope.inspeksi.create');

        Route::post('incomingwirerope/{id}/inspeksi', 'storeInspeksi')
            ->name('incomingwirerope.inspeksi.store');

        Route::get(
            'incomingwirerope/{incomingwirerope}/inspeksi/{inspeksi}/edit',
            'editInspeksi'
        )->name('incomingwirerope.inspeksi.edit');

        Route::put(
            'incomingwirerope/{incomingwirerope}/inspeksi/{inspeksi}',
            'updateInspeksi'
        )->name('incomingwirerope.inspeksi.update');

        Route::delete(
            'incomingwirerope/inspeksi/{inspeksi}',
            'destroyInspeksi'
        )->name('incomingwirerope.inspeksi.destroy');

        Route::get('incomingwirerope/{id}/mechanicaltest', 'createMechanicalTest')
            ->name('incomingwirerope.mechanical_test.create');

        Route::post('incomingwirerope/{id}/mechanicaltest', 'storeMechanicalTest')
            ->name('incomingwirerope.mechanical_test.store');

        Route::get(
            'incomingwirerope/mechanicaltest/{inspeksi}/edit',
            'editMechanicalTest'
        )->name('incomingwirerope.mechanical_test.edit');

        Route::put(
            'incomingwirerope/mechanicaltest/{inspeksi}',
            'updateMechanicalTest'
        )->name('incomingwirerope.mechanical_test.update');

        Route::delete(
            'incomingwirerope/mechanicaltest/{inspeksi}',
            'destroyMechanicalTest'
        )->name('incomingwirerope.mechanical_test.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | Outgoing - Inspeksi
    |--------------------------------------------------------------------------
    */

    Route::controller(OutgoingController::class)->group(function () {

        Route::get('outgoing/{id}/inspeksi', 'createInspeksi')
            ->name('outgoing.inspeksi');

        Route::post('outgoing/{id}/inspeksi', 'storeInspeksi')
            ->name('outgoing.inspeksi.store');

        Route::get(
            'outgoing/{outgoing}/inspeksi/{inspeksi}/edit',
            'editInspeksi'
        )->name('outgoing.inspeksi.edit');

        Route::put(
            'outgoing/{outgoing}/inspeksi/{inspeksi}',
            'updateInspeksi'
        )->name('outgoing.inspeksi.update');

        Route::delete(
            'outgoing/inspeksi/{inspeksi}',
            'destroyInspeksi'
        )->name('outgoing.inspeksi.destroy');

        Route::post('outgoing/{id}/defect', 'storeDefect')
            ->name('outgoing.defect.store');

        Route::delete('outgoing/defect/{defect}', 'destroyDefect')
            ->name('outgoing.defect.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | Incoming PVC HDPE
    |--------------------------------------------------------------------------
    */

    Route::controller(IncomingPvcHdpeController::class)->group(function () {

        Route::get('incomingpvchdpe/{id}/inspeksi', 'createInspeksi')
            ->name('incomingpvchdpe.inspeksi');

        Route::post('incomingpvchdpe/{id}/inspeksi', 'storeInspeksi')
            ->name('incomingpvchdpe.inspeksi.store');

        Route::delete('/incomingpvchdpe/inspeksi/{id}', 'destroyInspeksi')
            ->name('incomingpvchdpe.inspeksi.destroy');

        // Rute untuk buka halaman form edit
        Route::get('/incomingpvchdpe/{incomingpvchdpe}/inspeksi/{inspeksi}/edit', [IncomingPvcHdpeController::class, 'editInspeksi'])
            ->name('incomingpvchdpe.inspeksi.edit');

        // Rute untuk memproses data update (gunakan PUT/PATCH)
        Route::put('/incomingpvchdpe/inspeksi/{id}', [IncomingPvcHdpeController::class, 'updateInspeksi'])
            ->name('incomingpvchdpe.inspeksi.update');

        Route::patch('/incomingpvchdpe/{id}/toggle-approval', [IncomingPvcHdpeController::class, 'toggleApproval'])
            ->name('incomingpvchdpe.toggle');
    });


    /*
    |--------------------------------------------------------------------------
    | Incoming Project
    |--------------------------------------------------------------------------
    */

    Route::controller(IncomingProjectController::class)->group(function () {

        Route::get('incomingproject/{id}/inspeksi', 'createInspeksi')
            ->name('incomingproject.inspeksi');

        Route::post('incomingproject/{id}/inspeksi', 'storeInspeksi')
            ->name('incomingproject.inspeksi.store');
    });


    /*
    |--------------------------------------------------------------------------
    | Sheet Galvanize
    |--------------------------------------------------------------------------
    */

    Route::controller(SheetGalvanizeController::class)->group(function () {

        Route::get('sheetgalvanize/{id}/inspeksi', 'createInspeksi')
            ->name('sheetgalvanize.inspeksi');

        Route::post('sheetgalvanize/{id}/inspeksi', 'storeInspeksi')
            ->name('sheetgalvanize.inspeksi.store');

        Route::delete('/sheetgalvanize/inspeksi/{id}', 'destroyInspeksi')
            ->name('sheetgalvanize.inspeksi.destroy');

        Route::get(
            'sheetgalvanize/inspeksi/{inspeksi}/edit',
            'editInspeksi'
        )->name('sheetgalvanize.inspeksi.edit');

        Route::put(
            'sheetgalvanize/inspeksi/{inspeksi}',
            'updateInspeksi'
        )->name('sheetgalvanize.inspeksi.update');

        Route::patch('/sheetgalvanize/{id}/toggle-approval', [SheetGalvanizeController::class, 'toggleApproval'])
            ->name('sheetgalvanize.toggle');
    });
});


/*
|--------------------------------------------------------------------------
| Role Access
|--------------------------------------------------------------------------
*/

Route::middleware([
    'role:supervisor,manager,administrator'
])->group(function () {

    Route::resources([
        'material' => MaterialController::class,
        'mesin'    => MesinController::class,
        'productwm' => ProductWmController::class,
        'productfencing' => ProductFencingController::class,
        'productrazor' => ProductRazorController::class,
        'supplier' => SupplierController::class,
        'subkon'   => SubkonController::class,
    ]);


    /*
    |--------------------------------------------------------------------------
    | Import
    |--------------------------------------------------------------------------
    */

    Route::post('material/import', [MaterialController::class, 'import'])
        ->name('material.import');

    Route::post('mesin/import', [MesinController::class, 'import'])
        ->name('mesin.import');

    Route::post('productwm/import', [ProductWmController::class, 'import'])
        ->name('productwm.import');

    Route::post('productfencing/import', [ProductFencingController::class, 'import'])
        ->name('productfencing.import');

    Route::post('productct/import', [ProductCtController::class, 'import'])
        ->name('productct.import');


    Route::post('productrazor/import', [ProductRazorController::class, 'import'])
        ->name('productrazor.import');

    Route::post('subkon/import', [SubkonController::class, 'import'])
        ->name('subkon.import');


    /*
    |--------------------------------------------------------------------------
    | Approval
    |--------------------------------------------------------------------------
    */

    Route::patch('/inspeksi-wm/{id}/toggle-approval', [InspeksiWmController::class, 'toggleApproval'])
        ->name('inspeksi-wm.toggle');

    Route::patch('/inspeksi-wf/{id}/toggle-approval', [InspeksiWfController::class, 'toggleApproval'])
        ->name('inspeksi-wf.toggle');

    Route::patch('/inspeksi-pvc/{id}/toggle-approval', [InspeksiPvcController::class, 'toggleApproval'])
        ->name('inspeksi-pvc.toggle');

    // Route::patch('/inspeksi-bending/{id}/toggle-approval', [InspeksiBendingController::class, 'toggleApproval'])
    //     ->name('inspeksi-bending.toggle');

    Route::patch('/inspeksi-fencing/{id}/toggle-approval', [InspeksiFencingController::class, 'toggleApproval'])
        ->name('inspeksi-fencing.toggle');

    Route::patch('/inspeksi-slitting/{id}/toggle-approval', [InspeksiSlittingController::class, 'toggleApproval'])
        ->name('inspeksi-slitting.toggle');

    Route::patch('/inspeksi-pound/{id}/toggle-approval', [InspeksiPoundController::class, 'toggleApproval'])
        ->name('inspeksi-pound.toggle');

    Route::patch('/inspeksi-klip/{id}/toggle-approval', [InspeksiKlipController::class, 'toggleApproval'])
        ->name('inspeksi-klip.toggle');

    Route::patch('/inspeksi-razorpacking/{id}/toggle-approval', [InspeksiRazorpackingController::class, 'toggleApproval'])
        ->name('inspeksi-razorpacking.toggle');

    Route::patch('/inspeksi-gabionpacking/{id}/toggle-approval', [InspeksiGabionpackingController::class, 'toggleApproval'])
        ->name('inspeksi-gabionpacking.toggle');


    Route::patch('/inspeksi-kawat-duri/{id}/toggle-approval', [InspeksiKawatDuriController::class, 'toggleApproval'])
        ->name('inspeksi-kawat-duri.toggle');


    Route::patch('/inspeksi-chainlink/{id}/toggle-approval', [InspeksiChainlinkController::class, 'toggleApproval'])
        ->name('inspeksi-chainlink.toggle');

    Route::patch('/inspeksi-klip/{id}/toggle-approval', [InspeksiKlipController::class, 'toggleApproval'])
        ->name('inspeksi-klip.toggle');

    Route::patch('/inspeksi-ct/{id}/toggle-approval', [InspeksiCtController::class, 'toggleApproval'])
        ->name('inspeksi-ct.toggle');

    Route::patch('/inspeksi-shearing/{id}/toggle-approval', [InspeksiShearingController::class, 'toggleApproval'])
        ->name('inspeksi-shearing.toggle');

    Route::patch('/inspeksi-gabionframe/{id}/toggle-approval', [InspeksiGabionframeController::class, 'toggleApproval'])
        ->name('inspeksi-gabionframe.toggle');

    Route::patch('/inspeksi-gabionanyam/{id}/toggle-approval', [InspeksiGabionanyamController::class, 'toggleApproval'])
        ->name('inspeksi-gabionanyam.toggle');

    Route::patch('/inspeksi-gabionrakit/{id}/toggle-approval', [InspeksiGabionrakitController::class, 'toggleApproval'])
        ->name('inspeksi-gabionrakit.toggle');

    Route::patch('/incomingbahanbaku/{id}/toggle-approval', [IncomingBahanBakuController::class, 'toggleApproval'])
        ->name('incomingbahanbaku.toggle');

    Route::patch('/incomingwirerope/{id}/toggle-approval', [IncomingWireRopeController::class, 'toggleApproval'])
        ->name('incomingwirerope.toggle');

    Route::patch('/outgoing/{id}/toggle-approval', [OutgoingController::class, 'toggleApproval'])
        ->name('outgoing.toggle');
});

Route::middleware(['role:administrator,manager'])->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
});

/*
|--------------------------------------------------------------------------
| LKS (Laporan Ketidaksesuaian)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('lks')->name('lks.')->group(function () {
    Route::get('/', [LksController::class, 'index'])->name('index');
    Route::get('/create', [LksController::class, 'create'])->name('create');
    Route::post('/', [LksController::class, 'store'])->name('store');
    Route::get('/{lks}', [LksController::class, 'show'])->name('show');
    Route::get('/{lks}/edit', [LksController::class, 'edit'])->name('edit');
    Route::put('/{lks}', [LksController::class, 'update'])->name('update');
    Route::delete('/{lks}', [LksController::class, 'destroy'])->name('destroy');
    Route::patch('/{lks}/approve', [LksController::class, 'approve'])->name('approve');
    Route::patch('/{lks}/close', [LksController::class, 'close'])->name('close');
    Route::patch('/{lks}/open', [LksController::class, 'open'])->name('open');
    Route::patch('/{lks}/special-accept', [LksController::class, 'specialAccept'])->name('special-accept');
    Route::patch('/{lks}/unspecial-accept', [LksController::class, 'unSpecialAccept'])->name('unspecial-accept');
    Route::get('/api/lots', [LksController::class, 'getLotsApi'])->name('api.lots');
});


require __DIR__ . '/auth.php';
