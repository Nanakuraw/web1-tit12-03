@extends('layouts.app')

@section('title', 'สร้างการ์ดอวยพรปีใหม่')

@section('content')
    <section class="page-intro">
        <p class="eyebrow">A little wish for 2027</p>
        <h1>ส่งความสุขรับปีใหม่</h1>
        <p>เขียนคำอวยพรดี ๆ แล้วส่งให้คนสำคัญของคุณ</p>
    </section>

    {{-- ส่งข้อมูลกลับไปที่หน้าแรกด้วย GET โดยใช้ name เป็นชื่อข้อมูลที่ Controller รับ --}}
    <form class="greeting-form" action="{{ route('card.index') }}" method="get">
        <div class="field">
            <label for="to">ส่งถึง</label>
            <input id="to" type="text" name="to" autocomplete="name" placeholder="ชื่อคนที่คุณอยากส่งคำอวยพรให้" required>
        </div>

        <div class="field">
            <label for="from">จาก</label>
            <input id="from" type="text" name="from" placeholder="ชื่อของคุณ" required>
        </div>

        <div class="field">
            <label for="wish">คำอวยพร</label>
            <textarea id="wish" name="wish" placeholder="ขอให้ปีใหม่นี้..." required></textarea>
        </div>

        <button class="submit-button" type="submit">สร้างการ์ดอวยพร</button>
    </form>
@endsection

