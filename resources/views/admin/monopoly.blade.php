@extends('layouts.mainweb')

@section('title')
	CEG 2021 - Penpos
@endsection

@section('content')
@php
    $data = $array['data'];
    $detail = $array['detail'];
@endphp
<br><br><br>
<div class="container">
    <label for="">Status = {{ $detail->status }} </label>
    <form action="{{route('penpos.updatestatus')}}" method="post">
        @csrf
        <button name="idpos" type="submit" value="{{Auth::user()->idposes}}">@if ($detail->status == "Available")Available @else Unavailable
            
        @endif</button>
    </form>

    <br>

    <label for="">Add Point</label>
    <form action="{{route('penpos.addpoint')}}" method="post">
        @csrf
        <label for="">Tim</label>
        <select name="idtim" id="">
            @foreach ($data as $d)
                <option value="{{ $d->id }}">{{$d->nama}}</option>
            @endforeach
        </select>
        <input type="hidden" name="idpos" value="{{Auth::user()->idposes}}">
        <label for="">point</label> <input type="text" name="point"><br>
        <button type="submit">Submit</button>
    </form>

    <br>
    <br>

    <label for="">Landmark</label>
    <form action="{{route('penpos.addlandmark')}}" method="post">
        @csrf
        <label for="">Tim</label>
        <select name="idtim" id="">
            @foreach ($data as $d)
                <option value="{{ $d->id }}">{{$d->nama}}</option>
            @endforeach
        </select>
        <input type="hidden" name="idpos" value="{{Auth::user()->idposes}}">
        <button type="submit">Submit</button>
    </form>
</div>

@endsection