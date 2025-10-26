@extends('layouts/contentNavbarLayout')

@section('title', 'Barang di Bawah Safety Stock')

@section('content')
  <h4>Daftar Barang di Bawah Safety Stock</h4>
  <table class="table">
    <thead>
      <tr>
        <th>Nama Barang</th>
        <th>Stok</th>
        <th>Safety Stock</th>
      </tr>
    </thead>
    <tbody>
      @foreach($barang as $b)
        <tr>
          <td>{{ $b->nama }}</td>
          <td>{{ $b->stok }}</td>
          <td>{{ $b->safety_stock }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection