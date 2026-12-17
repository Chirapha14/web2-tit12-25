@extends('layouts.app')

@section('title', 'รายการสินค้า')

@section('content')

    <style>
        /* ฟอนต์ไทยอ่านง่ายๆ สไตล์ร้านอาหาร */
        @import url('https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap');

        .menu-wrapper {
            font-family: 'Prompt', sans-serif;
            background-color: #FFFDF0; /* พื้นหลังสีครีมอ่อนอมเหลือง สบายตา */
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(217, 119, 6, 0.1);
            max-width: 1200px;
            margin: 20px auto;
            border: 3px solid #FDE047; /* ขอบสีเหลืองสดใส */
        }

        .menu-header {
            background: linear-gradient(135deg, #FACC15 0%, #EAB308 100%); /* หัวข้อสีเหลืองทอง */
            color: #451A03; /* ตัวหนังสือสีน้ำตาลเข้ม อ่านง่ายมาก */
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            padding: 18px 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 4px 10px rgba(234, 179, 8, 0.3);
            letter-spacing: 0.5px;
        }

        /* ตกแต่งตารางโดยไม่ต้องแก้แท็ก HTML */
        .menu-wrapper table {
            width: 100%;
            border-collapse: collapse;
            background-color: #FFFFFF;
            border-radius: 12px;
            overflow: hidden; /* ทำให้มุมตารางโค้งมน */
            border: 2px solid #FDE047; /* ทับ border="1" เดิมให้สวยขึ้น */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* หัวตาราง */
        .menu-wrapper th {
            background-color: #FEF08A; /* สีเหลืองอ่อนนวล */
            color: #451A03; /* ตัวหนังสือเข้ม */
            font-weight: 600;
            font-size: 16px;
            padding: 16px 12px;
            border: 1px solid #FDE047;
            text-align: center;
        }

        /* แถวข้อมูล */
        .menu-wrapper td {
            padding: 14px 12px;
            color: #292524; /* สีเทาเข้มเกือบดำ อ่านง่ายสุดๆ */
            border: 1px solid #FEF08A;
            text-align: center;
            vertical-align: middle;
            font-size: 15px;
        }

        /* สลับสีแถวคู่-คี่ ให้อ่านง่าย */
        .menu-wrapper tr:nth-child(even) td {
            background-color: #FEFCE8;
        }

        /* เอฟเฟกต์เวลาเอาเมาส์ไปชี้ที่แถว */
        .menu-wrapper tr:hover td {
            background-color: #FEF9C3;
            transition: background-color 0.2s ease;
        }

        /* เน้นคอลัมน์ชื่ออาหาร (คอลัมน์ที่ 2) */
        .menu-wrapper td:nth-child(2) {
            font-weight: 600;
            color: #713F12;
            font-size: 16px;
        }

        /* เน้นคอลัมน์ราคา (คอลัมน์ที่ 3) */
        .menu-wrapper td:nth-child(3) {
            font-weight: 700;
            color: #B45309; /* สีส้มน้ำตาลเข้ม ดูเป็นราคาอาหาร */
            font-size: 17px;
        }

        /* ตกแต่งรายละเอียดอาหาร (คอลัมน์ที่ 4) ให้ชิดซ้ายอ่านง่าย */
        .menu-wrapper td:nth-child(4) {
            text-align: left;
            max-width: 250px;
            line-height: 1.5;
            color: #44403C;
        }

        /* ตกแต่งรูปภาพอาหาร */
        .menu-wrapper td img {
            border-radius: 10px;
            border: 2px solid #FDE047;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            object-fit: cover;
            transition: transform 0.2s ease;
        }

        .menu-wrapper td img:hover {
            transform: scale(1.05); /* ซูมรูปนิดนึงเวลาเอาเมาส์ชี้ */
        }

        /* ตกแต่งลิงก์ "แก้ไข" และ "ลบ" ให้กลายเป็นปุ่ม */
        .menu-wrapper td a {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin: 4px;
            transition: all 0.2s ease;
        }

        /* ปุ่มแก้ไข (ลิงก์ตัวแรก) */
        .menu-wrapper td a:first-child {
            background-color: #F59E0B; /* สีเหลืองอมส้ม */
            color: #FFFFFF;
            box-shadow: 0 2px 5px rgba(245, 158, 11, 0.3);
        }

        .menu-wrapper td a:first-child:hover {
            background-color: #D97706;
            transform: translateY(-2px);
        }

        /* ปุ่มลบ (ลิงก์ตัวที่สอง) */
        .menu-wrapper td a:last-child {
            background-color: #EF4444; /* สีแดงสด */
            color: #FFFFFF;
            box-shadow: 0 2px 5px rgba(239, 68, 68, 0.3);
        }

        .menu-wrapper td a:last-child:hover {
            background-color: #DC2626;
            transform: translateY(-2px);
        }
    </style>

    <div class="menu-wrapper">
        <div class="menu-header">🍲 รายการอาหารตามสั่ง 🍳</div>

        {{-- โค้ดเก่าของคุณอยู่ตรงนี้เหมือนเดิมเป๊ะ ไม่ได้แก้ไขเลยครับ --}}
        <table border="1">
            <tr>
                <th>รหัส</th>
                <th>ชื่อ</th>
                <th>ราคา</th>
                <th>รายละเอียด</th>
                <th>ภาพ</th>
                <th>จัดการ</th>
            </tr>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->price }}</td>
                    <td>{{ $p->desc }}</td>
                    <td>
                        <img src="{{ $p->image }}" alt="" width="200">
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $p) }}">แก้ไข </a>

                        <a href="{{ route('products.delete', $p) }}">ลบ </a>
                    </td>
                </tr>
            @endforeach
        </table>

    @endsection
