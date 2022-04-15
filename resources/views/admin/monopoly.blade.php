@extends('layouts.mainweb')

@section('title')
	CEG 2022 - Penpos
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
    <div class="row">
        <div class="col-sm-2"></div>
        <div class="col-sm-8"><div class="container-status text-center">@if ($array['detail'] != null)
            @php
                $detail = $array['detail'];
            @endphp
            <h2><label for="">Status = {{ $detail->status }} </label></h2>
            <form action="{{route('penpos.updatestatus')}}" method="post">
                @csrf
                <button class="btn custom-btn custom-btn-link my-3"  style="text-align: right; display:inline-block; font-size:24px; background: #b8ffc9; border-color:#01934c" name="idpos" type="submit" value="{{Auth::user()->idposes}}">@if ($detail->status == "Available")Available @elseif ($detail->status == "Waiting") Waiting @else Unavailable
                    
                @endif</button>
            </form>
        @endif</div></div>
        <div class="col-sm-2"></div>
    </div>
    <br><br><br>
    <div class="row text-center">
        <div class="col-sm"><h2><label for="">Add Point Single</label></h2>
            <form action="{{route('penpos.addpoint')}}" method="post">
                @csrf
                <h5><label for="">Pilih Tim</label></h5>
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
                
                <label for="">point</label> 
                <select name="point" id="">
                    <option value="80000">Win</option>
                    <option value="30000">Lose</option>
                </select>
                <br>
                <button class="btn custom-btn custom-btn-link my-3"  style="text-align: right; display:inline-block; font-size:24px; background: #b8ffc9; border-color:#01934c" type="submit">Submit</button>
            </form>
        </div>

        <div class="col-sm"><h2><label for="">Add Point Battle</label></h2>
            <form action="{{route('penpos.addpoint')}}" method="post">
                @csrf
                <h5><label for="">Pilih Tim</label></h5>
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
                
                <label for="">point</label> 
                <select name="point" id="">
                    <option value="200000">Win</option>
                    <option value="30000">Lose</option>
                    <option value="100000">Draw</option>
                </select>
                <br>
                <button class="btn custom-btn custom-btn-link my-3"  style="text-align: right; display:inline-block; font-size:24px; background: #b8ffc9; border-color:#01934c" type="submit">Submit</button>
            </form>
        </div>
        
        
        <div class="col-sm">
            <h2><label for="">Landmark</label></h2>
            <form action="{{route('penpos.addlandmark')}}" method="post">
                @csrf
                <label for="">Tim</label>
                <select name="idtim" id="">
                    @foreach ($data as $d)
                        <option value="{{ $d->id }}">{{$d->nama}}</option>
                    @endforeach
                </select>
                <input type="hidden" name="idpos" value="{{Auth::user()->idposes}}">
                <button class="btn custom-btn custom-btn-link my-3"  style="text-align: right; display:inline-block; font-size:24px; background: #b8ffc9; border-color:#01934c" type="submit">Submit</button>
            </form>
           
            <div class="row">
                <div class="col-sm"></div>
                <div class="col-sm"><h2><label for="">Add Point Gamebes</label></h2>
                <form action="{{route('penpos.addpoint')}}" method="post">
                    @csrf
                    <h5><label for="">Pilih Tim</label></h5>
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
                    
                    <label for="">point</label> 
                    <input type="text" name="point">
                    <br>
                    <button class="btn custom-btn custom-btn-link my-3"  style="text-align: right; display:inline-block; font-size:24px; background: #b8ffc9; border-color:#01934c" type="submit">Submit</button>
                </form>
                <div class="col-sm"></div>
            </div>
            </div>
        </div>
            
            @if ($array['history'] != null)
                @php
                    $history = $array['history'];
                @endphp
                <div class="row">
                    <div class="col-sm"></div>
                    <div class="col-sm">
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
                </div>
                <div class="col-sm"></div>
                </div>
            @endif</div>
            
        
    
    <br>
    <br>

    
</div>

@endsection