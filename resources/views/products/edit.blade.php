@extends('Layouts.app')

@section('title', 'แก้ไขสินค้า')

@section('content')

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

