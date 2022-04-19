@extends('layouts.mainweb')


@section('title')
CEG 2022 - Inventoris
@endsection

@section('content')
<br><br><br><br>
@if (session('success'))
<div class='alert alert-success'>
{{session('success')}}<br>
</div>
@elseif (session('error'))
<div class='alert alert-danger'>
{{session('error')}}<br>
</div>
@endif
<br>
<div class="container">
    <div>
        <h3>Total point: {{Auth::user()->point}}</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
            @if (count($inventory)>0)
                
                @foreach ($inventory as $inv)
                <tr>
                    <td>{{ $inv->barang->nama }}</td>
                    <td>{{ $inv->tdk_terpakai }}</td>
                </tr>
                @endforeach
                @else
                    <tr>
                        <td class="text-center" colspan="4">Belum ada data inventoris!</td>
                    </tr>
                
            @endif
            </tbody>
        </table>
    </div>
    @if ($inventory == null)
        
    @endif
</div>
@endsection