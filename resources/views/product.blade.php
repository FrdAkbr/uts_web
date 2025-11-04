@extends('layouts.masterlayout')
@section('title','halaman fitur')
@section('content')
<h1>
{{$product['id']}}
{{$product['barang']}}
{{$product['harga']}}


</h1>
@endsection
