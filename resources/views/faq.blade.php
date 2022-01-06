@extends('layouts.mainweb')

@section('title')
	CEG 2022 - FAQ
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
<html>
    <head>
        <title> FAQ</title>
        <link rel="stylesheet" type="text/css" href="style.css">
    </head>
    <body>
        <div class="acordion-container">
            <div class="accordion">
                <div class="contentBx">
                    <div class="label">
                        <p>Pendaftaran dapat dilakukan hingga kapan?</p> 
                    </div>
                    <div class="content">
                       <p> Pendaftaran sudah dibuka mulai tanggal 11 Januari 2022 hingga 8 April 2022. Untuk periode early bird dari 11 Januari 2022 hingga tanggal 11 Februari 2022.
                    </p> 
                    </div>
                </div>
                <div class="contentBx">
                    <div class="label"> 
                        <p>Bagaimana cara mendaftar menjadi peserta CEG 2022?</p>
                    </div>
                    <div class="content">
                       <p>Pendaftaran CEG dapat dilakukan di website cegubaya2022.com </p> 
                    </div>
                </div>
                <div class="contentBx">
                    <div class="label">
                        <p>Untuk pendaftaran 3 tim terdapat potongan untuk harga pendaftaran. Kalau misal mendaftar 6 tim (atau kelipatan 3 lainnya), apakah tetap berlaku? </p>
                    </div>
                    <div class="content">
                       <p>Tetap berlaku, namun harus mendaftar sebanyak kelipatannya pada website karena hanya ada opsi mendaftar 1, 2, atau 3 tim saja </p> 
                    </div>
                </div>
                <div class="contentBx">
                    <div class="label">
                        <p>Jika sebelum hari perlombaan CEG 2022, ingin membatalkan pendaftaran apakah uang pendaftaran akan kembali?</p>
                    </div>
                    <div class="content">
                       <p>Untuk kasus tersebut, perwakilan tim dapat mengontak salah satu CP yang tertera pada poster untuk mengurus pembatalan pendaftaran. Uang pendaftaran dapat dikembalikan namun dengan syarat dan ketentuan yang berlaku </p> 
                    </div>
                </div>
                <div class="contentBx">
                    <div class="label">
                        <p>Jika sudah memasuki hari perlombaan CEG 2022 dan secara mendadak terdapat salah satu anggota berhalangan dan ingin mengundurkan diri, apakah uang pendaftaran dapat dikembalikan setengahnya?</p>
                    </div>
                    <div class="content">
                       <p>Setelah melewati hari perlombaan (baik dari hari pertama hingga hari ketiga), uang pendaftaran tidak akan dikembalikan jika ada tim yang ingin mengundurkan diri secara mendadak.  </p> 
                    </div>
                </div>
                <div class="contentBx">
                    <div class="label">
                        <p>Apakah keterlambatan tim peserta dalam mengikuti setiap babak dapat mempengaruhi nilai keseluruhan?</p>
                    </div>
                    <div class="content">
                       <p>Tidak, untuk keterlambatan hanya akan mendapatkan konsekuensi tim peserta tersebut akan ketinggalan penjelasan terkait babak pada hari itu.  </p> 
                    </div>
                </div>
            </div>
        </div>
        <script>
           const accordion = document.getElementsByClassName('contentBx');
           for (i = 0; i <accordion.length; i++){
               accordion[i].addEventListener('click', function() {this.classList.toggle('active')
            })
           }
        </script>
    </body>
</html>
</section>
</div>
<!-- FAQ SECTION -->