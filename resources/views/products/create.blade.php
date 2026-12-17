@extends('layouts.app')


@section('title', 'เพิ่มสินค้าใหม่')


@section('content')
    <style>
        /* ฟอนต์ไทยอ่านง่าย */
        @import url('https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap');

        /* ตกแต่งกล่องฟอร์มให้อยู่ตรงกลาง พื้นสีเหลืองครีมอ่อน มีแถบสีเหลืองทองด้านบน */
        form {
            background-color: #FFFDF5;
            max-width: 520px;
            margin: 40px auto;
            padding: 36px 40px;
            border-radius: 16px;
            border: 2px solid #FDE047;
            border-top: 6px solid #EAB308;
            box-shadow: 0 10px 25px -5px rgba(146, 64, 14, 0.12), 0 8px 10px -6px rgba(202, 138, 4, 0.08);
            font-family: 'Prompt', sans-serif;
        }


        /* จัดหัวข้อ Label สีน้ำตาลเข้ม อ่านชัดเจน */
        form label {
            display: block;
            font-weight: 600;
            color: #422006;
            margin-bottom: 8px;
            font-size: 15px;
            letter-spacing: 0.2px;
        }


        /* ตกแต่งช่องกรอกข้อมูล Input */
        form input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            background-color: #FFFFFF;
            border: 1.5px solid #FACC15;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 500;
            color: #1C1917;
            font-family: inherit;
            box-sizing: border-box;
            transition: all 0.2s ease-in-out;
        }


        /* เอฟเฟกต์ตอนเอาเมาส์ชี้ช่อง Input */
        form input[type="text"]:hover {
            border-color: #CA8A04;
            background-color: #FEFCE8;
        }


        /* เอฟเฟกต์ตอนคลิกพิมพ์ในช่อง Input */
        form input[type="text"]:focus {
            outline: none;
            background-color: #FEFCE8;
            border-color: #B45309;
            box-shadow: 0 0 0 4px rgba(250, 204, 21, 0.3);
        }


        /* ซ่อน <br> เดิมไม่ให้ดันระยะห่างเกินจำเป็น และใช้ margin จัดระเบียบแทน */
        form br {
            display: block;
            content: "";
            margin-bottom: 20px;
        }


        /* ตกแต่งปุ่มบันทึกโทนเหลืองทอง ตัวหนังสือสีน้ำตาลเข้มอ่านง่าย */
        form button[type="submit"] {
            width: 100%;
            background: linear-gradient(135deg, #FACC15 0%, #EAB308 100%);
            color: #422006;
            font-size: 16px;
            font-weight: 700;
            font-family: inherit;
            padding: 14px;
            border: 1.5px solid #CA8A04;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 6px;
            box-shadow: 0 4px 12px rgba(202, 138, 4, 0.25);
            transition: all 0.2s ease;
        }


        form button[type="submit"]:hover {
            background: linear-gradient(135deg, #FEF08A 0%, #FACC15 100%);
            box-shadow: 0 6px 16px rgba(202, 138, 4, 0.35);
            transform: translateY(-1px);
        }


        form button[type="submit"]:active {
            transform: translateY(0) scale(0.99);
            box-shadow: 0 2px 6px rgba(202, 138, 4, 0.2);
        }


        /* ตกแต่งปุ่ม "เพิ่มสินค้า" โทนเหลืองอำพัน */
        a[href*="create"] {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #FACC15 0%, #EAB308 100%);
            color: #422006 !important;
            font-family: 'Prompt', sans-serif;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            border: 1.5px solid #CA8A04;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(202, 138, 4, 0.22);
            transition: all 0.2s ease;
            margin: 6px 4px;
        }


        a[href*="create"]:hover {
            background: linear-gradient(135deg, #FEF08A 0%, #FACC15 100%);
            box-shadow: 0 6px 16px rgba(202, 138, 4, 0.32);
            transform: translateY(-1px);
        }


        /* ตกแต่งปุ่ม "หน้าสินค้า" โทนเหลืองอ่อนขอบน้ำตาล อ่านง่าย */
        a:not([href*="edit"]):not([href*="create"]) {
            display: inline-block;
            padding: 10px 20px;
            background-color: #FEF9C3;
            color: #422006 !important;
            font-family: 'Prompt', sans-serif;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border: 1.5px solid #EAB308;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(146, 64, 14, 0.1);
            transition: all 0.2s ease;
            margin: 6px 4px;
        }


        a:not([href*="edit"]):not([href*="create"]):hover {
            background-color: #FEF08A;
            box-shadow: 0 6px 16px rgba(146, 64, 14, 0.16);
            transform: translateY(-1px);
        }
    </style>


     <form action="{{ route('products.store') }}" method="post">
        @csrf
        <label for="">ชื่อสินค้า</label>
        <input type="text" name="name">


        <br>


        <label for="">ราคา</label>
        <input type="text" name="price">


        <br>


        <label for="">รายละเอียด</label>
        <input type="text" name="desc">


        <br>


        <label for="">ลิงค์ภาพ</label>
        <input type="text" name="image">


        <br>


        <button type="submit">บันทึก</button>
    </form>


@endsection
