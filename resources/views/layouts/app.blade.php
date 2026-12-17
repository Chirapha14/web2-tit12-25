<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    {{-- เพิ่มฟอนต์ภาษาไทยสวยๆ จาก Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
     
    </style>
</head>
<body>
    {{-- โค้ดเก่าของคุณอยู่ตรงนี้เหมือนเดิมทุกตัวอักษรครับ --}}
    <div>
        <a href="{{ route('products.index') }}">หน้าแรก</a>
        <a href="{{ route('products.create') }}">เพิ่มสินค้า</a>
    </div>

    <div class="main-container">
        @yield('content')
    </div>

    <footer class="app-footer">
        ระบบจัดการเมนูร้านอาหารตามสั่ง • อร่อย สดใหม่ ทุกจาน
    </footer>
</body>
</html>
