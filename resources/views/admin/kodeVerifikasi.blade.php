@extends('layouts.mainweb')

@section('title')
	CEG 2021 - Peserta
@endsection

@section('content')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.css">
<br>
<div class="container">
	<h1>Daftar Peserta</h1>
	@if (session('success'))
		<div class="alert alert-success" role="alert">
			{{ session('success') }}
		</div>
	@elseif (session('error'))
		<div class="alert alert-danger" role="alert">
			{{ session('error') }}
		</div>
	@endif
	 <div style="background-color: white; padding:10px" class="table-responsive">
		<table id="peserta" style="width: 100%;" class="table table-hover table-condensed">
			<thead>
				<tr>
					<th>ID</th>
					<th>Kode</th>
					<th>Status</th>
					
				</tr>
			</thead>
			<tbody>
				@foreach($ganti_anggota as $ga)
					<tr>
						<td> {{$ga->id}} </td>
						<td> {{$ga->kode}} </td>
						<td> {{$ga->status_kode}} </td>
                    </tr>
				@endforeach	
			</tbody>
		</table>
	 </div>
     <form action="{{route('admin.generate_kode')}}" method="POST">
        @csrf
     <button type="submit" class="btn btn-primary">Generate Kode</button>
     </form>
 </div>


</div>
@endsection
