@extends('Layouts.app')

@section('title', 'เพิ่มสินค้าใหม่')

@section('content')

 <form action="{{ route('products.store')}}" method="post">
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
