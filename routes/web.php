<?php

use Illuminate\Support\Facades\Route;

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
Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {

        Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('index');
        Route::get('/totalRefresh/{which}', [App\Http\Controllers\HomeController::class, 'totalRefresh'])->name('totalRefresh');
        Route::get('/safeBalanceRefresh', [App\Http\Controllers\HomeController::class, 'safeBalanceRefresh'])->name('safeBalanceRefresh');



        Route::get('/stores', [App\Http\Controllers\StoreController::class, 'index'])->name('stores');
        Route::get('/stores-show/{id}', [App\Http\Controllers\StoreController::class, 'show'])->name('stores-show');
        Route::post('/stores-store', [App\Http\Controllers\StoreController::class, 'store'])->name('stores-store');
        Route::get('/stores-delete/{id}', [App\Http\Controllers\StoreController::class, 'destroy'])->name('stores-delete');
        Route::get('/store_balance/{id}', [App\Http\Controllers\StoreController::class, 'store_balance'])->name('store_balance');
        Route::get('/store-code', [App\Http\Controllers\StoreController::class, 'getCode'])->name('store-code');


        Route::get('/safes', [App\Http\Controllers\SafeController::class, 'index'])->name('safes');
        Route::get('/safes-show/{id}', [App\Http\Controllers\SafeController::class, 'show'])->name('safes-show');
        Route::post('/safes-store', [App\Http\Controllers\SafeController::class, 'store'])->name('safes-store');
        Route::get('/safes-delete/{id}', [App\Http\Controllers\SafeController::class, 'destroy'])->name('safes-delete');
        Route::post('/balance-update', [App\Http\Controllers\SafeBalanceController::class, 'store'])->name('balance-update');
        Route::get('/balance-show/{safe_id}', [App\Http\Controllers\SafeBalanceController::class, 'show'])->name('balance-show');
         Route::get('/safe-code', [App\Http\Controllers\SafeController::class, 'getCode'])->name('safe-code');


        Route::get('/expenses_types', [App\Http\Controllers\RecipitTypeController::class, 'index'])->name('expenses_types');
        Route::get('/expenses_types-show/{id}', [App\Http\Controllers\RecipitTypeController::class, 'show'])->name('expenses_types-show');
        Route::post('/expenses_types-store', [App\Http\Controllers\RecipitTypeController::class, 'store'])->name('expenses_types-store');
        Route::get('/expenses_types-delete/{id}', [App\Http\Controllers\RecipitTypeController::class, 'destroy'])->name('expenses_types-delete');
        Route::get('/expenses_types-code', [App\Http\Controllers\RecipitTypeController::class, 'getCode'])->name('expenses_types-code');

        Route::get('/catches_types', [App\Http\Controllers\CatchTypeController::class, 'index'])->name('catches_types');
        Route::get('/catches_types-show/{id}', [App\Http\Controllers\CatchTypeController::class, 'show'])->name('catches_types-show');
        Route::post('/catches_types-store', [App\Http\Controllers\CatchTypeController::class, 'store'])->name('catches_types-store');
        Route::get('/catches_types-delete/{id}', [App\Http\Controllers\CatchTypeController::class, 'destroy'])->name('catches_types-delete');



        Route::get('/suppliers', [App\Http\Controllers\ClientController::class, 'index'])->name('suppliers');
        Route::get('/suppliers-show/{id}', [App\Http\Controllers\ClientController::class, 'show'])->name('suppliers-show');
        Route::post('/suppliers-store', [App\Http\Controllers\ClientController::class, 'store'])->name('suppliers-store');
        Route::get('/suppliers-delete/{id}', [App\Http\Controllers\ClientController::class, 'destroy'])->name('suppliers-delete');
        Route::get('/supplier-account-show/{id}', [App\Http\Controllers\ClientController::class, 'showBalance'])->name('supplier-account-show');
        Route::post('/supplier-balance-update', [App\Http\Controllers\ClientController::class, 'updateBalance'])->name('supplier-balance-update');


        Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('categories');
        Route::get('/category-show/{id}', [App\Http\Controllers\CategoryController::class, 'show'])->name('category-show');
        Route::post('/category-store', [App\Http\Controllers\CategoryController::class, 'store'])->name('category-store');
        Route::get('/category-delete/{id}', [App\Http\Controllers\CategoryController::class, 'destroy'])->name('category-delete');
        Route::get('/category-code', [App\Http\Controllers\CategoryController::class, 'edit'])->name('category-code');

        Route::get('/units', [App\Http\Controllers\UnitController::class, 'index'])->name('units');
        Route::get('/unit-show/{id}', [App\Http\Controllers\UnitController::class, 'show'])->name('unit-show');
        Route::post('/unit-store', [App\Http\Controllers\UnitController::class, 'store'])->name('unit-store');
        Route::get('/unit-delete/{id}', [App\Http\Controllers\UnitController::class, 'destroy'])->name('unit-delete');
        Route::get('/unit-code', [App\Http\Controllers\UnitController::class, 'edit'])->name('unit-code');


        Route::get('/materials', [App\Http\Controllers\MaterialController::class, 'index'])->name('materials');
        Route::get('/material-show/{id}/{store_id?}', [App\Http\Controllers\MaterialController::class, 'show'])
            ->name('material-show');
        Route::post('/material-store', [App\Http\Controllers\MaterialController::class, 'store'])->name('material-store');
        Route::get('/material-delete/{id}', [App\Http\Controllers\MaterialController::class, 'destroy'])->name('material-delete');
        Route::get('/material-code', [App\Http\Controllers\MaterialController::class, 'edit'])->name('material-code');
        Route::get('/material-code', [App\Http\Controllers\MaterialController::class, 'edit'])->name('material-code');
        Route::get('/search-material', [App\Http\Controllers\MaterialController::class, 'search'])
            ->name('search-material');



        Route::get('/materials-quantity', [App\Http\Controllers\MaterialQuantityController::class, 'index'])->name('materials-quantity');
        Route::get('/materials-quantity-show/{id}', [App\Http\Controllers\MaterialQuantityController::class, 'show'])->name('materials-quantity-show');
        Route::post('/materials-quantity-store', [App\Http\Controllers\MaterialQuantityController::class, 'store'])->name('materials-quantity-store');


        Route::get('/items', [App\Http\Controllers\ItemsController::class, 'index'])->name('items');
        Route::get('/items-show/{id}/{store_id?}', [App\Http\Controllers\ItemsController::class, 'show'])->name('items-show');
        Route::post('/items-store', [App\Http\Controllers\ItemsController::class, 'store'])->name('items-store');
        Route::get('/items-delete/{id}', [App\Http\Controllers\ItemsController::class, 'destroy'])->name('items-delete');
        Route::get('/item-select/{id}', [App\Http\Controllers\ItemsController::class, 'itemSelect'])->name('item-select');
        Route::get('/item-code', [App\Http\Controllers\ItemsController::class, 'edit'])->name('item-code');
        Route::get('/search-item', [App\Http\Controllers\ItemsController::class, 'search'])
            ->name('search-item');
        Route::get('/items/{id}/print-barcode', [App\Http\Controllers\ItemsController::class, 'printBarcode'])->name('items.print-barcode');
        Route::post('/items-import', [App\Http\Controllers\ItemsController::class, 'import'])->name('items-import');


        Route::get('/items-quantity', [App\Http\Controllers\StoreQuantityController::class, 'index'])->name('items-quantity');
        Route::get('/items-quantity-show/{id}', [App\Http\Controllers\StoreQuantityController::class, 'show'])->name('items-quantity-show');
        Route::post('/items-quantity-store', [App\Http\Controllers\StoreQuantityController::class, 'store'])->name('items-quantity-store');
        Route::post('/quantity-import', [App\Http\Controllers\StoreQuantityController::class, 'import'])->name('quantity-import');


        Route::get('/purchases', [App\Http\Controllers\PurchaseController::class, 'index'])->name('purchases');
        Route::get('/purchase-create', [App\Http\Controllers\PurchaseController::class, 'create'])->name('purchase-create');
        Route::get('/purchase-edit/{id}', [App\Http\Controllers\PurchaseController::class, 'edit'])->name('purchase-edit');
        Route::post('/purchase-store', [App\Http\Controllers\PurchaseController::class, 'store'])->name('purchase-store');
        Route::post('/purchase-update', [App\Http\Controllers\PurchaseController::class, 'update'])->name('purchase-update');
        Route::get('/purchase-code', [App\Http\Controllers\PurchaseController::class, 'getCode'])->name('purchase-code');
        Route::get('/purchase-delete/{id}', [App\Http\Controllers\PurchaseController::class, 'destroy'])->name('purchase-delete');
        Route::get('/purchase-post/{id}', [App\Http\Controllers\PurchaseController::class, 'postDoc'])->name('purchase-post');
        Route::get('/purchase-view/{id}', [App\Http\Controllers\PurchaseController::class, 'show'])->name('purchase-view');
        Route::get('/purchase-print/{id}', [App\Http\Controllers\PurchaseController::class, 'printInvoice'])->name('purchase-print');
        Route::get('/purchase-unpost/{id}', [App\Http\Controllers\PurchaseController::class, 'unPostDoc'])->name('purchase-unpost');



        Route::get('/return-purchases', [App\Http\Controllers\RetuenPurchaseController::class, 'index'])->name('return-purchases');
        Route::get('/return-purchase-create/{purchase_id}', [App\Http\Controllers\RetuenPurchaseController::class, 'create'])->name('return-purchase-create');
        Route::get('/return-purchase-edit/{id}', [App\Http\Controllers\RetuenPurchaseController::class, 'edit'])->name('return-purchase-edit');
        Route::post('/return-purchase-store', [App\Http\Controllers\RetuenPurchaseController::class, 'store'])->name('return-purchase-store');
        Route::post('/return-purchase-update', [App\Http\Controllers\RetuenPurchaseController::class, 'update'])->name('return-purchase-update');
        Route::get('/return-purchase-code', [App\Http\Controllers\RetuenPurchaseController::class, 'getCode'])->name('return-purchase-code');
        Route::get('/return-purchase-delete/{id}', [App\Http\Controllers\RetuenPurchaseController::class, 'destroy'])->name('return-purchase-delete');
        Route::get('/return-purchase-post/{id}', [App\Http\Controllers\RetuenPurchaseController::class, 'postDoc'])->name('return-purchase-post');
        Route::get('/return-purchase-view/{id}', [App\Http\Controllers\RetuenPurchaseController::class, 'show'])->name('return-purchase-view');
        Route::get('/return-purchase-print/{id}', [App\Http\Controllers\RetuenPurchaseController::class, 'printInvoice'])->name('return-purchase-print');


        Route::get('/stock_out', [App\Http\Controllers\StockTransactionOutController::class, 'index'])->name('stock_out');
        Route::get('/stock_out_create', [App\Http\Controllers\StockTransactionOutController::class, 'create'])->name('stock_out_create');
        Route::post('/stock_out_store', [App\Http\Controllers\StockTransactionOutController::class, 'store'])->name('stock_out_store');
        Route::get('/stock_out_code', [App\Http\Controllers\StockTransactionOutController::class, 'getCode'])->name('stock_out_code');
        Route::get('/stock_out_edit/{id}', [App\Http\Controllers\StockTransactionOutController::class, 'edit'])->name('stock_out_edit');
        Route::get('/stock_out_delete/{id}', [App\Http\Controllers\StockTransactionOutController::class, 'destroy'])->name('stock_out_delete');
        Route::post('/stock_out_update', [App\Http\Controllers\StockTransactionOutController::class, 'update'])->name('stock_out_update');
        Route::get('/stock_out_post/{id}', [App\Http\Controllers\StockTransactionOutController::class, 'postDoc'])->name('stock_out_post');
        Route::get('/stock_out_view/{id}', [App\Http\Controllers\StockTransactionOutController::class, 'show'])->name('stock_out_view');
        Route::get('/stock_out_view-print/{id}', [App\Http\Controllers\StockTransactionOutController::class, 'printInvoice'])->name('stock_out_view-print');
        Route::get('/stock_out_materials/{id}', [App\Http\Controllers\StockTransactionOutController::class, 'getMaterials'])->name('stock_out_materials');


        Route::get('/processes', [App\Http\Controllers\ProcessDocController::class, 'index'])->name('processes');
        Route::get('/process_create', [App\Http\Controllers\ProcessDocController::class, 'create'])->name('process_create');
        Route::post('/process_store', [App\Http\Controllers\ProcessDocController::class, 'store'])->name('process_store');
        Route::get('/process_code', [App\Http\Controllers\ProcessDocController::class, 'getCode'])->name('process_code');
        Route::get('/process_edit/{id}', [App\Http\Controllers\ProcessDocController::class, 'edit'])->name('process_edit');
        Route::get('/process_delete/{id}', [App\Http\Controllers\ProcessDocController::class, 'destroy'])->name('process_delete');
        Route::post('/process_update', [App\Http\Controllers\ProcessDocController::class, 'update'])->name('process_update');
        Route::get('/process_post/{id}', [App\Http\Controllers\ProcessDocController::class, 'postDoc'])->name('process_post');
        Route::get('/process_view/{id}', [App\Http\Controllers\ProcessDocController::class, 'show'])->name('process_view');
        Route::get('/process_print/{id}', [App\Http\Controllers\ProcessDocController::class, 'printInvoice'])->name('process_print');



        Route::get('/sales', [App\Http\Controllers\SalesController::class, 'index'])->name('sales');
        Route::get('/sales_create', [App\Http\Controllers\SalesController::class, 'create'])->name('sales_create');
        Route::post('/sales_store', [App\Http\Controllers\SalesController::class, 'store'])->name('sales_store');
        Route::get('/sales_code', [App\Http\Controllers\SalesController::class, 'getCode'])->name('sales_code');
        Route::get('/sales_edit/{id}', [App\Http\Controllers\SalesController::class, 'edit'])->name('sales_edit');
        Route::get('/sales_delete/{id}', [App\Http\Controllers\SalesController::class, 'destroy'])->name('sales_delete');
        Route::post('/sales_update', [App\Http\Controllers\SalesController::class, 'update'])->name('sales_update');
        Route::get('/sales_post/{id}', [App\Http\Controllers\SalesController::class, 'post'])->name('sales_post');
        Route::get('/sales_view/{id}', [App\Http\Controllers\SalesController::class, 'show'])->name('sales_view');
        Route::get('/sales_print/{id}', [App\Http\Controllers\SalesController::class, 'print'])->name('sales_print');
        Route::get('/sales-unpost/{id}', [App\Http\Controllers\SalesController::class, 'unPostDoc'])->name('sales-unpost');
       Route::get('/sales/print-after-save/{id}', [App\Http\Controllers\SalesController::class, 'printAfterSave'])->name('sales.print-after-save');




        Route::get('/return_sales', [App\Http\Controllers\ReturnSalesController::class, 'index'])->name('return_sales');
        Route::get('/return_sales_create/{sales_id}', [App\Http\Controllers\ReturnSalesController::class, 'create'])->name('return_sales_create');
        Route::post('/return_sales_store', [App\Http\Controllers\ReturnSalesController::class, 'store'])->name('return_sales_store');
        Route::get('/return_sales_code', [App\Http\Controllers\ReturnSalesController::class, 'getCode'])->name('return_sales_code');
        Route::get('/return_sales_edit/{id}', [App\Http\Controllers\ReturnSalesController::class, 'edit'])->name('return_sales_edit');
        Route::get('/return_sales_delete/{id}', [App\Http\Controllers\ReturnSalesController::class, 'destroy'])->name('return_sales_delete');
        Route::post('/return_sales_update', [App\Http\Controllers\ReturnSalesController::class, 'update'])->name('return_sales_update');
        Route::get('/return_sales_post/{id}', [App\Http\Controllers\ReturnSalesController::class, 'postDoc'])->name('return_sales_post');
        Route::get('/return_sales_view/{id}', [App\Http\Controllers\ReturnSalesController::class, 'show'])->name('return_sales_view');
        Route::get('/return_sales_print/{id}', [App\Http\Controllers\ReturnSalesController::class, 'print'])->name('return_sales_print');


        Route::get('/recipits', [App\Http\Controllers\RecipitController::class, 'index'])->name('recipits');
        Route::post('/store-recipits', [App\Http\Controllers\RecipitController::class, 'store'])->name('store-recipits');
        Route::get('/getRecipit/{id}', [App\Http\Controllers\RecipitController::class, 'show'])->name('getRecipit');
        Route::get('/deleteRecipit/{id}', [App\Http\Controllers\RecipitController::class, 'destroy'])->name('deleteRecipit');
        Route::get('/recipits-getCode', [App\Http\Controllers\RecipitController::class, 'getCode'])->name('recipits-getCode');
        Route::get('/post_recipit_doc/{id}', [App\Http\Controllers\RecipitController::class, 'post'])->name('post_recipit_doc');
        Route::get('/recipits_print/{id}', [App\Http\Controllers\RecipitController::class, 'print'])->name('recipits_print');
        Route::get('/recipit-unpost/{id}', [App\Http\Controllers\RecipitController::class, 'unPost'])->name('recipit-unpost');



        Route::get('/catches', [App\Http\Controllers\CatchRecipitController::class, 'index'])->name('catches');
        Route::post('/store-catches', [App\Http\Controllers\CatchRecipitController::class, 'store'])->name('store-catches');
        Route::get('/getCatch/{id}', [App\Http\Controllers\CatchRecipitController::class, 'show'])->name('getCatch');
        Route::get('/deleteCatch/{id}', [App\Http\Controllers\CatchRecipitController::class, 'destroy'])->name('deleteCatch');
        Route::get('/catches-getCode', [App\Http\Controllers\CatchRecipitController::class, 'getCode'])->name('catches-getCode');
        Route::get('/post_catch_doc/{id}', [App\Http\Controllers\CatchRecipitController::class, 'post'])->name('post_catch_doc');
        Route::get('/catch_print/{id}', [App\Http\Controllers\CatchRecipitController::class, 'print'])->name('catch_print');
        Route::get('/catch-unpost/{id}', [App\Http\Controllers\CatchRecipitController::class, 'unPost'])->name('catch-unpost');



        Route::get('/boxRecipits', [App\Http\Controllers\BoxRecipitController::class, 'index'])->name('boxRecipits');
        Route::post('/store-boxRecipits', [App\Http\Controllers\BoxRecipitController::class, 'store'])->name('store-boxRecipits');
        Route::get('/getBoxRecipit/{id}', [App\Http\Controllers\BoxRecipitController::class, 'show'])->name('getBoxRecipit');
        Route::get('/deleteBoxRecipit/{id}', [App\Http\Controllers\BoxRecipitController::class, 'destroy'])->name('deleteBoxRecipit');
        Route::get('/boxRecipits-getCode', [App\Http\Controllers\BoxRecipitController::class, 'getCode'])->name('boxRecipits-getCode');
        Route::get('/box_recipit_post/{id}', [App\Http\Controllers\BoxRecipitController::class, 'post'])->name('box_recipit_post');
        Route::get('/box_print/{id}', [App\Http\Controllers\BoxRecipitController::class, 'print'])->name('box_print');
        Route::get('/box-unpost/{id}', [App\Http\Controllers\BoxRecipitController::class, 'unPost'])->name('box-unpost');

        Route::get('/boxCatches', [App\Http\Controllers\BoxCatchController::class, 'index'])->name('boxCatches');
        Route::post('/store-boxCatches', [App\Http\Controllers\BoxCatchController::class, 'store'])->name('store-boxCatches');
        Route::get('/getBoxCatch/{id}', [App\Http\Controllers\BoxCatchController::class, 'show'])->name('getBoxCatch');
        Route::get('/deleteBoxCatch/{id}', [App\Http\Controllers\BoxCatchController::class, 'destroy'])->name('deleteBoxCatch');
        Route::get('/boxCatches-getCode', [App\Http\Controllers\BoxCatchController::class, 'getCode'])->name('boxCatches-getCode');
        Route::get('/box_catche_post/{id}', [App\Http\Controllers\BoxCatchController::class, 'post'])->name('box_catche_post');
        Route::get('/box_Catch_print/{id}', [App\Http\Controllers\BoxCatchController::class, 'print'])->name('box_Catch_print');
        Route::get('/box_catch_unpost/{id}', [App\Http\Controllers\BoxCatchController::class, 'unPost'])->name('box_catch_unpost');


        Route::get('/manual_docs', [App\Http\Controllers\ManualDocController::class, 'index'])->name('manual_docs');
        Route::post('/store-manualDoc', [App\Http\Controllers\ManualDocController::class, 'store'])->name('store-manualDoc');
        Route::get('/getManualDoc/{id}', [App\Http\Controllers\ManualDocController::class, 'show'])->name('getManualDoc');
        Route::get('/deleteManualDoc/{id}', [App\Http\Controllers\ManualDocController::class, 'destroy'])->name('deleteManualDoc');
        Route::get('/manualDoc-getCode', [App\Http\Controllers\ManualDocController::class, 'getCode'])->name('manualDoc-getCode');
        Route::get('/manualDoc_post/{id}', [App\Http\Controllers\ManualDocController::class, 'post'])->name('manualDoc_post');
        Route::get('/manualDoc_print/{id}', [App\Http\Controllers\ManualDocController::class, 'print'])->name('manualDoc_print');
        Route::get('/manualDoc-unpost/{id}', [App\Http\Controllers\ManualDocController::class, 'unPost'])->name('manualDoc-unpost');



        Route::get('/getStoreMeals/{id}', [App\Http\Controllers\SalesController::class, 'getStoreMeals'])->name('getStoreMeals');
        Route::get('/getMealItems/{id}/{store}', [App\Http\Controllers\SalesController::class, 'getMealItems'])->name('getMealItems');





        Route::get('/cars', [App\Http\Controllers\CarsController::class, 'index'])->name('cars');
        Route::get('/cars-show/{id}', [App\Http\Controllers\CarsController::class, 'show'])->name('cars-show');
        Route::post('/cars-store', [App\Http\Controllers\CarsController::class, 'store'])->name('cars-store');
        Route::get('/cars-delete/{id}', [App\Http\Controllers\CarsController::class, 'destroy'])->name('cars-delete');

        Route::get('/car_meals', [App\Http\Controllers\CarDailyMealController::class, 'index'])->name('car_meals');
        Route::get('/car_meals-show/{id}', [App\Http\Controllers\CarDailyMealController::class, 'show'])->name('car_meals-show');
        Route::post('/car_meals-store', [App\Http\Controllers\CarDailyMealController::class, 'store'])->name('car_meals-store');
        Route::get('/car_meals-delete/{id}', [App\Http\Controllers\CarDailyMealController::class, 'destroy'])->name('car_meals-delete');
        Route::get('/car_meals-code/{id}', [App\Http\Controllers\CarDailyMealController::class, 'getCode'])->name('car_meals-code');
        Route::get('/car_meals-check', [App\Http\Controllers\CarDailyMealController::class, 'check'])->name('car_meals-check');

        Route::post('/car_meals-carryingOver', [App\Http\Controllers\CarDailyMealController::class, 'carryingOver'])->name('car_meals-carryingOver');


        Route::get('/weakly_meals', [App\Http\Controllers\WeaklyMilkMealController::class, 'index'])->name('weakly_meals');
        Route::get('/weakly_meals-show/{id}/{post}', [App\Http\Controllers\WeaklyMilkMealController::class, 'show'])->name('weakly_meals-show');
        Route::post('/weakly_meals-store', [App\Http\Controllers\WeaklyMilkMealController::class, 'store'])->name('weakly_meals-store');
        Route::get('/weakly_meals-delete/{id}', [App\Http\Controllers\WeaklyMilkMealController::class, 'destroy'])->name('weakly_meals-delete');
        Route::get('/weakly_meals-code', [App\Http\Controllers\WeaklyMilkMealController::class, 'getCode'])->name('weakly_meals-code');
        Route::post('/weakly_meals-carryingOver', [App\Http\Controllers\WeaklyMilkMealController::class, 'carryingOver'])->name('weakly_meals-carryingOver');
        Route::get('/view_weakly_meal/{id}', [App\Http\Controllers\WeaklyMilkMealController::class, 'viewDetails'])->name('view_weakly_meal');
        Route::get('/milk_meals', [App\Http\Controllers\WeaklyMilkMealController::class, 'milk_meals'])->name('milk_meals');
        Route::get('/getWeaklyMeals/{month}/{year}/{day}', [App\Http\Controllers\WeaklyMilkMealController::class, 'getWeaklyMeals'])->name('getWeaklyMeals');
        Route::get('/getWeaklyMeal/{id}/{month}/{year}/{day}', [App\Http\Controllers\WeaklyMilkMealController::class, 'getWeaklyMeal'])->name('getWeaklyMeal');
        Route::get('/posted_milk_meals', [App\Http\Controllers\WeaklyMilkMealController::class, 'posted_milk_meals'])->name('posted_milk_meals');


        Route::post('/postMeal', [App\Http\Controllers\WeaklyMilkMealController::class, 'postMeal'])->name('postMeal');
        Route::get('/weakMeals/{wid}/{supplier_id?}', [App\Http\Controllers\WeaklyMilkMealController::class, 'weakMeals'])->name('weakMeals');
        Route::get('/mealCarryOver/{wid}', [App\Http\Controllers\WeaklyMilkMealController::class, 'carryingOverWeak'])->name('mealCarryOver');
        Route::get('/supplierMealsCarryOver/{wid}/{supplier_id}', [App\Http\Controllers\WeaklyMilkMealController::class, 'supplierMealsCarryOver'])->name('supplierMealsCarryOver');
        Route::get('/weakMealDetails/{id}/{supplier_id}/{start}', [App\Http\Controllers\WeaklyMilkMealController::class, 'weakMealDetails'])->name('weakMealDetails');
        Route::get('/weakMealDetailsPrint/{id}/{supplier_id}/{start}', [App\Http\Controllers\WeaklyMilkMealController::class, 'weakMealDetailsPrint'])->name('weakMealDetailsPrint');





        Route::get('/daily_meals', [App\Http\Controllers\DailyMilkMealController::class, 'index'])->name('daily_meals');
        Route::get('/daily_meals-show/{id}', [App\Http\Controllers\DailyMilkMealController::class, 'show'])->name('daily_meals-show');
        Route::post('/daily_meals-store', [App\Http\Controllers\DailyMilkMealController::class, 'store'])->name('daily_meals-store');
        Route::get('/daily_meals-delete/{id}', [App\Http\Controllers\DailyMilkMealController::class, 'destroy'])->name('daily_meals-delete');
        Route::get('/daily_meals-code/{id}', [App\Http\Controllers\DailyMilkMealController::class, 'getCode'])->name('daily_meals-code');
        Route::get('/bouns-check/{type}/{date}', [App\Http\Controllers\DailyMilkMealController::class, 'bounsCheck'])->name('bouns-check');
        Route::get('/get_daily_meal_by_code/{id}', [App\Http\Controllers\DailyMilkMealController::class, 'getMealByCode'])->name('get_daily_meal_by_code');
        Route::get('/daily_meals_total_milk/{id}', [App\Http\Controllers\DailyMilkMealController::class, 'dailyMealTotalMilk'])->name('daily_meals_total_milk');




        Route::get('/cheese-meals', [App\Http\Controllers\CheeseMealController::class, 'index'])->name('cheese-meals');
        Route::get('/cheese-meals-posted', [App\Http\Controllers\CheeseMealController::class, 'index2'])->name('cheese-meals-posted');

        Route::get('/cheese_meal_create', [App\Http\Controllers\CheeseMealController::class, 'create'])->name('cheese_meal_create');
        Route::get('/cheese_meals-delete/{id}', [App\Http\Controllers\CheeseMealController::class, 'destroy'])->name('cheese_meals-delete');
        Route::post('/cheese_meals-store', [App\Http\Controllers\CheeseMealController::class, 'store'])->name('cheese_meals-store');
        Route::get('/cheese_meals-code', [App\Http\Controllers\CheeseMealController::class, 'getCode'])->name('cheese_meals-code');
        Route::get('/cheese_meal_edit/{id}', [App\Http\Controllers\CheeseMealController::class, 'edit'])->name('cheese_meal_edit');
        Route::get('/post_cheese_meal/{id}', [App\Http\Controllers\CheeseMealController::class, 'post'])->name('post_cheese_meal');
        Route::post('/cheese_meals-update', [App\Http\Controllers\CheeseMealController::class, 'update'])->name('cheese_meals-update');
        Route::get('/cheese_meal_view/{id}', [App\Http\Controllers\CheeseMealController::class, 'view'])->name('cheese_meal_view');
        Route::get('/cheese_meal_step1', [App\Http\Controllers\CheeseMealController::class, 'step1'])->name('cheese_meal_step1');
        Route::get('/getWeakMealsToFactory/{month}/{year}/{day}', [App\Http\Controllers\CheeseMealController::class, 'getWeakMealsToFactory'])->name('getWeakMealsToFactory');
        Route::get('/cheese_meal_step2/{id}', [App\Http\Controllers\CheeseMealController::class, 'step2'])->name('cheese_meal_step2');
        Route::post('/cheese_meals_post', [App\Http\Controllers\CheeseMealController::class, 'storeAjax'])->name('cheese_meals_post');
        Route::post('/cheese_meals_prices_update', [App\Http\Controllers\CheeseMealController::class, 'cheese_meals_prices_update'])->name('cheese_meals_prices_update');
        Route::get('/cheese_meal_step2/{id}', [App\Http\Controllers\CheeseMealController::class, 'step2'])->name('cheese_meal_step2');
        Route::get('/cheese_meals_carry_over/{meal_id}', [App\Http\Controllers\CheeseMealController::class, 'cheese_meals_carry_over'])->name('cheese_meals_carry_over');
        Route::get('/cheese_meal_code_check/{meal_id}/{code}', [App\Http\Controllers\CheeseMealController::class, 'cheese_meal_code_check'])->name('cheese_meal_code_check');













        Route::get('/stock_exchange', [App\Http\Controllers\StockTransactionController::class, 'index'])->name('stock_exchange');
        Route::get('/stock_exchange_create', [App\Http\Controllers\StockTransactionController::class, 'create'])->name('stock_exchange_create');
        Route::post('/stock_exchange_store', [App\Http\Controllers\StockTransactionController::class, 'store'])->name('stock_exchange_store');
        Route::get('/stock_exchange_code', [App\Http\Controllers\StockTransactionController::class, 'getCode'])->name('stock_exchange_code');
        Route::get('/stock_exchange_edit/{id}', [App\Http\Controllers\StockTransactionController::class, 'edit'])->name('stock_exchange_edit');
        Route::get('/stock_exchange_delete/{id}', [App\Http\Controllers\StockTransactionController::class, 'destroy'])->name('stock_exchange_delete');
        Route::post('/stock_exchange_update', [App\Http\Controllers\StockTransactionController::class, 'update'])->name('stock_exchange_update');
        Route::get('/stock_exchange_post/{id}', [App\Http\Controllers\StockTransactionController::class, 'post'])->name('stock_exchange_post');
        Route::get('/stock_exchange_view/{id}', [App\Http\Controllers\StockTransactionController::class, 'view'])->name('stock_exchange_view');


        Route::get('/stock_in', [App\Http\Controllers\StockTransactionInController::class, 'index'])->name('stock_in');
        Route::get('/stock_in_create/{meal_id}', [App\Http\Controllers\StockTransactionInController::class, 'create'])->name('stock_in_create');
        Route::post('/stock_in_store', [App\Http\Controllers\StockTransactionInController::class, 'store'])->name('stock_in_store');
        Route::get('/stock_in_code', [App\Http\Controllers\StockTransactionInController::class, 'getCode'])->name('stock_in_code');
        Route::get('/stock_in_view/{id}', [App\Http\Controllers\StockTransactionInController::class, 'edit'])->name('stock_in_view');






        Route::post('/makePayment', [App\Http\Controllers\RecipitController::class, 'makePayment'])->name('makePayment');















        Route::get('/loans', [App\Http\Controllers\LoanController::class, 'index'])->name('loans');
        Route::post('/store-loans', [App\Http\Controllers\LoanController::class, 'store'])->name('store-loans');
        Route::get('/geLoan/{id}', [App\Http\Controllers\LoanController::class, 'show'])->name('geLoan');
        Route::get('/deleteLoan/{id}', [App\Http\Controllers\LoanController::class, 'destroy'])->name('deleteLoan');
        Route::get('/loan-getCode', [App\Http\Controllers\LoanController::class, 'getCode'])->name('loan-getCode');
        Route::post('/pay-loan', [App\Http\Controllers\LoanController::class, 'pay'])->name('pay-loan');





        Route::get('/settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('settings');
        Route::post('/store-settings', [App\Http\Controllers\SettingsController::class, 'store'])->name('store-settings');
        Route::get('/getSetting/{id}', [App\Http\Controllers\SettingsController::class, 'show'])->name('getSetting');
        Route::get('/deleteSetting/{id}', [App\Http\Controllers\SettingsController::class, 'destroy'])->name('deleteSetting');


        Route::get('/users', [App\Http\Controllers\HomeController::class, 'users'])->name('users');
        Route::post('/store-user', [App\Http\Controllers\HomeController::class, 'storeUser'])->name('store-user');
        Route::get('/getUser/{id}', [App\Http\Controllers\HomeController::class, 'showUser'])->name('getUser');
        Route::get('/deleteUser/{id}', [App\Http\Controllers\HomeController::class, 'destroyUser'])->name('deleteUser');
        Route::get('/getUserProfile/{id}', [App\Http\Controllers\HomeController::class, 'getUserProfile'])->name('getUserProfile');
        Route::post('/reset-password', [App\Http\Controllers\HomeController::class, 'resetPassword'])->name('reset-password');
        Route::post('/update-supplier', [App\Http\Controllers\HomeController::class, 'updateSupplier'])->name('update-supplier');



        Route::get('/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('roles');
        Route::post('/store-role', [App\Http\Controllers\RoleController::class, 'store'])->name('store-role');
        Route::get('/getRole/{id}', [App\Http\Controllers\RoleController::class, 'show'])->name('getRole');
        Route::get('/deleteRole/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('deleteRole');


        Route::get('/auth', [App\Http\Controllers\AuthenticationController::class, 'index'])->name('auth');
        Route::post('/store-auth', [App\Http\Controllers\AuthenticationController::class, 'store'])->name('store-auth');
        Route::get('/getAuth/{id}', [App\Http\Controllers\AuthenticationController::class, 'show'])->name('getAuth');
        Route::get('/deleteAuth/{id}', [App\Http\Controllers\AuthenticationController::class, 'destroy'])->name('deleteAuth');
        Route::get('/auth-create', [App\Http\Controllers\AuthenticationController::class, 'create'])->name('authCreate');
        Route::get('/getRoleAuthForms/{id}', [App\Http\Controllers\AuthenticationController::class, 'getRoleAuthForms'])->name('getRoleAuthForms');





        Route::get('/materialStockSearch', [App\Http\Controllers\ReportController::class, 'materialStockSearch'])->name('materialStockSearch');
        Route::post('/materialStockReport', [App\Http\Controllers\ReportController::class, 'materialStockReport'])->name('materialStockReport');

        Route::get('/stockMovementSearch', [App\Http\Controllers\ReportController::class, 'stockMovementSearch'])->name('stockMovementSearch');
        Route::post('/stockMovementReport', [App\Http\Controllers\ReportController::class, 'stockMovementReport'])->name('stockMovementReport');

        Route::get('/clientAccountSearch', [App\Http\Controllers\ReportController::class, 'clientAccountSearch'])->name('clientAccountSearch');
        Route::post('/clientAccountReport', [App\Http\Controllers\ReportController::class, 'clientAccountReport'])->name('clientAccountReport');
        Route::post('/client_account_print', [App\Http\Controllers\ReportController::class, 'clientAccountPrint'])->name('client_account_print');





        Route::get('/safeMovementSearch', [App\Http\Controllers\ReportController::class, 'safeMovementSearch'])->name('safeMovementSearch');
        Route::post('/safeMovementReport', [App\Http\Controllers\ReportController::class, 'safeMovementReport'])->name('safeMovementReport');
        Route::post('/safeMovementPrint', [App\Http\Controllers\ReportController::class, 'safeMovementPrint'])->name('safeMovementPrint');



        Route::get('/supplierAccountSettlementSearch', [App\Http\Controllers\ReportController::class, 'supplierAccountSettlementSearch'])->name('supplierAccountSettlementSearch');
        Route::post('/supplierAccountSettlementReport', [App\Http\Controllers\ReportController::class, 'supplierAccountSettlementReport'])->name('supplierAccountSettlementReport');


        Route::get('/dailyMealsSearch', [App\Http\Controllers\ReportController::class, 'dailyMealsSearch'])->name('dailyMealsSearch');
        Route::post('/dailyMealsReport', [App\Http\Controllers\ReportController::class, 'dailyMealsReport'])->name('dailyMealsReport');

        Route::get('/weaklyMealsSearch', [App\Http\Controllers\ReportController::class, 'weaklyMealsSearch'])->name('weaklyMealsSearch');
        Route::post('/weaklyMealsReport', [App\Http\Controllers\ReportController::class, 'weaklyMealsReport'])->name('weaklyMealsReport');





        Route::get('/cheeseMealsSearch', [App\Http\Controllers\ReportController::class, 'cheeseMealsSearch'])->name('cheeseMealsSearch');
        Route::post('/cheeseMealsReport', [App\Http\Controllers\ReportController::class, 'cheeseMealsReport'])->name('cheeseMealsReport');

        Route::get('/vehicleMealsSearch', [App\Http\Controllers\ReportController::class, 'vehicleMealsSearch'])->name('vehicleMealsSearch');
        Route::post('/vehicleMealsReport', [App\Http\Controllers\ReportController::class, 'vehicleMealsReport'])->name('vehicleMealsReport');


        Route::get('/chart-data/growth', [\App\Http\Controllers\HomeController::class, 'getGrowthData']);
        Route::get('/chart/revenue-expense', [\App\Http\Controllers\HomeController::class, 'revenueExpenseChartData']);
        Route::get('/chart/income', [\App\Http\Controllers\HomeController::class, 'incomeChartData']);
        Route::get('/chart/weekly-expenses', [\App\Http\Controllers\HomeController::class, 'weeklyExpensesPercentage']);



        Route::get('/contacts', [App\Http\Controllers\ContactInfoController::class, 'index'])->name('contacts');
        Route::get('/contacts-show/{id}', [App\Http\Controllers\ContactInfoController::class, 'show'])->name('contacts-show');
        Route::post('/contacts-store', [App\Http\Controllers\ContactInfoController::class, 'store'])->name('contacts-store');
        Route::get('/contacts-delete/{id}', [App\Http\Controllers\ContactInfoController::class, 'destroy'])->name('contacts-delete');
        Route::post('/contact-import', [App\Http\Controllers\ContactInfoController::class, 'import'])->name('contact-import');
        Route::get('admin/contacts/data', [\App\Http\Controllers\ContactInfoController::class, 'getContactsData'])->name('contacts.data');


        Route::get('/messages', [App\Http\Controllers\WhatsAppController::class, 'index'])->name('messages');
        Route::post('/whatsapp/send-bulk', [\App\Http\Controllers\WhatsAppController::class, 'sendBulk']) -> name('sendBulk');






        Route::get('/whatsapp/send-test', [\App\Http\Controllers\WhatsAppController::class, 'sendTest']);





        Auth::routes();
    }
);



