@extends('layouts.mainweb')

@section('title')
CEG 2022 - Rekap Poin Acara
@endsection

@section('content')
<br>
<br>
<div class="row">
    <div class="col"></div>
    <div class="col">

<table class="table table-bordered">
    <tr>
        <td>Ranking</td>
        <td>Nama Tim</td>
        <td>Poin</td>
    </tr>
        @foreach ($rekap as $r)

        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$r->name}}</td>
            <td>{{$r->saldo}}</td>
        </tr>

        @endforeach
    
</table>

    </div>
    <div class="col"></div>
</div>
@endsection