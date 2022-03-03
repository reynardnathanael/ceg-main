<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monopoli</title>

    <link rel="stylesheet" href="{{ asset("mainweb/css/monopoly.css") }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    
</head>

<body>
    <div class="container-fluid" style="color: #01934c">
        <div class="row title">
            <div class="col text-center fs-1">CEG 2022</div>
        </div>
        <div class="row py-3 team-name">
            <div class="col text-center fs-3">
                <label for="">Nama Tim: {{Auth::user()->tim->nama}}</label>
            </div>
            <div class="col text-center fs-3">
                <label for="">Poin Tim: {{Auth::user()->tim->history->sum('points')}}</label>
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
                                data-bs-target="#modalPos1">S1</button>
                            <div class="landmark"></div>
                        </div>
                    </div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos2" class="row align-items-center" style="height: 100%;">
                            <button id="pos2" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos2">S2</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos3" class="row align-items-center" style="height: 100%;">
                            <button id="pos3" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos3">S3</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos16" class="row align-items-center" style="height: 100%;">
                            <button id="pos16" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos16">B1</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos17" class="row align-items-center" style="height: 100%;">
                            <button id="pos17" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos17">B2</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos18" class="row align-items-center" style="height: 100%;">
                            <button id="pos18" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos18">B3</button>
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
                                        data-bs-target="#modalPos13">S13</button>
                                </div>
                                <div class="landmark"></div>
                            </div>
                            <div class="col-12 kotak-monopoli text-center">
                                <div id="rowPos14" class="row align-items-center" style="height: 100%;">
                                    <button id="pos14" class="fs-3 nama-pos" data-bs-toggle="modal"
                                        data-bs-target="#modalPos14">S14</button>
                                </div>
                                <div class="landmark"></div>
                            </div>
                            <div class="col-12 kotak-monopoli text-center">
                                <div id="rowPos15" class="row align-items-center" style="height: 100%;">
                                    <button id="pos15" class="fs-3 nama-pos" data-bs-toggle="modal"
                                        data-bs-target="#modalPos15">S15</button>
                                </div>
                                <div class="landmark"></div>
                            </div>
                            <div class="col-12 kotak-monopoli text-center">
                                <div id="rowPos28" class="row align-items-center" style="height: 100%;">
                                    <button id="pos28" class="fs-3 nama-pos" data-bs-toggle="modal"
                                        data-bs-target="#modalPos28">B13</button>
                                </div>
                                <div class="landmark"></div>
                            </div>
                            <div class="col-12 kotak-monopoli text-center">
                                <div id="rowPos29" class="row align-items-center" style="height: 100%;">
                                    <button id="pos29" class="fs-3 nama-pos" data-bs-toggle="modal"
                                        data-bs-target="#modalPos29">B14</button>
                                </div>
                                <div class="landmark"></div>
                            </div>
                            <div class="col-12 kotak-monopoli text-center">
                                <div id="rowPos30" class="row align-items-center" style="height: 100%;">
                                    <button id="pos30" class="fs-3 nama-pos" data-bs-toggle="modal"
                                        data-bs-target="#modalPos30">B15</button>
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
                            <span class="box box-green"> Kosong </span>
                            <span class="box box-yellow"> Menunggu Lawan </span>
                            <span class="box box-red"> Penuh</span>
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
                                        data-bs-target="#modalPos4">S4</button>
                                </div>
                                <div class="landmark"></div>
                            </div>
                            <div class="col-12 kotak-monopoli text-center">
                                <div id="rowPos5" class="row align-items-center" style="height: 100%;">
                                    <button id="pos5" class="fs-3 nama-pos" data-bs-toggle="modal"
                                        data-bs-target="#modalPos5">S5</button>
                                </div>
                                <div class="landmark"></div>
                            </div>
                            <div class="col-12 kotak-monopoli text-center">
                                <div id="rowPos6" class="row align-items-center" style="height: 100%;">
                                    <button id="pos6" class="fs-3 nama-pos" data-bs-toggle="modal"
                                        data-bs-target="#modalPos6">S6</button>
                                </div>
                                <div class="landmark"></div>
                            </div>
                            <div class="col-12 kotak-monopoli text-center">
                                <div id="rowPos19" class="row align-items-center" style="height: 100%;">
                                    <button id="pos19" class="fs-3 nama-pos" data-bs-toggle="modal"
                                        data-bs-target="#modalPos19">B4</button>
                                </div>
                                <div class="landmark"></div>
                            </div>
                            <div class="col-12 kotak-monopoli text-center">
                                <div id="rowPos20" class="row align-items-center" style="height: 100%;">
                                    <button id="pos20" class="fs-3 nama-pos" data-bs-toggle="modal"
                                        data-bs-target="#modalPos20">B5</button>
                                </div>
                                <div class="landmark"></div>
                            </div>
                            <div class="col-12 kotak-monopoli text-center">
                                <div id="rowPos21" class="row align-items-center" style="height: 100%;">
                                    <button id="pos21" class="fs-3 nama-pos" data-bs-toggle="modal"
                                        data-bs-target="#modalPos21">B6</button>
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
                                data-bs-target="#modalPos10">S10</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-8"></div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos7" class="row align-items-center" style="height: 100%;">
                            <button id="pos7" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos7">S7</button>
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
                                data-bs-target="#modalPos11">S11</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-8"></div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos8" class="row align-items-center" style="height: 100%;">
                            <button id="pos8" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos8">S8</button>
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
                                data-bs-target="#modalPos12">S12</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos25" class="row align-items-center" style="height: 100%;">
                            <button id="pos25" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos25">B10</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-4"></div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos22" class="row align-items-center" style="height: 100%;">
                            <button id="pos22" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos22">B7</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos9" class="row align-items-center" style="height: 100%;">
                            <button id="pos9" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos9">S9</button>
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
                                data-bs-target="#modalPos26">B11</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos27" class="row align-items-center" style="height: 100%;">
                            <button id="pos27" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos27">B12</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos24" class="row align-items-center" style="height: 100%;">
                            <button id="pos24" class="fs-3 nama-pos" data-bs-toggle="modal"
                                data-bs-target="#modalPos24">B9</button>
                        </div>
                        <div class="landmark"></div>
                    </div>
                    <div class="col-2 kotak-monopoli text-center">
                        <div id="rowPos23" class="row align-items-center" style="height: 100%;">
                            <button id="pos23" class="fs-3 nama-pos" data-bs-toggle="modal" 
                            data-bs-target="#modalPos23">B8</button>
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
        <div class="modal fade" id="modalPos{{$pos->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: #B8FFC9">
                        <h5 class="modal-title" id="exampleModalLabel">{{$pos->nama}}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
    @endforeach
   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
        crossorigin="anonymous"></script>
    <script
  src="https://code.jquery.com/jquery-3.6.0.js"
  integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
  crossorigin="anonymous"></script>
</body>

</html>

@foreach ($poses as $pos)
    @if ($pos->status=="Unavailable")
        <script type="text/javascript">
            $('#pos{{$pos->id}}').prop('disabled', true);
        </script>
    @endif
    @if ($pos->landmark!=0)
        <script type="text/javascript">
            $('#rowPos{{$pos->id}}').append("<div class='landmark owned'></div>")
        </script>
    @endif
@endforeach
