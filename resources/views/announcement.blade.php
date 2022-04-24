@extends('layouts.mainweb')

@section('title')
  CEG 2022 - Announcement
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('mainweb/css/winner-podium.css') }}">
	<style>
		/* Semifinal */
		.judul-semi-container {
			display: flex;
			flex-wrap: wrap;
			justify-content: center;
			text-align: center;
		}

		.semifinal-judul {
			width: 100%;
			font-size: 2em;
			margin-bottom: 0px;
		}

		.tutorial-title {
			width: 100%;
			font-size: 2.5em;
		}

		.semifinal-h1 {
			width: 100%;
			font-size: 3.5em;
		}

		.semifinal-item {
			background-color: #01934c;
			color: #dcffe4;
			border-radius: 50px;
			height: 50px;
			margin: 5px 5px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-weight: bold;
			font-size: 1.3em;
		}
	</style>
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
<!-- TITLE SECTION -->
<header class="full-screen d-lg-flex" style="padding-top: .5rem !important">
  <div class="container-fluid text-center">
    <div class="animate-title"> 
      <h1 class="text-title">
        <span>P</span>
        <span>E</span>
        <span>N</span>
        <span>G</span>
        <span>U</span>
        <span>M</span>
        <span>U</span>
        <span>M</span>
        <span>A</span>
        <span>N</span>
        <span>!</span>
      </h1>
    </div>
  </div>
</header>
<!-- END TITLE SECTION -->


{{-- <section id="gathertown-tutorials" class="mb-5">
	<div class="container">
		<div class="row judul-semi-container">
			<h1 class="tutorial-title">TUTORIAL GATHERTOWN</h1>
		</div>
		<div class="row justify-content-center">
			<div class="col-8 d-flex justify-content-center mb-4">
				<iframe width="560" height="315" src="https://www.youtube.com/embed/sZWcv3RO_HM" title="YouTube video player" frameborder="0" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
			</div>
			<div class="col-12 text-center">
				<h3>Link PPT : <a href="https://tinyurl.com/TechnicalMeetingDay3" target="_blank">Link</a></h3>
			</div>
		</div>
	</div>
</section> --}}

<section id="winner">
	<div class="container-fluid">
		<div class="row judul-semi-container">
			<p class="semifinal-judul">Selamat Kepada Kelompok Pemenang</p> 
			<h1 class="semifinal-h1">CEG 2022</h1>
		</div>
		<div class="row">
			<div class="container-podium">
				<div class="winner-podium second">
					<div class="winner-name">TALIUM</div>
					<img src="{{ asset('../mainweb/images/logo/juara2.png') }}" alt="Juara 2">
				</div>
				<div class="winner-podium first">
					<div class="winner-name">INFINITY</div>
					<img src="{{ asset('../mainweb/images/logo/juara1.png') }}" alt="Juara 1">
				</div>
				<div class="winner-podium third">
					<div class="winner-name">XENON</div>
					<img src="{{ asset('../mainweb/images/logo/juara3.png') }}" alt="Juara 3">
				</div>
			</div>
		</div>
	</div>
</section>

<section style="margin-top: -40px; margin-bottom: 100px;">
	<div class="container">
		<div class="row judul-semi-container">
			<h1 class="semifinal-h1">PRE EVENT</h1>
		</div>
		<div class="row justify-content-center">
			<div class="col-md-5">
				<div class="row d-flex justify-content-center mb-3">
					<h3 class="text-uppercase">The Most Favorite</h3>
					<div class="col-12 semifinal-item">TIM BU ARISY</div>
				</div>
				<div class="row d-flex justify-content-center mb-3">
					<h3 class="text-uppercase">The Most Creative</h3>
					<div class="col-12 semifinal-item">URANIUM</div>
				</div>
				<div class="row d-flex justify-content-center mb-3">
					<h3 class="text-uppercase">The Best Product</h3>
					<div class="col-12 semifinal-item">CASSIA</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="final" class="mb-3">
	<div class="contaier">
		<div class="row judul-semi-container">
			<p class="semifinal-judul">Selamat Kepada Kelompok yang Lolos ke Babak</p> 
			<h1 class="semifinal-h1">FINAL</h1>
		</div>
		<div class="row justify-content-center text-center mt-3">
			<div class="col-md-4 mx-1 my-2">
				<div class="row">
					<div class="col-12 semifinal-item">MAJU TAK GENTAR</div>
					<div class="col-12 semifinal-item">TRIOCHLEAR</div>
					<div class="col-12 semifinal-item">UNO</div>
					<div class="col-12 semifinal-item">GATAU</div>
					<div class="col-12 semifinal-item">TIGA SERANGKAI</div>
				</div>
			</div>
			<div class="col-md-4 mx-1 my-2">
				<div class="row">
					<div class="col-12 semifinal-item">TALIUM</div>
					<div class="col-12 semifinal-item">XENON</div>
					<div class="col-12 semifinal-item">WACOM</div>
					<div class="col-12 semifinal-item">INFINITY</div>
					<div class="col-12 semifinal-item">ANONYMOUS</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="semifinal" class="mb-3">
	<div class="container">
		<div class="row judul-semi-container">
			<h1 class="semifinal-h1">SEMIFINAL</h1>
		</div>
		<div class="row justify-content-center text-center mt-3">
			<div class="col-md-3 mx-1 my-2">
				<div class="row">
					<div class="col-12 semifinal-item">CASIA</div>
					<div class="col-12 semifinal-item">TRIOCHLEAR</div>
					<div class="col-12 semifinal-item">GODIVA</div>
					<div class="col-12 semifinal-item">MAJU TAK GENTAR</div>
					<div class="col-12 semifinal-item">XENON</div>
				</div>
			</div>
			<div class="col-md-3 mx-1 my-2">
				<div class="row">
					<div class="col-12 semifinal-item">ARRAKASTA</div>
					<div class="col-12 semifinal-item">TIM PROTON</div>
					<div class="col-12 semifinal-item">SEABORGIUM</div>
					<div class="col-12 semifinal-item">X FACTOR</div>
					<div class="col-12 semifinal-item">SIGMA</div>
				</div>
			</div>
			<div class="col-md-3 mx-1 my-2">
				<div class="row">
					<div class="col-12 semifinal-item">GATAU</div>
					<div class="col-12 semifinal-item">TIGA SERANGKAI</div>
					<div class="col-12 semifinal-item">CHEMISTRIO</div>
					<div class="col-12 semifinal-item">WACOM</div>
					<div class="col-12 semifinal-item">RUN2U</div>
				</div>
			</div>
			<div class="col-md-3 mx-1 my-2">
				<div class="row">
					<div class="col-12 semifinal-item">UNO</div>
					<div class="col-12 semifinal-item">BEBAS KAMU DEH</div>
					<div class="col-12 semifinal-item">ANONYMOUS</div>
					<div class="col-12 semifinal-item">INFINITY</div>
					<div class="col-12 semifinal-item">WILLIAM YOEL BLESMI</div>
				</div>
			</div>
			<div class="col-md-3 mx-1 my-2">
				<div class="row">
					<div class="col-12 semifinal-item">CALON JUARA 1</div>
					<div class="col-12 semifinal-item">URANIUM</div>
					<div class="col-12 semifinal-item">TALIUM</div>
					<div class="col-12 semifinal-item">TIM BU ARISY</div>
					<div class="col-12 semifinal-item">BAMBOLEO</div>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- Announcement SECTION -->
@foreach ($article as $item)
	<div class="announcement">
		<div class="cards">
			<div class="image-data">
				<div class="background-image"></div>
				<div class="public-details">
				<span class="author"><ion-icon name="person-outline"></ion-icon>{{$item->user->name}}</span>
				<span class="date"><ion-icon name="calendar-outline" class="calender"></ion-icon>{{date('F d, Y', strtotime($item->created_at))}}</span>
				</div>
			</div>
			<div class="post-data">
				<h1 class="title-post">{{strtoupper($item->judul)}}</h1>
				<h2 class="subtitle">{{$item->subtitle}}</h2>
				<div class="public-phone">
					<span class="author-phone"><ion-icon name="person-outline"></ion-icon>{{$item->user->name}}</span>
					<span class="date-phone"><ion-icon name="calendar-outline" class="calender"></ion-icon>{{date('F d, Y', strtotime($item->created_at))}}</span>
				</div>
				<p class="description">{{$item->preview}}</p>
				<div class="cta">
					<a href="{{route('article_page', ['id' => $item->id])}}">Read more &rarr;</a>
				</div>
			</div>
		</div>
	</div>        
@endforeach
{{$article->links('layouts.pagination')}}
<!-- END Announcement SECTION -->
@endsection