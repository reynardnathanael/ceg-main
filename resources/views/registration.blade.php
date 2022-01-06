@extends('layouts.mainweb')

@section('title')
    CEG 2022 - Registration
@endsection

@section('style')
<link rel="stylesheet" href="{{asset('mainweb/css/registration.css')}}">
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

    <div class="container">
        <div class="row">
			<div class="col">
				<h1>Registrasi CEG 2022&nbsp;&nbsp;&nbsp;<a href="#modalInfo" data-toggle="modal" style="font-size:0.75em"><i class="fas fa-question-circle"></i></a></h1>
				<div class="timeline">
					<div class="timeline-wrapper">
						 <div class="timeline-yr">
							  <span>1</span>
						 </div>
						 <div class="timeline-info">
							  <h3><span>Persyaratan Peserta CEG 2022</span></h3>
							  <small class="sub_info">Klik link di bawah untuk membaca Persyaratan Peserta.</small><br>
							  <div class="content content1">
								  <div class="row">
									<div class="col-1 number">
										<p>1.</p>
									</div>
									<div class="col">
										<p>Satu tim terdiri dari 3 siswa Sekolah Menengah Atas (SMA)/sederajat yang berasal dari sekolah yang sama <b>(boleh berasal dari jenjang dan peminatan yang berbeda)</b>.</p>
									</div>
								  </div>
								  <div class="row">
									<div class="col-1 number">
										<p>2.</p>
									</div>
									<div class="col">
										<p>Tim yang sudah terdaftar dapat mengganti anggota tim <b>paling lambat hingga <i>Technical Meeting</i>.</b></p>
									</div>
								  </div>
								  <div class="row">
									<div class="col-1 number">
										<p>3.</p>
									</div>
									<div class="col">
										<p>Masing–masing peserta CEG 2022 harus mempunyai minimal 1 laptop/komputer dan 1 <i>gadget</i> (<i>smartphone</i> / tablet / laptop / komputer / dan lainnya), dan mempunyai koneksi internet yang cukup dan memadai.<br>Catatan : <i>Gadget</i> harus memiliki kamera yang dapat digunakan saat bergabung pada Zoom <i>Meeting</i>.</p>
									</div>
								  </div>
								  <div class="row">
									<div class="col-1 number">
										<p>4.</p>
									</div>
									<div class="col">
										<p>Peserta diwajibkan mengisi data pendaftaran, <i>mengupload</i> lampiran (dalam <i>zip</i>) dan melakukan pembayaran biaya pendaftaran sesuai dengan yang telah ditetapkan oleh pihak panitia. Berikut <i>file</i> yang wajib dilampirkan dengan ketentuan <i>format</i> sebagai berikut:
											<div class="row">
												<div class="col">
													<p style="margin-bottom: 0">- Pas Foto 3x4 &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;: <b>PasFoto_NamaTim_NamaAnggota</b></p>
													<p style="margin-bottom: 0">- Foto/<i>Scan</i> Kartu Pelajar  : <b>KartuPelajar_NamaTim_NamaAnggota</b></p>
													<p style="margin-bottom: 0">- <i>Screenshot</i> bukti <i>follow instagram</i> @ceg.ubaya dan @officialtekkimubaya (untuk setiap anggota) : <b>UsernameIG_NamaTim_NamaAnggota</b></b></p>
												</div>
											</div>
										</p>
									</div>
								  </div>
								  <div class="row">
									<div class="col-1 number">
										<p>5.</p>
									</div>
									<div class="col">
										<p>Pendaftaran dilakukan dalam 2 <i>batch</i> :
											<div class="row">
												<div class="col">
													<p style="margin-bottom: 0"><b><i>Early bird</i></b> (11 Januari 2021 – 11 Februari 2021) : Rp75.000/tim<br>Jika mendaftar 3 tim langsung (<b>berasal dari sekolah yang sama</b>): Rp195.000/3 tim</p>
												</div>
												<div class="col">
													<p style="margin-bottom: 0"><b><i>Normal</i></b> (12 Februari 2021 - 8 April 2021): Rp90.000/tim<br>Jika mendaftar 3 tim langsung (<b>berasal dari sekolah yang sama</b>): Rp245.000/3 tim</p>
												</div>
											</div>
										</p>
									</div>
								  </div>
								  <div class="row">
									<div class="col-1 number">
										<p>6.</p>
									</div>
									<div class="col">
										<p>Pendaftaran dilakukan secara <i>online</i> melalui <i>website</i> <a href="https://cegubaya.com/"><span style="color: #01934c; text-decoration: underline;"><b>cegubaya.com</b></span></a></p>
									</div>
								  </div>
								  <div class="row">
									<div class="col-1 number">
										<p>7.</p>
									</div>
									<div class="col">
										<p>Pembayaran dilakukan via transfer ke <b>rekening BCA 5060320464 a/n Laura Lingguina Sugianto</b>. <br> 
											Bukti pembayaran dapat di <i>rename</i> dengan <i>format</i> : <b>BuktiCEG2022_Nama Tim_Nama Rekening Pembayaran</b>.</p>
									</div>
								  </div>
								  <div class="row">
									<div class="col-1 number">
										<p>8.</p>
									</div>
									<div class="col">
										<p>Bagi yang belum/tidak memiliki kartu pelajar dapat menyertakan surat pengantar/keterangan bertandatangan dari sekolah dengan ketentuan <i>format</i> sebagai berikut: <b>SuratKeterangan_NamaTim</b></p>
									</div>
								  </div>
								  <div class="row">
									<div class="col-1 number">
										<p>9.</p>
									</div>
									<div class="col">
										<p>Pengembalian uang pendaftaran jika tim peserta CEG 2022 mengundurkan diri adalah sebesar 50% dari harga yang dibayarkan dan hanya dapat dikembalikan selama periode pendaftaran masih berlangsung/dibuka.</p>
									</div>
								  </div>
								  <div class="row">
									<div class="col-1 number">
										<p>10.</p>
									</div>
									<div class="col">
										<p>Ketentuan pengembalian uang pendaftaran:
											<div class="row">
												<div class="col">
													<p style="margin-bottom: 0">- Melampirkan <b>bukti pembayaran, bukti screenshot email konfirmasi pendaftaran dan surat pernyataan pengunduran tim yang ditandatangani oleh semua anggota</b> (bukti dapat dikirimkan ke CP Clarissa Indrayani [LINE: clarissaindrayani / WA:089699768576])</p>
													<p style="margin-bottom: 0">- Pengembalian uang pendaftaran hanya dapat dilakukan jika seluruh anggota dalam tim tersebut setuju melakukan pengunduran diri dari lomba CEG 2022.</p>
													<p style="margin-bottom: 0">- Pengembalian hanya dapat dilakukan sampai dengan hari terakhir periode pendaftaran CEG 2022 (tanggal 8 April 2022).</b></p>
												</div>
											</div>
										</p>
									</div>
								  </div>
							  </div>
							  <small class="more"><a href="javascript:void(0)" class="readmore1">Read Terms & Conditions...</a></small>
						 </div>
					</div>
					<div class="timeline-wrapper">
						<div class="timeline-yr">
							<span>2</span>
					   </div>
					   <div class="timeline-info">
							<h3><span>Mekanisme Pendaftaran CEG 2022</span></h3>
							<small class="sub_info">Klik link di bawah untuk membaca Mekanisme Pendaftaran.</small><br>
							<div class="content content2">
								<div class="row">
									<div class="col-1 number">
										<p>1.</p>
									</div>
									<div class="col">
										<p>Pendaftaran dilakukan secara <i>online</i> melalui <i>website</i> <a href="https://cegubaya.com/"><span style="color: #01934c; text-decoration: underline;"><b>cegubaya.com</b></span></a></p>
									</div>
								</div>
								<div class="row">
									<div class="col-1 number">
										<p>2.</p>
									</div>
									<div class="col">
										<p>Pada halaman pendaftaran pertama, peserta wajib mengisi data diri anggota tim, serta melampirkan pas foto 3x4 dan foto/<i>scan</i> kartu pelajar dari masing-masing anggota tim (semua <i>file</i> lampiran dijadikan satu dalam <i>zip</i>).</p>
									</div>
								</div>
								<div class="row">
									<div class="col-1 number">
										<p>3.</p>
									</div>
									<div class="col">
										<p><i>File</i> yang dilampirkan dapat diberi <i>format</i> sebagai berikut:
											<div class="row">
												<div class="col">
													<p style="margin-bottom: 0">- Pas Foto 3x4 &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;: <b>PasFoto_NamaTim_NamaAnggota</b></p>
													<p style="margin-bottom: 0">- Foto/<i>Scan</i> Kartu Pelajar  : <b>KartuPelajar_NamaTim_NamaAnggota</b></p>
													<p style="margin-bottom: 0">- <i>Screenshot</i> bukti <i>follow instagram</i> @ceg.ubaya dan @officialtekkimubaya (untuk setiap anggota) : <b>UsernameIG_NamaTim_NamaAnggota</b></b></p>
												</div>
											</div>
										</p>	
									</div>
								</div>
								<div class="row">
									<div class="col-1 number">
										<p>4.</p>
									</div>
									<div class="col">
										<p>Pada halaman pendaftaran kedua, peserta dapat <i>mengupload</i> bukti pembayaran (halaman ini tidak dapat di <i>skip</i>, jika belum diisi maka belum terhitung mendaftar sebagai peserta CEG 2022).</p>
									</div>
								</div>
								<div class="row">
									<div class="col-1 number">
										<p>5.</p>
									</div>
									<div class="col">
										<p>Bukti pembayaran dapat di rename dengan format: <b>BuktiCEG2022_Nama Tim_Nama Rekening Pembayaran</b></p>
									</div>
								</div>
								<div class="row">
									<div class="col-1 number">
										<p>6.</p>
									</div>
									<div class="col">
										<p>Untuk pendaftaran 3 tim:
											<div class="row">
												<div class="col">
													<p style="margin-bottom: 0">- Peserta memilih opsi pendaftaran 3 tim, dimana peserta akan langsung mengisi data diri anggota 3 tim dan <i>mengupload</i> 
														lampiran masing-masing tim menjadi 3 <i>folder</i> berbeda (dapat di <i>rename</i> berdasarkan nama ketua tim). Lampiran 3 tim digabungkan ke bentuk 
														<i>zip</i> dengan <i>format</i> penamaan sebagai berikut: <b>LampiranCEG2022_Nama Tim1_Nama Tim2_Nama Tim3</b>.</p>
													<p style="margin-bottom: 0">- Pembayaran dilakukan hanya <span class="text-danger"><b>1 kali dengan harga paket 3 tim</b></span> dan <i>mengupload</i> bukti pembayaran dengan <i>format</i>:
														<b>BuktiCEG2022_Nama Tim1_Nama Tim2_Nama Tim3_Nama Rekening Pembayaran</b>
													</p>
												</div>
											</div>
										</p>	
									</div>
								</div>
								<div class="row">
									<div class="col-1 number">
										<p>7.</p>
									</div>
									<div class="col">
										<p>Harap peserta mencermati dan memeriksa data yang dimasukkan sudah benar</p>
									</div>
								</div>
								<div class="row">
									<div class="col-1 number">
										<p>8.</p>
									</div>
									<div class="col">
										<p>Setelah sukses melakukan pembayaran, peserta akan mendapatkan <i>e-mail</i> berupa konfirmasi pendaftaran telah berhasil dan peserta akan mendapatkan <i>username</i> serta <i>password</i> 
											untuk memasuki <i>website</i> CEG 2022. Akan terdapat <i>link redirect</i> ke website utama CEG untuk mencoba <i>log in</i> (verifikasi juga jika dibutuhkan)</p>
									</div>
								</div>
								<div class="row">
									<div class="col-1 number">
										<p>9.</p>
									</div>
									<div class="col">
										<p>Jika dalam kurun waktu 2x24 jam belum mendapatkan <i>e-mail</i> konfirmasi, segera hubungi CP [Clarissa Indrayani (LINE: clarissaindrayani / WA:089699768576)]</p>
									</div>
								</div>
							</div>
							<small class="more"><a href="javascript:void(0)" class="readmore2">Read The Mechanism...</a></small>
					   </div>
					</div>
					<div class="timeline-wrapper">
						<div class="timeline-yr">
							<span>3</span>
					   </div>
					   <div class="timeline-info">
							<h3><span>Mekanisme Pergantian Anggota Tim CEG 2022</span></h3>
							<small class="sub_info">Klik link di bawah untuk membaca Mekanisme Pergantian Anggota Tim.</small>
							<div class="content content3">
								<div class="row">
									<div class="col-1 number">
										<p>1.</p>
									</div>
									<div class="col">
										<p>Peserta dapat mengontak CP Clarissa Indrayani (LINE: clarissaindrayani / WA: 089699768576) untuk memaparkan alasan dilakukan pergantian anggota tim. 
											Jika sudah disetujui, peserta akan mendapat <i>verification code</i> yang dapat dimasukkan di halaman pergantian anggota tim.</p>
									</div>
								</div>
								<div class="row">
									<div class="col-1 number">
										<p>2.</p>
									</div>
									<div class="col">
										<p>Setelah berhasil memasukkan <i>verification code</i>, peserta dapat memilih anggota yang ingin diganti dan memasukkan data anggota baru.</p>
									</div>
								</div>
								<div class="row">
									<div class="col-1 number">
										<p>3.</p>
									</div>
									<div class="col">
										<p>Setelah <i>disubmit</i>, akan terlihat pergantian nama anggota pada halaman anggota tim</p>
									</div>
								</div>
							</div><br>
							<small class="more"><a href="javascript:void(0)" class="readmore3">Read The Mechanism...</a></small>
					   </div>
					</div>
					<div class="timeline-wrapper">
						<div class="timeline-yr">
							<span>4</span>
					   </div>
					   <div class="timeline-info">
							<h3><span>Mulai Pendaftaran & Pilih Jumlah Tim !</span></h3>
							<small class="sub_info">Klik dan pilih salah satu tombol di bawah sesuai jumlah tim yang akan didaftarkan.</small>
							<div class="row" style="margin:0">
								<div class="col-lg-3 col-md-4 col-sm-6 col-12 contact-form d-flex justify-content-center">
									<a href="{{route('registration.form', '1tim')}}" class="form-control submit-btn">1 TIM</a>
								</div>
								<div class="col-lg-3 col-md-4 col-sm-6 col-12 contact-form d-flex justify-content-center">
									<a href="{{route('registration.form', '3tim')}}" class="form-control submit-btn">3 TIM</a>
								</div>
							</div>
					   </div>
					</div>
				</div>
			</div>
        </div>
	</div>
@endsection

@section('script')
	<script>
		$(".readmore1").click(function() {
			$( ".content1" ).slideToggle( "fast" );
			var $this = $(this);
			$this.toggleClass("open");

			if ($this.hasClass("open")) {
				$this.html("Less...");
			} else {
				$this.html("Read Terms & Conditions...");
			}
		});
		$(".readmore2").click(function() {
			$( ".content2" ).slideToggle( "fast" );
			var $this = $(this);
			$this.toggleClass("open");

			if ($this.hasClass("open")) {
				$this.html("Less...");
			} else {
				$this.html("Read The Mechanism...");
			}
		});
		$(".readmore3").click(function() {
			$( ".content3" ).slideToggle( "fast" );
			var $this = $(this);
			$this.toggleClass("open");

			if ($this.hasClass("open")) {
				$this.html("Less...");
			} else {
				$this.html("Read The Mechanism...");
			}
		});
	</script>
@endsection


@section('modal')
<div class="modal fade" id="modalInfo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Informasi Teknis</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Apabila peserta menemui kendala/permasalahan teknis dalam melakukan proses registrasi, mohon segera menghubungi <b>si.cegubaya@gmail.com</b> disertai dengan bukti screenshot kendala/permasalahan jika ada.
        <br><br>
        Jika ada pertanyaan seputar aturan/informasi lebih lanjut mengenai registrasi / lomba CEG 2021, dapat menghubungi <i>contact person</i> yang tertera di poster.
        <br><br>
        <b><i>Terima kasih !</i></b>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection