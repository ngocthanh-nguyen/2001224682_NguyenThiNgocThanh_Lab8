@extends('layouts.app')
@section('content')
<h2>Danh sách sản phẩm</h2>
<table border='1'><tr><th>Tên</th><th>Giá</th><th>Danh mục</th><th>Tồn kho</th><th>Hành động</th></tr>
@foreach($products as $p)
<tr><td>{{ $p->name }}</td><td>{{ number_format($p->price) }} đ</td><td>{{ $p->category->name ?? '' }}</td><td>{{ $p->stock }}</td><td><a href='{{ route("products.edit", $p) }}'>Sửa</a> | <form style='display:inline' method='POST' action='{{ route("products.destroy", $p) }}'>@csrf @method('DELETE')<button>Xóa</button></form></td></tr>
@endforeach
</table>
{{ $products->links() }}
@endsection