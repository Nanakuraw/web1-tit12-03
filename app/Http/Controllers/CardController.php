<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CardController extends Controller
{
    function index(Request $request){

        // ถ้ามีชื่อผู้รับ แสดงว่าฟอร์มถูกส่งมาแล้ว ให้ไปหน้าการ์ด
        if($request->filled('to')){
            return redirect()->route('card.show', array_filter([
                'to' => $request->to,
                'from' => $request->from,
                'wish' => $request->wish
            ]));
        }

        // ถ้ายังไม่มีข้อมูล ให้แสดงหน้าแบบฟอร์ม
        return view('card.index');
    }

    function show(Request $request, string $to, string $from, string $wish){
        // ส่งข้อมูลทั้งสามค่าไปให้หน้าแสดงการ์ด
        return view('card.show',compact('to','from','wish'));
    }
} 

