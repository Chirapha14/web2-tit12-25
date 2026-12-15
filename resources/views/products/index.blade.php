@extends('layouts.app')


@section('title', 'รายการสินค้า')


@section('content')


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


@endsection
