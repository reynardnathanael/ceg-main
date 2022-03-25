@extends('layouts.mainweb')

@section('style')
<style>
	.btn-bazaar{
		font-size: 3em;
		font-weight: bold;
		color: #231f1e !important;
		background-color: #3ffbbe;
		width: 200px;
		border-radius: 50px;
	}
	.btn-bazaar:hover{
		color: #3ffbbe !important;
		background-color: #231f1e;
	}
</style>
@endsection

@section('content')
<br><br><br><br>
{{-- Alert Section --}}
@if (session('success'))
	<div class="col-12">
		<div class="alert alert-success alert-dismissible fade show" role="alert">
			{{session('success')}}
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
		</div>
	</div>
@elseif(session('error'))
	<div class="col-12">
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
			{{session('error')}}
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
		</div>
	</div>
@endif
	<div class="row d-flex justify-content-center">
		<div class="col-12 text-center">
			<h3>- History Shop -</h3>
		</div>
		<div class="col-12">
			<table class="table table-sm" id="myTable">
				<thead>
					<tr>
						<th>No.</th>
						<th>ID User</th>
						<th>ID Barang</th>
						<th>Jumlah</th>
						{{-- <th>Bulan</th>
						<th>Pukul</th> --}}
					</tr>
				</thead>
				<tbody>
					@if (count($invent) > 0)
						@foreach ($invent as $item)
							<tr>
								<td>{{$loop->iteration}}</td>
								<td>{{$item->users_id->tim->nama}}</td>
								<td>{{$item->barang_id}}</td>
                                <td>{{$item->tdk_terpakai}}</td>
								{{-- <td>{{$item->bulan->nama}}</td>
								<td>{{date('H:i:s', strtotime($item->created_at))}}</td> --}}
							</tr>
						@endforeach
					@endif
				</tbody>
			</table>
		</div>
	</div>

@endsection
