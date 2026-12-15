@extends('layouts.app')

@section('title', 'รายการสินค้า')

@section('content')

<style>
    /* ตกแต่งพื้นที่รอบๆ ตารางให้เหมือนกระดาษเมนูร้านอาหาร */
    .menu-wrapper {
        max-width: 1000px;
        margin: 30px auto;
        padding: 25px;
        background-color: #fffaf5; /* พื้นหลังสีครีมอ่อนๆ สบายตา */
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(230, 81, 0, 0.12);
        border: 2px solid #ffe0b2;
        font-family: 'Prompt', 'Kanit', sans-serif;
    }

    /* หัวข้อเมนูด้านบน */
    .menu-header {
        text-align: center;
        color: #e65100;
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 3px dashed #ffb74d;
    }

    /* ปรับแต่ง Table เดิมโดยไม่แก้โครงสร้าง */
    .menu-wrapper table {
        width: 100%;
        border-collapse: collapse;
        border: none; /* ซ่อนเส้นขอบโบราณจาก border="1" */
        background-color: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        table-layout: fixed; /* บังคับให้แบ่งสัดส่วนคอลัมน์สมดุล */
    }

    /* ส่วนหัวตาราง (สีส้มไล่เฉด) */
    .menu-wrapper th {
        background: linear-gradient(135deg, #ff7043, #f4511e);
        color: #ffffff;
        font-size: 16px;
        font-weight: 600;
        padding: 15px 12px;
        text-align: center;
        border: none;
    }

    /* แบ่งสัดส่วนความกว้างหัวตารางให้สมดุลทั้ง 5 ช่อง */
    .menu-wrapper th:nth-child(1) { width: 10%; } /* รหัส */
    .menu-wrapper th:nth-child(2) { width: 22%; } /* ชื่อ */
    .menu-wrapper th:nth-child(3) { width: 13%; } /* ราคา */
    .menu-wrapper th:nth-child(4) { width: 30%; } /* รายละเอียด */
    .menu-wrapper th:nth-child(5) { width: 25%; } /* ภาพ */

    /* ส่วนเนื้อหาในตาราง (จัดกึ่งกลางทั้งแนวตั้งและแนวนอน) */
    .menu-wrapper td {
        padding: 16px 12px;
        border: none;
        border-bottom: 1px solid #ffe0b2;
        color: #4e342e; /* สีน้ำตาลเข้ม อ่านง่ายเข้ากับสีส้ม */
        vertical-align: middle;
        text-align: center;
        word-wrap: break-word; /* ตัดคำอัตโนมัติถ้าข้อความยาว */
    }

    /* สลับสีแถวให้ดูง่าย */
    .menu-wrapper tr:nth-child(even) {
        background-color: #fff3e0;
    }

    /* เอฟเฟกต์ตอนเอาเมาส์ชี้เมนู */
    .menu-wrapper tr:hover {
        background-color: #ffe0b2;
        transition: 0.2s ease-in-out;
    }

    /* คอลัมน์ที่ 1: รหัสเมนู */
    .menu-wrapper td:nth-child(1) {
        font-weight: bold;
        color: #d84315;
        text-align: center;
    }

    /* คอลัมน์ที่ 2: ชื่ออาหาร */
    .menu-wrapper td:nth-child(2) {
        font-weight: bold;
        font-size: 18px;
        color: #bf360c;
        text-align: center; /* จัดกึ่งกลาง */
    }

    /* คอลัมน์ที่ 3: ราคา (ทำเป็นป้ายราคาสีส้ม) */
    .menu-wrapper td:nth-child(3) {
        font-weight: bold;
        font-size: 18px;
        color: #e65100;
        text-align: center;
    }
    .menu-wrapper td:nth-child(3)::after {
        content: " ฿"; /* เติมสัญลักษณ์บาทต่อท้ายให้อัตโนมัติ */
        font-size: 14px;
    }

    /* คอลัมน์ที่ 4: รายละเอียด */
    .menu-wrapper td:nth-child(4) {
        text-align: center; /* จัดกึ่งกลาง */
        color: #6d4c41;
        font-size: 14px;
        line-height: 1.5;
    }

    /* คอลัมน์ที่ 5: รูปภาพอาหาร */
    .menu-wrapper td:nth-child(5) {
        text-align: center;
    }

    .menu-wrapper img {
        display: block;
        margin: 0 auto; /* จัดรูปให้อยู่กึ่งกลางช่องเป๊ะๆ */
        max-width: 100%;
        border-radius: 12px;
        object-fit: cover;
        height: 130px; /* คุมความสูงให้เท่ากันทุกจาน */
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        border: 3px solid #ffffff;
        transition: transform 0.2s;
    }

    .menu-wrapper img:hover {
        transform: scale(1.05); /* ซูมรูปนิดๆ ตอนเอาเมาส์ชี้ */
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
        </tr>
        @foreach ($products as $p)
            <tr>
                <td>{{$p->id}}</td>
                <td>{{$p->name}}</td>
                <td>{{$p->price}}</td>
                <td>{{$p->desc}}</td>
                <td>
                    <img src="{{ $p->image }}" alt="" width="200">
                </td>
            </tr>
        @endforeach
    </table>
</div>

@endsection
