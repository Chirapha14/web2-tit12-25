@extends('Layouts.app')

@section('title', 'แก้ไขสินค้า')

@section('content')

    <style>
        /* ฟอนต์ไทยอ่านง่าย */
        @import url('https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap');

        /* กรอบฟอร์มหลักธีมสีเหลือง (จับฟอร์มอัตโนมัติจาก @method('PUT')) */
        form[method="post" i]:has(input[name="_method"][value="PUT"]),
        form[action*="products.update"] {
            font-family: 'Prompt', sans-serif;
            background-color: #FEF9C3; /* เหลืองอ่อนสบายตา */
            max-width: 640px;
            box-sizing: border-box;
            margin: 32px auto;
            padding: 32px 36px;
            border-radius: 20px;
            border: 3px solid #EAB308; /* ขอบสีเหลืองทองชัด */
            box-shadow: 0 10px 25px rgba(161, 98, 7, 0.14);
            position: relative;
        }

        /* หัวข้อด้านบนฟอร์ม โดยไม่ต้องแก้โค้ด HTML เดิม */
        form[method="post" i]:has(input[name="_method"][value="PUT"])::before,
        form[action*="products.update"]::before {
            content: "🍳 แก้ไขสินค้า ✏️";
            display: block;
            background: linear-gradient(135deg, #FACC15 0%, #EAB308 100%);
            color: #3B1806; /* ตัวหนังสือสีน้ำตาลเข้ม คอนทราสต์สูง อ่านง่าย */
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            padding: 14px 20px;
            border-radius: 14px;
            margin-bottom: 24px;
            box-shadow: 0 4px 10px rgba(202, 138, 4, 0.25);
        }

        /* ป้ายกำกับช่องกรอกข้อมูล */
        form[method="post" i]:has(input[name="_method"][value="PUT"]) label,
        form[action*="products.update"] label {
            display: block;
            color: #3B1806; /* สีน้ำตาลเข้ม อ่านชัดบนพื้นเหลือง */
            font-size: 16px;
            font-weight: 700;
            margin-top: 14px;
            margin-bottom: 6px;
            text-align: center;
        }

        /* ใส่เครื่องหมาย * สีแดงให้ "ชื่อสินค้า" และ "ราคา" โดยไม่แก้ HTML */
        form[method="post" i]:has(input[name="_method"][value="PUT"]) label:nth-of-type(1)::after,
        form[method="post" i]:has(input[name="_method"][value="PUT"]) label:nth-of-type(2)::after,
        form[action*="products.update"] label:nth-of-type(1)::after,
        form[action*="products.update"] label:nth-of-type(2)::after {
            content: " *";
            color: #B91C1C;
            font-weight: 700;
        }

        /* ช่องกรอกข้อความ ให้ตัวหนังสืออยู่ตรงกลาง */
        form[method="post" i]:has(input[name="_method"][value="PUT"]) input[type="text"],
        form[action*="products.update"] input[type="text"] {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 16px;
            font-family: 'Prompt', sans-serif;
            font-size: 15px;
            font-weight: 500;
            color: #18181B; /* ตัวหนังสือสีเข้มเกือบดำ อ่านง่ายมาก */
            background-color: #FFFBEB; /* ขาวอมเหลืองนวล */
            border: 2px solid #EAB308;
            border-radius: 10px;
            text-align: center;
            outline: none;
            transition: all 0.2s ease;
        }

        /* เวลาคลิกเข้าไปพิมพ์ */
        form[method="post" i]:has(input[name="_method"][value="PUT"]) input[type="text"]:focus,
        form[action*="products.update"] input[type="text"]:focus {
            background-color: #FFFFFF;
            border-color: #A16207;
            box-shadow: 0 0 0 4px rgba(234, 179, 8, 0.32);
        }

        /* ซ่อน <br> เดิม เพื่อจัดระยะห่างให้พอดีด้วย CSS */
        form[method="post" i]:has(input[name="_method"][value="PUT"]) br,
        form[action*="products.update"] br {
            display: none;
        }

        /* ปุ่มบันทึก */
        form[method="post" i]:has(input[name="_method"][value="PUT"]) button[type="submit"],
        form[action*="products.update"] button[type="submit"] {
            margin-top: 26px;
            width: 100%;
            padding: 14px 20px;
            font-family: 'Prompt', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: #3B1806; /* ตัวหนังสือสีน้ำตาลเข้มบนปุ่มเหลือง อ่านง่าย */
            background: linear-gradient(135deg, #FACC15 0%, #EAB308 100%);
            border: 2px solid #A16207;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(202, 138, 4, 0.28);
            transition: all 0.2s ease;
        }

        form[method="post" i]:has(input[name="_method"][value="PUT"]) button[type="submit"]:hover,
        form[action*="products.update"] button[type="submit"]:hover {
            background: linear-gradient(135deg, #FDE047 0%, #FACC15 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(202, 138, 4, 0.38);
        }

        form[method="post" i]:has(input[name="_method"][value="PUT"]) button[type="submit"]:active,
        form[action*="products.update"] button[type="submit"]:active {
            transform: translateY(0);
        }
    </style>

 <form action="{{ route('products.update', $products)}}" method="post">
  @csrf
  @method('PUT')


  <label for="">ชื่อสินค้า</label>
  <input type="text" name="name" value="{{ $products->name }}">

  <br>

  <label for="">ราคา</label>
  <input type="text" name="price" value="{{ $products->price }}">

  <br>

  <label for="">รายละเอียด</label>
  <input type="text" name="desc" value="{{ $products->desc }}">

  <br>

  <label for="">ลิงค์ภาพ</label>
  <input type="text" name="image" value="{{ $products->image }}">

   <br>

   <button type="submit">บันทึก</button>

 </form>

@endsection
