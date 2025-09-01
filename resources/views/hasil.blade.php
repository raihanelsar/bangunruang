@extends('app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Hasil Perhitungan</h4>
    </div>
    <div class="card-body">
        <h5>Bangun: {{ ucfirst(str_replace('_', ' ', $bangun)) }}</h5>
        <table class="table table-bordered mt-3">
            <tr>
                <th>Volume</th>
                <td>{{ number_format($hasil['volume'], 2) }}</td>
            </tr>
            <tr>
                <th>Luas Permukaan</th>
                <td>{{ number_format($hasil['luas_permukaan'], 2) }}</td>
            </tr>
        </table>
        <a href="{{ route('home') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
