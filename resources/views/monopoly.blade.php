@extends('layouts.mainweb')

@section('title')
	CEG 2022 - Monopoly
@endsection

@section('style')

<link rel="stylesheet" href="{{ asset("mainweb/css/monopoly.css") }}">
	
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
<div class="container-fluid" >
    <div class="row py-3 team-name title-text">
        <div class="col text-center fs-3">
            @if (Auth::user()->tim != null)
            <label for="">Nama Tim: {{Auth::user()->tim->nama}}</label>
            @endif
            
        </div>
        <div class="col text-center fs-3">
            @if (Auth::user()->tim != null)
            <label for="">Poin Tim: {{Auth::user()->tim->history->sum('points')}}</label>
            @endif
            
        </div>
    </div>
    <div class="row">
        <div class="col"></div>
        <div class="col-4 text-center py-2 land-name">
            <span class="fs-2">LAND 1</span>
        </div>
        <div class="col"></div>
    </div>
    <div class="row">
        <div class="col"></div>
        <div class="col-8 justify-content-center">
            <div class="row">
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos1" class="row align-items-center" style="height: 100%;">
                        <button id="pos1" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos1">Inside Out</button>
                        <div class="landmark"></div>
                    </div>
                </div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos2" class="row align-items-center" style="height: 100%;">
                        <button id="pos2" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos2">Find Me</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos3" class="row align-items-center" style="height: 100%;">
                        <button id="pos3" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos3">Draw to Win</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos16" class="row align-items-center" style="height: 100%;">
                        <button id="pos16" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos16">Cerdas Cermat</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos17" class="row align-items-center" style="height: 100%;">
                        <button id="pos17" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos17">Crack the Code</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos18" class="row align-items-center" style="height: 100%;">
                        <button id="pos18" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos18">Sambung Kata</button>
                    </div>
                    <div class="landmark"></div>
                </div>
            </div>
        </div>
        <div class="col"></div>
    </div>
    <div class="row">
        <div class="col-2">
            <div class="row">
                <div class="col-3 fs-2 text-center align-self-center py-5 land-name">
                    L<br>A<br>N<br>D<br><br>5
                </div>
                <div class="col-9">
                    <div class="row">
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos13" class="row align-items-center" style="height: 100%;">
                                <button id="pos13" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos13">2 Fakta 1 Opini</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos14" class="row align-items-center" style="height: 100%;">
                                <button id="pos14" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos14">How Much Do You Know</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos15" class="row align-items-center" style="height: 100%;">
                                <button id="pos15" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos15">Hashi Puzzle</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos28" class="row align-items-center" style="height: 100%;">
                                <button id="pos28" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos28">Spelling Bee</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos29" class="row align-items-center" style="height: 100%;">
                                <button id="pos29" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos29">Memory Survival</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos30" class="row align-items-center" style="height: 100%;">
                                <button id="pos30" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos30">Sudoku</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Keterangan Game --}}
        <div class="col-8 d-flex justify-content-center align-items-center">
            <div class="row text-center">
                <div class="col-10 ">
                    <div class="">
                        <span class="box box-green"> KOSONG </span>
                        <span class="box box-yellow"> MENUNGGU LAWAN </span>
                        <span class="box box-red"> PENUH </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-2">
            <div class="row">
                <div class="col-9">
                    <div class="row">
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos4" class="row align-items-center" style="height: 100%;">
                                <button id="pos4" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos4">Find the Right Cube</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos5" class="row align-items-center" style="height: 100%;">
                                <button id="pos5" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos5">Brain Test</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos6" class="row align-items-center" style="height: 100%;">
                                <button id="pos6" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos6">Chemistry Word</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos19" class="row align-items-center" style="height: 100%;">
                                <button id="pos19" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos19">Tic Tac Toe</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos20" class="row align-items-center" style="height: 100%;">
                                <button id="pos20" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos20">Breaking Code</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                        <div class="col-12 kotak-monopoli text-center">
                            <div id="rowPos21" class="row align-items-center" style="height: 100%;">
                                <button id="pos21" class="fs-3 nama-pos" data-bs-toggle="modal"
                                    data-bs-target="#modalPos21">Let's Count</button>
                            </div>
                            <div class="landmark"></div>
                        </div>
                    </div>
                </div>
                <div class="col-3 fs-2 text-center align-self-center py-5 land-name">
                    L<br>A<br>N<br>D<br><br>2
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col"></div>
        <div class="col-8">
            <div class="row">
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos10" class="row align-items-center" style="height: 100%;">
                        <button id="pos10" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos10">Focus on Me</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-8"></div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos7" class="row align-items-center" style="height: 100%;">
                        <button id="pos7" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos7">Word of Wonders</button>
                    </div>
                    <div class="landmark"></div>
                </div>
            </div>
        </div>
        <div class="col"></div>
    </div>
    <div class="row">
        <div class="col"></div>
        <div class="col-8">
            <div class="row">
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos11" class="row align-items-center" style="height: 100%;">
                        <button id="pos11" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos11">Concentration</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-8"></div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos8" class="row align-items-center" style="height: 100%;">
                        <button id="pos8" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos8">Number Mazzes</button>
                    </div>
                    <div class="landmark"></div>
                </div>
            </div>
        </div>
        <div class="col"></div>
    </div>
    <div class="row">
        <div class="col"></div>
        <div class="col-8">
            <div class="row">
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos12" class="row align-items-center" style="height: 100%;">
                        <button id="pos12" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos12">Guess Who</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos25" class="row align-items-center" style="height: 100%;">
                        <button id="pos25" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos25">Math Search Puzzle</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-4"></div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos22" class="row align-items-center" style="height: 100%;">
                        <button id="pos22" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos22">24th Math</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos9" class="row align-items-center" style="height: 100%;">
                        <button id="pos9" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos9">Remember Me</button>
                    </div>
                    <div class="landmark"></div>
                </div>
            </div>
        </div>
        <div class="col"></div>
    </div>
    <div class="row">
        <div class="col"></div>
        <div class="col-8">
            <div class="row">
                <div class="col-2"></div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos26" class="row align-items-center" style="height: 100%;">
                        <button id="pos26" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos26">Siapakah Aku</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos27" class="row align-items-center" style="height: 100%;">
                        <button id="pos27" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos27">Find the Path</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos24" class="row align-items-center" style="height: 100%;">
                        <button id="pos24" class="fs-3 nama-pos" data-bs-toggle="modal"
                            data-bs-target="#modalPos24">American Says</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-2 kotak-monopoli text-center">
                    <div id="rowPos23" class="row align-items-center" style="height: 100%;">
                        <button id="pos23" class="fs-3 nama-pos" data-bs-toggle="modal" 
                        data-bs-target="#modalPos23">Spill the Brand</button>
                    </div>
                    <div class="landmark"></div>
                </div>
                <div class="col-2"></div>
            </div>
        </div>
        <div class="col"></div>
    </div>
    <div class="row">
        <div class="col-2"></div>
        <div class="col text-center py-2 land-name">
            <span class="fs-2">LAND 4</span>
        </div>
        <div class="col text-center py-2 land-name">
            <span class="fs-2">LAND 3</span>
        </div>
        <div class="col-2"></div>
    </div>
</div>

@foreach ($poses as $pos)
    @if ($pos->status!="Unavailable")
    <div class="modal fade" id="modalPos{{$pos->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #B8FFC9">
                    <h5 class="modal-title" id="exampleModalLabel">{{$pos->nama}}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="display: inline-block; background: transparent; border: none;">X</button>
                </div>
                <div class="modal-body" style="background-color: #DCFFE4">
                    <div class="row">
                        <!-- <div class="col-4">Nama Penjaga Pos</div>
                        <div class="col-8"> : Jesslyne Chenia</div> -->
                        <div class="col-4">Zoom ID</div>
                        <div class="col-8"> : {{$pos->idzoom}}</div>
                        <div class="col-4">Password</div>
                        <div class="col-8"> : {{$pos->passzoom}}</div>
                        <div class="col-4">Link Zoom</div>
                        <div class="col-8"> :
                            <a href="{{$pos->linkzoom}}" target="_blank">Click
                                Me</a>
                        </div>
                    </div>
                </div>
                {{-- <div class="modal-footer" style="background-color: #8FE3AE">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div> --}}
            </div>
        </div>
    </div>
    
    @endif
@endforeach


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
    crossorigin="anonymous"></script>
<script
src="https://code.jquery.com/jquery-3.6.0.js"
integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
crossorigin="anonymous"></script>


    
@endsection

@section('script')
    {{-- @foreach ($poses as $pos)
        @if ($pos->status=="Unavailable")
            <script type="text/javascript">
                $('#pos{{$pos->id}}').prop('disabled', true);
            </script>
        @elseif ($pos->status=="Waiting")
            <script type="text/javascript">
                $('#pos{{$pos->id}}').addClass('waiting');
            </script>
        @endif
        @if ($pos->landmark!=0)
            <script type="text/javascript">
                $('#rowPos{{$pos->id}}').append("<div class='landmark owned'></div>")
            </script>
        @endif
    @endforeach --}}
    <script>
        $(document).ready(function(){
            $.ajax({
                type: 'GET',
                url: '/get_pos_status',
                data: '_token = <?php echo csrf_token() ?>',
                success:function(data){
                   
                    data.msg.forEach(function(item){
                        
                        if (item['status'] == "Unavailable") {
                            $('#pos' + item['id']).prop('disabled', true);
                            
                        }
                        else if(item['status'] == "Waiting"){
                            $('#pos' + item['id']).addClass('waiting');
                        }
                        
                        if(item['landmark'] != 0){
                            $('#rowPos' + item['id']).append("<div class='landmark owned'></div>")
                        }
                        
                    })
                }
            });
        })
    </script>

    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script>

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('256bec44d53a70f4e89d', {
        cluster: 'ap1'
    });

    var channel = pusher.subscribe('my-channel');
    channel.bind('penpos-submit', function(data) { 
        
        data.poses.forEach(function(item){
            
            if (item['status'] == "Unavailable") {
                
                $('#pos' + item['id']).prop('disabled', true);
                $('#pos' + item['id']).removeClass('waiting');
                
            }
            else if(item['status'] == "Waiting"){
                $('#pos' + item['id']).prop('disabled', false);
                $('#pos' + item['id']).addClass('waiting');
            }
            else if(item['status'] == "Available"){
                $('#pos' + item['id']).prop('disabled', false);
                $('#pos' + item['id']).removeClass('waiting');
            }
            
            if(item['landmark'] != 0){
                $('#rowPos' + item['id']).append("<div class='landmark owned'></div>")
            }
            
        })
    });
    </script>
@endsection


