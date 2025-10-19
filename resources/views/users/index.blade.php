@extends('layouts.app')
@section('content')
<h2>Users & Profiles</h2>
<table border='1'><tr><th>Tên</th><th>Email</th><th>Địa chỉ</th><th>Điện thoại</th></tr>
@foreach($users as $u)
<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->profile->address ?? 'N/A' }}</td><td>{{ $u->profile->phone ?? 'N/A' }}</td></tr>
@endforeach
</table>
@endsection