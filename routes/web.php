<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;


//แสดงหน้าแรก
Route::get('/',[ProductController::class, 'index'])->name('products.index');

//แสดงหน้าฟอร์มเพิ่มสินค้า
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');


//สั่งให้สร้างข้อมูลสินค้าใหม่ในฐานข้อมูล
Route::post('/products', [ProductController::class, 'store'])
     ->name('products.store');

//สั่งเปิดหน้าฟอร์มแก้ไข
Route::get('/products/{products}/edit', [ProductController::class, 'edit'])
    ->name('products.edit');

//สั่งให้นำข้อมูลไปแก้ไขในฐานข้อมูล
Route::put('/products/{products}/update', [ProductController::class, 'update'])
    ->name('products.update');

//สั่งให้ลบข้อมูล
Route::get('/products/{product}/', [ProductController::class, 'delete'])
    ->name('products.delete');

