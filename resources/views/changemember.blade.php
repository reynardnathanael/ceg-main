@extends('layouts.mainweb')

@section('title')
	CEG 2022 - Change Member
@endsection

@section('style')
    <style>
        .container-top
        {
            align-content: center;
            
            color: #1ec27a;
            font-size: 20px;
            padding: 10px;
            display: flex;
            justify-content: center;
            
        }
        .container-middle
        {
			text-align: center;
        }
        .content{
            position: relative;
            text-align: center;
            
        }
        .content h2{
            position: absolute;
            color: #fff;
            transform: translate(-50%, -50%);
            font-size: 60px;
		}
		@media(max-width:520px){
			.content h2 {
				font-size: 40px;
			}
		}
		@media(max-width:350px){
			.content h2 {
				font-size: 30px;
			}
		}
        .content h2:nth-child(1)
        {
            color: transparent;
            -webkit-text-stroke: 2px  #1ec27a;
        }
        .content h2:nth-child(2)
        {
            color:  #1ec27a;
            animation: animate 4s ease-in-out infinite;
		}
        .glow{
            transition: 1s;
        }
        .glow:hover { 
            text-shadow: 0 0 20px #ffffff;
            
            }
        @keyframes animate
        {
            0%,100%
            {
                clip-path: polygon(0% 99%, 1% 53%, 12% 45%, 25% 41%, 40% 43%, 51% 53%, 62% 62%, 71% 65%, 85% 65%, 94% 57%, 100% 50%, 100% 100%);
            }
            50%
            {
                clip-path: polygon(0% 99%, 0 67%, 11% 58%, 24% 55%, 38% 61%, 49% 60%, 59% 54%, 71% 47%, 81% 41%, 94% 48%, 100% 56%, 100% 100%);
            }
		}
		hr {
			margin-top: 1rem;
			margin-bottom: 1rem;
			border-top: 3px solid #1ec27a;
		}
    </style>
@endsection

@section('content')
<br><br><br>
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
        <div class="col-md-12 container-top glow">
            <h2>Pergantian Anggota Tim || TEAM : {{$tim->nama}}</h2>
        </div>
    </div>
    <hr>
    <div class="col-12 container-middle d-flex align-items-center justify-content-center mb-3">
        <h3>
            <ul>
                <form action="{{route('changemember.submit')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                <li><button style="all: unset; cursor: pointer; margin-right:10px" data-toggle="modal" data-target="#modalAnggota"><i class="far fa-question-circle"></i></button>Anggota yang ingin diganti :</li>
                <div class="glow">
                <input type="hidden" value="{{$tim->nama}}" name="tname">
                <select name="pesertaGanti" id="pesertaGanti">
                    @foreach($pesertas as $peserta)
                    <option value="{{$peserta->id}}">{{$peserta->nama}}</option>
                    @endforeach
                </select>
                </div>
            </ul>
        </h3>
    </div>

    <div class="col-12 container-middle d-flex align-items-center justify-content-center mb-3">
        <h3>
            Data anggota baru :
            
            <input type="hidden" name="stat" value="1tim">
					<div class="row">
						<div class="col-lg-4">
						</div>
						<div class="col-lg-4">
							<div class="row">
								<div class="col">
									<h4>Nama Lengkap</h4>
									<input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
									<h4>Alamat</h4>
									<input type="text" class="form-control" name="address" value="{{ old('address') }}" required>
									<h4>Nomor Whatsapp</h4>
									<input type="number" class="form-control" name="whatsapp" value="{{ old('whatsapp') }}" required>
									<h4>ID Line</h4>
									<input type="text" class="form-control" name="line" value="{{ old('line') }}" required>
									<h4>Email</h4>
									<input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
								</div>
							</div>
						</div>
						<div class="col-lg-4">
						</div>
					</div>
					<div class="row">
						<div class="col">
							<h3>Upload File .zip</h3>
							<input type="file" class="input-file" style="color: #01934c" name="zip" value="{{ old('zip') }}" accept=".zip" required>
							@error('zip')
								<div class="col-12 alert alert-danger">File Berkas Pendaftaran harus bertipe .zip</div>
							@enderror
							<div>
								<small>
									Keterangan : <br>
									1. Pas foto 3x4 dan scan kartu pelajar dimasukkan ke dalam satu folder dan diconvert ke bentuk zip, dengan format nama: <br>
									-) Format nama tiap foto: Pas Foto_Nama Tim_Nama Anggota. <br>
									-) Format nama tiap kartu pelajar: Kartu Pelajar_Nama Tim_Nama Anggota. <br>
									2. File zip diberi nama dengan format: CEG_2022_Nama Tim.
								</small>
							</div>
						</div>
					</div>
                    <div class="row mt-4">
                        <div class="col d-flex justify-content-center">
                            <h4>Kode Verifikasi</h4>
                            <input type="text" name="kodeVerifikasi">
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col d-flex justify-content-center">
                            <button type="submit" class="submit-btn finish-btn">- Submit Data Anggota Baru -</button>
                        </div>
                    </div>
                </form>
        </h3>
    </div>
</div>

@endsection