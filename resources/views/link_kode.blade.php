@extends('layouts.mainweb')

@section('title')
  CEG 2022 - Link Video
@endsection

@section('content')
<br><br><br><br><br>
<!-- TITLE SECTION -->
    @if ($validatorKode != null)
    <h2 style="text-align: center" ><a target="blank" rel="noopener" href="{{$validatorKode->link}}">Klik untuk mendapat video!</a></h2>
        
    @else
        <h2>kode tidak valid</h2>
    @endif
@endsection