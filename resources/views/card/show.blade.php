@extends('layouts.app')

@section('title', 'การ์ดถึง' . $to)

@section('content')
    <article class="greeting-card">
        <p class="eyebrow">A new year, a new beginning</p>
        <h1>สวัสดีปีใหม่</h1>
        {{-- $to คือผู้รับ, $from คือผู้ส่ง และ $wish คือข้อความอวยพร --}}
        <p class="recipient">ถึง {{ $to }}</p>

        <p class="wish">{{ $wish }}</p>

        <p class="sender">ด้วยความปรารถนาดี<br>จาก {{ $from }}</p>

        <a class="back-link" href="{{ route('card.index') }}">สร้างการ์ดใบใหม่</a>
    </article>
    
@endsection