@extends('layouts.mainweb')

@section('title')
	CEG 2022 - quiz
@endsection
@section('content')
<header class="full-screen d-lg-flex jumbotron jumbotron-fluid">
    <div class="container-fluid text-center"> 
		<div class="wavy">
		<span style="--i:1;">Q</span>
		<span style="--i:2;">U</span>
		<span style="--i:3;">I</span>
        <span style="--i:4;">Z</span>
		</div>
  
    </div>
</header>
   
    <div class="container">
        <div class="row">
            
            @foreach ($soals as $s)
            <div class="col">
            
            {{-- <form action="{{route('quiz.getSoal')}}">
            @csrf  --}}
            
            {{-- <input type="hidden" name="nomorSoal" value="{{$s->id}}"> --}}
            {{-- <button class="btn btn-primary" type="submit" >{{$s->id}}</button> --}}
            {{-- </form> --}}
                <button onclick="dapatSoal({{$s->id}})" class="btn btn-primary">{{$s->id}}</button>
                {{-- <a href="" onclick="dapatSoal('{{$s->id}}')" class="btn btn-dark btn-soal">{{$s->id}}</a> --}}
            </div>
            @endforeach
            
        </div>
        
    <div class="row justify-content-end">
    <div class="col-1">
    {{-- <div class="container" style="background: #5cc990; border: 2px solid #8fe3ae; border-radius: 100px;"> --}}
     {{-- <h3 id="timer" style="color: #cfe9d9">10</h3> --}}
     <h3 class="timer"> <span class="min"></span>:<span class="sec"></span>

        <button type="button" class="btn btn-light" id="timerToggle">Start/Stop</button>
     </h3>
     {{-- <button type="button" class="btn btn-light" id="timerStart">Start</button>
     <button type="button" class="btn btn-light" id="timerStop">Stop</button> --}}
    </div>
    {{-- </div> --}}
  </div> 
  <div class="container">
    <div class="row">
        <p>LIFE</p>
        <div id="hati" style="white-space: nowrap"></div>
     </div>
  </div>
  {{-- @if ($load_soal == 'yes') --}}
    <div class="row">
        <div class="col-12">
            <div class="container my-3 shadow p-5 " style="background: #5cc990; border: 2px solid #8fe3ae;border-radius: 100px;">
                <h3 id="soal-ditampilkan" style="color: white"></h3>
            </div>
        </div>
    </div>

    <div id="jawaban" class="row">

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
        function dapatSoal(id) {
            $.ajax({
                type: 'POST',
                url: "{{ route('quiz.postSoal') }}",
                data:{
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id' : id,
                },
                success: function(data) {
                    $("#soal-ditampilkan").html(data.soal_sekarang.soal);
                    let colJawaban = "";
                    let index = 0;
                    let pilihanJawaban = "";
                    $.each(data.jawabans, (key, jawaban) => {
                        colJawaban += `<div class="col-md-6">`;
                        colJawaban += `<div id="${jawaban.id}" class="answer container my-3 shadow p-5 "  style="background: #8fe3ae;  border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('${jawaban.id}', '${data.jawaban_benar.id}')">`;
                        if (index==0) pilihanJawaban = "A";
                        if (index==1) pilihanJawaban = "B";
                        if (index==2) pilihanJawaban = "C";
                        if (index==3) pilihanJawaban = "D";
                        colJawaban += `<h5>` + pilihanJawaban + `. ${jawaban.jawaban}</h5>`;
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
                       seconds = 30;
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
        // var n = 3
        function answerQuestion (option, RightAnswer){
            if(option == RightAnswer){
                $("#" + option).css('background', 'green');
            }else{
                $("#" + option).css('background', 'red');
                n-=1
                var b = '<h1 style="white-space: nowrap">&hearts;</h1>'
                var awal = ''
                for (i = 0; i < n; ++i) {
                    awal += b
                }
                $("#hati").html(awal);
            }
        }

        var b = '<h1 style="white-space: nowrap">&hearts;</h1>'
        var awal = ''
        for (i = 0; i < n; ++i) {
            awal += b
        }
        $("#hati").html(awal);
    </script>
@endsection