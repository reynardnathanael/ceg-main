@extends('layouts.mainweb')

@section('title')
	CEG 2022 - quiz
@endsection

@section('style')
    <style>
        .btn-start-restart {
            white-space: nowrap;
            display: inline-block;
            margin-top: 30px;
            border-radius: 10px;
            background-color: #b8ffc9;
            box-shadow: 5px 5px 5px rgba(0, 0, 0, .2);
            border: none;
        }
    </style>
@endsection

@section('content')
<header class="full-screen d-lg-flex jumbotron jumbotron-fluid" style="padding-top: 2.5rem;">
    <div class="container-fluid text-center"> 
		<div class="wavy">
		<span style="--i:1;">Q</span>
		<span style="--i:2;">U</span>
		<span style="--i:3;">I</span>
        <span style="--i:4;">Z</span>
		</div>
    </div>
</header>
   
    <div class="container mt-4">
        <div class="row justify-content-center">
            @foreach ($soals as $s)
           
            <div class="col-1 mt-1">
            
            {{-- <form action="{{route('quiz.getSoal')}}">
            @csrf  --}}
            
            {{-- <input type="hidden" name="nomorSoal" value="{{$s->id}}"> --}}
            {{-- <button class="btn btn-primary" type="submit" >{{$s->id}}</button> --}}
            {{-- </form> --}}
                <button id="soal{{$s->id}}" onclick="dapatSoal({{$s->id}})" class="btn custom-btn custom-btn-bg custom-btn-link" style="color:white !important">{{$s->id}}</button>
                {{-- <a href="" onclick="dapatSoal('{{$s->id}}')" class="btn btn-dark btn-soal">{{$s->id}}</a> --}}
            </div>
            @endforeach
            
        </div>
        
    <div class="row justify-content-end">
    <div class="col-1 mt-3">
    {{-- <div class="container" style="background: #5cc990; border: 2px solid #8fe3ae; border-radius: 100px;"> --}}
     {{-- <h3 id="timer" style="color: #cfe9d9">10</h3> --}}
     <h3 class="timer" style="white-space: nowrap; display:inline-block"> <span class="min"></span>:<span class="sec"></span>
        <br>
        <div style="margin-left: -100px">
            <button style="background-color:red; color:white" type="button" class="btn btn-light btn-start-restart" onclick="kurangi()">Minus</button>
            <button type="button" class="btn btn-light btn-start-restart" id="timerToggle">Start/Stop</button>
            <button type="button" class="btn btn-light btn-start-restart" id="timerRefresh">Refresh</button>    
        </div>
     </h3>
     {{-- <button type="button" class="btn btn-light" id="timerStart">Start</button>
     <button type="button" class="btn btn-light" id="timerStop">Stop</button> --}}
    {{-- </div> --}}
    </div>
  </div> 
  <div class="container">
    <div class="row" style="white-space: nowrap">
        <div id="hati" style="white-space: nowrap; display:inline-block"></div>
        <button id="total" class="btn custom-btn custom-btn-link my-3" 
        style="text-align: right; display:inline-block; font-size:24px; background: #b8ffc9; border-color:#01934c" disabled></button>
    </div>
  </div>
  {{-- @if ($load_soal == 'yes') --}}
    <div class="row">
        <div class="col-12">
            <div class="container my-3 shadow p-5 " style="background: #5cc990; border: 2px solid #8fe3ae;border-radius: 100px;">
                <h4 id="soal-ditampilkan" style="color: white; padding:25px 65px; text-align:justify;"></h4>
            </div>
        </div>
    </div>

    <div id="jawaban" class="row mb-5">

    </div>
    {{-- @foreach ($jawaban_sekarang as $js)
        <div class="col-md-6">
            <div id="A" class="answer container my-3 shadow p-5 "  style="background: #8fe3ae;  border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('{{$js->id}}', '{{$jawaban_benar->id}}')">
                <h5>A: {{$js->jawaban}}</h4>
            </div>
        </div>
    @endforeach

    <div class="col-md-6">
        <div id="{{$jawaban_sekarang[0]->id}}" class="answer container my-3 shadow p-5 "  style="background: #8fe3ae;  border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('{{$jawaban_sekarang[0]->id}}', '{{$jawaban_benar->id}}')">
            <h5>A: {{$jawaban_sekarang[0]->jawaban}}</h4>
        </div>
    </div>
    <div class="col-md-6">
    <div id="{{$jawaban_sekarang[1]->id}}" class="answer container my-3 shadow p-5" style="background: #8fe3ae;border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('{{$jawaban_sekarang[1]->id}}', '{{$jawaban_benar->id}}')">
            <h5>B: {{$jawaban_sekarang[1]->jawaban}}</h4>

        </div>
    </div>
    <div class="col-md-6">
    <div id="{{$jawaban_sekarang[2]->id}}" class="container my-3 shadow p-5" style="background: #8fe3ae; border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('{{$jawaban_sekarang[2]->id}}', '{{$jawaban_benar->id}}')">
            <h5>C: {{$jawaban_sekarang[2]->jawaban}}</h4>
        </div>
    </div>
    <div class="col-md-6">
    <div id="{{$jawaban_sekarang[3]->id}}" class="container my-3 shadow p-5" style="background: #8fe3ae;border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('{{$jawaban_sekarang[3]->id}}', '{{$jawaban_benar->id}}')">
            <h5>D: {{$jawaban_sekarang[3]->jawaban}}</h4>
        </div>
    </div> --}}
    
  {{-- @endif --}}
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script>
        var kode = 0;
        var jumlah = 0;
        var idsoal = null;
        
        function dapatSoal(id) {
            idsoal = id;
            $.ajax({
                type: 'POST',
                url: "{{ route('quiz.postSoal') }}",
                data:{
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id' : id,
                },
                success: function(data) {
                    
                    console.log(data.soal_sekarang.id);
                    if (data.soal_sekarang.id == 3 || data.soal_sekarang.id == 5 || data.soal_sekarang.id == 7 || data.soal_sekarang.id == 8
                    || data.soal_sekarang.id == 9 || data.soal_sekarang.id == 19 || data.soal_sekarang.id == 20) {
                        $("#soal-ditampilkan").html(`<center><img src="{{asset("mainweb/images/quizz/` + data.soal_sekarang.id + `.jpeg")}}"></center>`);
                    }
                    else {
                        $("#soal-ditampilkan").html(data.soal_sekarang.soal);
                    }
                    
                    let colJawaban = "";
                    let index = 0;
                    let pilihanJawaban = "";
                    kode = id;
                    let gambar = 21;
                    $.each(data.jawabans, (key, jawaban) => {
                        colJawaban += `<div class="col-md-6">`;
                        colJawaban += `<div id="${jawaban.id}" class="answer container my-3 shadow p-5 "  style="background: #8fe3ae;  border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('${jawaban.id}', '${data.jawaban_benar.id}')">`;
                        if (index==0) pilihanJawaban = "A";
                        if (index==1) pilihanJawaban = "B";
                        if (index==2) pilihanJawaban = "C";
                        if (index==3) pilihanJawaban = "D";
                        if (data.soal_sekarang.id == 19) {
                            colJawaban += `<h5 style="padding: 10px 25px;">` + pilihanJawaban + `. <img style="padding-left:50px; max-height:200px" src="{{asset("mainweb/images/quizz/` + gambar + `.jpg")}}"></h5>`;
                            gambar += 1;
                        }
                        else {
                            colJawaban += `<h5 style="padding: 10px 25px;">` + pilihanJawaban + `. ${jawaban.jawaban}</h5>`;
                        }
                        colJawaban += `</div>`;
                        colJawaban += `</div>`;
                        index++;
                    })
                    $("#jawaban").html(colJawaban);
                }
            })
        }
        // $('.btn-soal').on('click', function(){
        //     console.log($(this).data('id'))

        //     $.ajax({
        //         url: "{{route('quiz.getSoal')}}"
        //     })
        // })
        // $( document ).ready(function() {
        //     // $('#timerStart').click(function(){
        //     //     alert('test');
        //     // });
        //     // function readyFn(  ) 
        //     // {
        //     //     const stopwatch = document.getElementById("timer");
        //     //     if(Number(stopwatch.innerText) > 0)
        //     //     {
        //     //         const temp = Number(stopwatch.innerText) - 1;
        //     //         stopwatch.innerText = temp
        //     //     }
        //     // }
        //     // setInterval(readyFn, 1000);
            

        // });
            
        var timer = $('.timer');
        var leadingZero = function(n){
            if(n<10&&n>=0) return '0' + n;
            else return n;
        }
        var minutes = 0;
        var seconds = 25;
        var clicked = true;
        var counter;

        $('#timerToggle').click(function(){
           if(clicked){
               counter = setInterval(function(){
                   var m = $('.min', timer),
                   s = $('.sec', timer);
                   if(seconds === 0){
                       alert('Waktu habis!')
                       seconds = 25;
                       clearInterval(counter);
                   }
                   else{
                       seconds--
                   }
                   m.text(minutes);
                   s.text(leadingZero(seconds));
               }, 1000);
           } else{
               clearInterval(counter);
           }
           clicked = !clicked;
        });
        
        $('#timerRefresh').click(function(){
            if(clicked){
               counter = setInterval(function(){
                   var m = $('.min', timer),
                   s = $('.sec', timer);
                   seconds = 25;
                   clearInterval(counter);
                   m.text(minutes);
                   s.text(leadingZero(seconds));
                   
               }, 1000);
           } else{
               clearInterval(counter);
           }
           
        });
        var n = 3;

        function kurangi (){
            n-=1
            var b = '<h1 style="white-space: nowrap; display: inline-block; color: red;">&hearts;&nbsp;&nbsp;</h1>'
            var awal = ''
            for (i = 0; i < n; ++i) {
                awal += b
            }
            $("#hati").html(awal);
            if(n==0)
            {
                alert("Game Over!");
            }
        }
        
        function answerQuestion (option, RightAnswer){
            $('#soal'+idsoal).css('background','red');
            if(option == RightAnswer){
                $("#" + option).css('background', 'green');
                if (kode==1 || kode==11 || kode==21)
                {
                    jumlah+=20;
                }
                if (kode==2 || kode==12 || kode==22)
                {
                    jumlah+=40;
                }
                if (kode==3 || kode==13 || kode==23)
                {
                    jumlah+=60;
                }
                if (kode==4 || kode==14 || kode==24)
                {
                    jumlah+=80;
                }
                if (kode==5 || kode==15 || kode==25)
                {
                    jumlah+=100;
                }
                if (kode==6 || kode==16 || kode==26)
                {
                    jumlah+=120;
                }
                if (kode==7 || kode==17 || kode==27)
                {
                    jumlah+=140;
                }
                if (kode==8 || kode==18 || kode==28)
                {
                    jumlah+=160;
                }
                if (kode==9 || kode==19 || kode==29)
                {
                    jumlah+=180;
                }
                if (kode==10 || kode==20 || kode==30)
                {
                    jumlah+=200;
                }
                $("#total").html(jumlah);
            }else{
                $("#" + option).css('background', 'red');
                n-=1
                var b = '<h1 style="white-space: nowrap; display: inline-block; color: red;">&hearts;&nbsp;&nbsp;</h1>'
                var awal = ''
                for (i = 0; i < n; ++i) {
                    awal += b
                }
                $("#hati").html(awal);
                if(n==0)
                {
                    alert("Game Over!");
                }
            }
        }

        var b = '<h1 style="white-space: nowrap; display: inline-block; color: red;">&hearts;&nbsp;&nbsp;</h1>'
        var awal = ''
        for (i = 0; i < n; ++i) {
            awal += b
        }
        $("#hati").html(awal);
        $("#total").html(jumlah);
    </script>
@endsection