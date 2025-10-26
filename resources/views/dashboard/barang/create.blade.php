@extends('layouts.app')

@section('content')
<h1>Tambah Barang Baru</h1>

@if($errors->any())
    <div style="color:red">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('barang.store') }}" method="POST">
    @csrf
    <label>Nama Barang:</label>
    <input type="text" name="name" required><br><br>

    <label>Stok:</label>
    <input type="number" name="stock" value="0" min="0" required><br><br>

    <label>Average Daily Demand:</label>
    <input type="number" name="average_daily_demand" value="0" min="0" required><br><br>

    <label>Lead Time (hari):</label>
    <input type="number" name="lead_time" value="0" min="0" required><br><br>

    <label>Standar Deviasi Permintaan (opsional):</label>
    <input type="number" name="demand_std_dev" value="{{ old('demand_std_dev') }}"><br><br>

    <button type="submit">Simpan Barang</button>
</form>
@endsection
