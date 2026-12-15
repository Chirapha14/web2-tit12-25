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
        /* ตั้งค่าพื้นฐานของหน้าเว็บ */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Prompt', sans-serif;
            background-color: #fff3e0; /* สีพื้นหลังส้มครีมอ่อนๆ สบายตา */
            color: #4e342e;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ตกแต่งแถบเมนูด้านบน (จับจาก div แรกใน body โดยตรง) */
        body > div:first-of-type {
            background: linear-gradient(135deg, #f4511e, #ff8f00); /* ไล่เฉดสีส้มสดใส */
            padding: 15px 30px;
            box-shadow: 0 4px 12px rgba(230, 81, 0, 0.25);
            display: flex;
            align-items: center;
            gap: 15px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        /* ใส่โลโก้ร้านอาหารอัตโนมัติหน้าเมนูด้วย CSS ไม่ต้องแก้ HTML เดิม */
        body > div:first-of-type::before {
            content: "🍳 ครัวตามสั่ง";
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            margin-right: auto; /* ดันปุ่มเมนูไปอยู่ฝั่งขวา */
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
        }

        /* ตกแต่งลิงก์ หน้าแรก / เพิ่มสินค้า ให้เป็นปุ่มสวยงาม */
        body > div:first-of-type a {
            text-decoration: none;
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.2);
            padding: 8px 18px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 15px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            transition: all 0.2s ease-in-out;
        }

        /* เอฟเฟกต์ตอนเอาเมาส์ชี้ปุ่มเมนู */
        body > div:first-of-type a:hover {
            background-color: #ffffff;
            color: #e65100;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        /* ตกแต่งปุ่มที่ 2 (เพิ่มสินค้า) ให้เด่นขึ้นมาอีกนิด */
        body > div:first-of-type a:nth-of-type(2) {
            background-color: #ffe082;
            color: #bf360c;
            border-color: #ffe082;
        }

        body > div:first-of-type a:nth-of-type(2):hover {
            background-color: #ffffff;
            color: #e65100;
        }

        /* พื้นที่เนื้อหาหลัก (@yield('content')) */
        .main-container {
            flex: 1;
            padding: 10px 20px;
        }

        /* แถบด้านล่างสุดของเว็บ */
        .app-footer {
            text-align: center;
            padding: 15px;
            background-color: #ffe0b2;
            color: #8d6e63;
            font-size: 13px;
            margin-top: 40px;
            border-top: 1px solid #ffcc80;
        }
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
