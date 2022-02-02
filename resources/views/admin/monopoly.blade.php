@extends('layouts.mainweb')

@section('title')
	CEG 2021 - Penpos
@endsection

@section('content')
<br>
@if (session('success'))
<div class='alert alert-success'>
{{session('success')}}<br>
</div>
@elseif (session('error'))
<div class='alert alert-danger'>
{{session('error')}}<br>
</div>
@endif
@php
    $data = $array['data'];
    
@endphp
<br><br><br>
<div class="container">
    @if ($array['detail'] != null)
        @php
            $detail = $array['detail'];
        @endphp
        <label for="">Status = {{ $detail->status }} </label>
        <form action="{{route('penpos.updatestatus')}}" method="post">
            @csrf
            <button name="idpos" type="submit" value="{{Auth::user()->idposes}}">@if ($detail->status == "Available")Available @else Unavailable
                
            @endif</button>
        </form>
    @endif

    <label for="">Add Point</label>
    <form action="{{route('penpos.addpoint')}}" method="post">
        @csrf
        <label for="">Tim</label>
        <select name="idtim" id="">
            @foreach ($data as $d)
                <option value="{{ $d->id }}">{{$d->nama}}</option>
            @endforeach
        </select>
        @if ($array['pos'])
        @php
            $pos = $array['pos'];
        @endphp
            <select name="idpos" id="">
            @foreach ($pos as $p)
                <option value="{{ $p->id }}">{{$p->nama}}</option>
            @endforeach
        </select>
        @else
        <input type="hidden" name="idpos" value="{{Auth::user()->idposes}}">
        @endif
        
        <label for="">point</label> <input type="text" name="point" required><br>
        <button type="submit">Submit</button>
    </form>

    <br>
    <br>

    @if($array['history']==null)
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
    @endif

    @if ($array['history'] != null)
        @php
            $history = $array['history'];
        @endphp
        <table class="table table-bordered">
            <tr>
                <td>Nama Tim</td>
                <td>Nama Pos</td>
                <td>Poin</td>
                <td>Aksi</td>
            </tr>
            
               
                @foreach ($history as $h)
                <form action="{{route('penpos.changepoint')}}" method="post">
                @csrf
                <tr>
                    <input type="hidden" name="id" value="{{$h->id}}">
                    {{-- <input type="hidden" name="poses_id" value="{{$h->poses_id}}"> --}}
                    <td>{{$h->Tim->nama}}</td>
                    <td>{{$h->Pos->nama}}</td>
                    <td><input name="point" value={{$h->points}}></td>
                    <td><button type="submit">Ubah</button></td>
                </tr>
                </form>
                @endforeach
            
        </table>
    @endif
</div>

@endsection