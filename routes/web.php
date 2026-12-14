<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;

// เปิดหน้าแรกเพื่อแสดงฟอร์ม หรือส่งข้อมูลไปสร้างการ์ด
Route::get('/',[CardController::class, 'index'])->name('card.index'); 

Route::get('/hello', function(){
    return "Hello, Santikorn!!";
});

// {to} คือชื่อผู้รับ, {from} คือชื่อผู้ส่ง และ {wish} คือคำอวยพร
// เมื่อเปิด URL นี้ จะเรียก show() เพื่อแสดงการ์ด
Route::get('/card/{to}/{from}/{wish}',[CardController::class,'show'])->name('card.show');