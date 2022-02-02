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
    <div class="row justify-content-end">
    <div class="col-1">
    <div class="container" style="background: #5cc990; border: 2px solid #8fe3ae; border-radius: 100px;">
     <h3 id="timer" style="color: #cfe9d9">10</h3>
    </div>
    </div>
  </div> 
       <div class="row">
           <div class="col-12">
               <div class="container my-3 shadow p-5 " style="background: #5cc990; border: 2px solid #8fe3ae;border-radius: 100px;">
                   <h3 style="color: #cfe9d9">Q: Lorem ipsum dolor sit amet consectetur adipisicing elit. Quae molestiae earum quam ducimus eveniet dolorem voluptatum voluptates fugit aperiam voluptatibus.</h4>
               </div>
           </div>
           <div class="col-md-6">
           <div id="A" class="answer container my-3 shadow p-5 "  style="background: #8fe3ae;  border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('A', 'B')">
                   <h5>A: Lorem ipsum dolor sit amet consectetur adipisicing elit. Quae molestiae earum quam ducimus eveniet dolorem voluptatum voluptates fugit aperiam voluptatibus.</h4>

               </div>
           </div>
           <div class="col-md-6">
           <div id="B" class="answer container my-3 shadow p-5" style="background: #8fe3ae;border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('B', 'B')">
                   <h5>B: Lorem ipsum dolor sit amet consectetur adipisicing elit. Quae molestiae earum quam ducimus eveniet dolorem voluptatum voluptates fugit aperiam voluptatibus.</h4>

               </div>
           </div>
           <div class="col-md-6">
           <div id="C" class="container my-3 shadow p-5" style="background: #8fe3ae; border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('C', 'B')">
                   <h5>C: Lorem ipsum dolor sit amet consectetur adipisicing elit. Quae molestiae earum quam ducimus eveniet dolorem voluptatum voluptates fugit aperiam voluptatibus.</h4>
               </div>
           </div>
           <div class="col-md-6">
           <div id="D" class="container my-3 shadow p-5" style="background: #8fe3ae;border: 2px solid #8fe3ae;border-radius: 100px;" onclick="answerQuestion('D', 'B')">
                   <h5>D: Lorem ipsum dolor sit amet consectetur adipisicing elit. Quae molestiae earum quam ducimus eveniet dolorem voluptatum voluptates fugit aperiam voluptatibus.</h4>
               </div>
           </div>
       </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script>
        $( document ).ready(function() {
            function readyFn(  ) 
            {
                const stopwatch = document.getElementById("timer");
                if(Number(stopwatch.innerText) > 0)
                {
                    const temp = Number(stopwatch.innerText) - 1;
                    stopwatch.innerText = temp
                }
            }
            setInterval(readyFn, 1000);
            
        });
        function answerQuestion (option, RightAnswer){
                if(option == RightAnswer){
                    $("#" + option).css('background', 'green');
                }else{
                    $("#" + option).css('background', 'red');
                }
        }
    </script>
@endsection