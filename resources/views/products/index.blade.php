@extends('layouts.app')

@section('title', 'รายการสินค้า')

@section('content')

    <style>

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
