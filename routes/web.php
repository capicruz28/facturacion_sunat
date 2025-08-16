<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DespatchController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VoidedController;
use App\Http\Controllers\VoucherController;
use App\Http\Middleware\CheckCompanySelected;
use App\Models\Invoice;
use App\Services\Sunat\UtilService;
use App\Services\Sunat\VoidedService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Str;

/* Route::get('/', function () {
    return view('welcome');
}); */

Route::redirect('/', '/dashboard');

Route::middleware([
    'auth',
])->group(function () {

    Route::middleware([
        CheckCompanySelected::class
    ])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index',])->name('dashboard');
        //Ventas
        Route::get('vouchers', [VoucherController::class, 'index',])->name('vouchers.index');
        Route::get('vouchers/invoice', [VoucherController::class, 'invoice',])->name('vouchers.invoice');
        Route::get('vouchers/note', [VoucherController::class, 'note',])->name('vouchers.note');
        Route::get('vouchers/{invoice}', [VoucherController::class, 'show',])->name('vouchers.show');


        Route::get('voideds', [VoidedController::class, 'index',])->name('voideds.index');

        Route::get('despatchs', [DespatchController::class, 'index',])->name('despatchs.index');
        Route::get('despatchs/create', [DespatchController::class, 'create',])->name('despatchs.create');

        Route::resource('clients', ClientController::class);

        //Inventario
        Route::get('products', [ProductController::class, 'index',])->name('products.index');

        Route::get('companies/edit', [CompanyController::class, 'edit',])->name('companies.edit');
        Route::put('companies/update', [CompanyController::class, 'update',])->name('companies.update');
        Route::get('companies/api-token', [CompanyController::class, 'apiToken',])->name('companies.api-token');
        Route::delete('companies', [CompanyController::class, 'destroy',])->name('companies.destroy');

        Route::resource('branches', BranchController::class)
            ->except('show', 'update');
        Route::get('branches/{branch}/series', [BranchController::class, 'series',])->name('branches.series');

        Route::resource('users', UserController::class);

    });

    Route::resource('companies', CompanyController::class)
        ->only(['index', 'create', 'show']);

});

Route::get('documentacion', function () {
    return view('docs');
});

Route::get('prueba', function(){

    $config = [
		'representantes_legales' 	=> true,
		'cantidad_trabajadores' 	=> true,
		'establecimientos' 			=> true,
		'deuda' 					=> true,
	];

    $sunat = new \jossmp\sunat\ruc($config);

    $ruc = "20169004359";
	$dni = "47159103";

	$search1 = $sunat->consulta($ruc);
	$search2 = $sunat->consulta($dni);

    /* return $search2; */

    dd($search2);

});