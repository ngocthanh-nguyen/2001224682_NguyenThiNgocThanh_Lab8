@extends('layouts.app')
@section('content')
<h2>{{ $isEdit ? 'Chỉnh sửa' : 'Tạo' }} sản phẩm</h2>
<form method='POST' action='{{ $action }}'>@csrf @if($isEdit) @method('PUT') @endif
<x-input label='Tên sản phẩm' name='name' :value='$product->name ?? ""' />
<x-input label='Giá' name='price' type='number' :value='$product->price ?? ""' />
<x-input label='Tồn kho' name='stock' type='number' :value='$product->stock ?? ""' />
<button type='submit'>Lưu</button>
</form>
@endsection