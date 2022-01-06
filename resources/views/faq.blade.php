@extends('layouts.mainweb')

@section('title')
	CEG 2021 - FAQ
@endsection
@section('content')
<!-- TITLE SECTION -->
<header class="full-screen d-lg-flex jumbotron jumbotron-fluid">
    <div class="container-fluid text-center"> 
		<div class="wavy">
		<span style="--i:1;">F</span>
		<span style="--i:2;">A</span>
		<span style="--i:3;">Q</span>
		</div>
       <p class="lead pb-4 faq-text">Frequently Asked Questions</p>
    </div>
</header>
<!-- END TITLE SECTION -->

<!-- FAQ SECTION -->
<div class="faq-section">
<section>
    <div class="container-fluid">
		<div class="accordion mx-4">
			<div class="accordion-item" id="question1">
				<a class="accordion-link" href="#question1">
					<p class="ask">Pendaftaran dapat dilakukan hingga kapan?</p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Pendaftaran sudah dibuka mulai tanggal 11 Januari 2022 hingga 8 April 2022. Untuk periode early bird dari 11 Januari 2022 hingga tanggal 11 Februari 2022.</p>
				</div>
			</div>

			<div class="accordion-item" id="question2">
				<a class="accordion-link" href="#question2">
					<p class="ask">Bagaimana cara mendaftar menjadi peserta CEG 2022? </p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Pendaftaran CEG dapat dilakukan di website cegubaya2022.com .</p>
				</div>
			</div>

			<!-- <div class="accordion-item" id="question3">
				<a class="accordion-link" href="#question3">
					<p class="ask">Persyaratan untuk menjadi peserta CEG 2021?</p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<ion-icon name="remove-outline" class="remove"></ion-icon>
				</a>
				<div class="answer">
					<p>Peserta CEG 2021 harus membentuk tim yang terdiri dari 3 orang, dapat berasal dari
						jurusan yang berbeda, angkatan yang berbeda namun berasal di sekolah yang sama.</p>
						<p>Masing – masing perserta CEG 2021 harus mempunyai min. 2 gadget, dan mempunyai
							koneksi internet</p>
				</div>
			</div> -->

			<div class="accordion-item" id="question4">
				<a class="accordion-link" href="#question4">
					<p class="ask">Untuk pendaftaran 3 tim terdapat potongan untuk harga pendaftaran. Kalau misal mendaftar 6 tim (atau kelipatan 3 lainnya), apakah tetap berlaku? </p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Tetap berlaku, namun harus mendaftar sebanyak kelipatannya pada website karena hanya ada opsi mendaftar 1, 2, atau 3 tim saja </p>
				</div>
			</div>

			<div class="accordion-item" id="question5">
				<a class="accordion-link" href="#question5">
					<p class="ask">Jika sebelum hari perlombaan CEG 2022, ingin membatalkan pendaftaran apakah uang pendaftaran akan kembali? </p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Untuk kasus tersebut, perwakilan tim dapat mengontak salah satu CP yang tertera pada poster untuk mengurus pembatalan pendaftaran. Uang pendaftaran dapat dikembalikan namun dengan syarat dan ketentuan yang berlaku .</p>
				</div>
			</div>

			<div class="accordion-item" id="question6">
				<a class="accordion-link" href="#question6">
					<p class="ask">Jika sudah memasuki hari perlombaan CEG 2022 dan secara mendadak terdapat salah satu anggota berhalangan dan ingin mengundurkan diri, apakah uang pendaftaran dapat dikembalikan setengahnya? </p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Setelah melewati hari perlombaan (baik dari hari pertama hingga hari ketiga), uang pendaftaran tidak akan dikembalikan jika ada tim yang ingin mengundurkan diri secara mendadak. </p>
				</div>
			</div>

			<div class="accordion-item" id="question7">
				<a class="accordion-link" href="#question7">
					<p class="ask">Apakah keterlambatan tim peserta dalam mengikuti setiap babak dapat mempengaruhi nilai keseluruhan? </p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Tidak, untuk keterlambatan hanya akan mendapatkan konsekuensi tim peserta tersebut akan ketinggalan penjelasan terkait babak pada hari itu. </p>
				</div>
			</div>

			<div class="accordion-item" id="question8">
				<a class="accordion-link" href="#question8">
					<p class="ask">Kapan lomba diadakan?</p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					
					<p><i>Technical Meeting</i>: 16 April 2022.</p>
					<p><i>Main Event</i>: 22-24 April 2022.</p>
				</div>
			</div>

			<div class="accordion-item" id="question9">
				<a class="accordion-link" href="#question9">
					<p class="ask">Apakah terdapat batasan jumlah tim yang mendaftar (dari tiap sekolah)?</p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Tidak terdapat batasan jumlah tim.</p>
				</div>
			</div>

			<div class="accordion-item" id="question10">
				<a class="accordion-link" href="#question10">
					<p class="ask">Dimana saya dapat memperoleh infomasi terkait CEG 2022?</p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Info CEG 2022 akan dibagikan di instagram &commat;ceg.ubaya, cegubaya.com, selain itu juga
						dapat menghubungi CP:</p>
						<p>OA line: &commat;bgt6574p</p>
						<p>Caren: 082281347064 (WA)</p>
						<p>Yenni: 081934692608 (WA)</p>
				</div>
			</div>

			<div class="accordion-item" id="question11">
				<a class="accordion-link" href="#question11">
					<p class="ask">Dimana saya dapat melihat kisi-kisi perlombaan?</p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Untuk kisi-kisi dapat dilihat di Instagram dan website CEG 2022 setelah TM berlangsung.</p>
				</div>
			</div>

			<div class="accordion-item" id="question12">
				<a class="accordion-link" href="#question12">
					<p class="ask">Apakah wajib mengikuti <i>Technical Meeting</i>?</p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Setiap Tim wajib mengirimkan minimal 1 perwakilan saat <i>Technical Meeting</i>.</p>
				</div>
			</div>

			<div class="accordion-item" id="question13">
				<a class="accordion-link" href="#question13">
					<p class="ask">Batas pendaftaran CEG hingga kapan?</p>
					<ion-icon name="add-outline" class="add"></ion-icon>
					<!-- <ion-icon name="remove-outline" class="remove"></ion-icon> -->
				</a>
				<div class="answer">
					<p>Pendaftaran CEG dibuka dari 11 Januari 2022 hingga 8 April 2022. </p>
				</div>
			</div>

		</div>
    </div>
</section>
</div>
<!-- FAQ SECTION -->