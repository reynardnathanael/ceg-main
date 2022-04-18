@extends('layouts.mainweb')

@section('style')
<style>
	.btn-bazaar{
		font-size: 3em;
		font-weight: bold;
		color: #dcffe4 !important;
		background-color: #01934c;
		width: 200px;
		border-radius: 50px;
		box-shadow: 5px 5px 5px rgba(0, 0, 0, .2)
	}
	.btn-bazaar:hover{
		color: #01934c !important;
		background-color: #b8ffc9;
	}

	.myChkBox {
		display: inline-block;
		width: 25px;
		height: 25px;
	}

	.shopTable {
		color: #01934c;
	}

	.shopTable thead {
		font-size: 1.2em;
	}

	.shopTable thead {
		border-bottom: 3px solid #01934c;
	}

	.shopTable tr {
		height: 45px;
	}

	.keterangan td , .keterangan th {
		border-left: 1px solid #01934c;
	}
	
</style>
@endsection

@section('content')
<br><br><br><br>
{{-- Alert Section --}}
<div class="container">

	<div class="row">
		<div class="col-12">
			<table class="shopTable keterangan" 
					style="width: 80%; margin: 0px auto 100px; background-color:#b8ffc9; 
							border: 1px solid #01934c;  text-align:center;">
				<thead>
					<tr>
						<th>Snakes</th>
						<th>Ledder</th>
						<th>Special Items</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>Sanca (-2 steps) → 140</td>
						<td>Wood (+2 steps) → 20</td>
						<td>Shield → 350</td>
					</tr>
					<tr>
						<td>Viper (-3 steps) → 180</td>
						<td>Bronze (+5 steps) → 100</td>
						<td>Booster → 350</td>
					</tr>
					<tr>
						<td>Mamba(-4 steps) →220</td>
						<td>Silver (+8 steps) → 160</td>
						<td></td>
					</tr>
					<tr>
						<td>Cobra (-5 steps) → 260</td>
						<td>Gold (+10 steps) → 200</td>
						<td></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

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
@if ($status == null)
	<div class="row text-center mb-4">
		<div class="col d-flex justify-content-center">
			<a class="btn-bazaar" href="{{route('bazaar', 'beli')}}">Beli</a>
		</div>
		<div class="col d-flex justify-content-center">
			<a class="btn-bazaar" href="{{route('bazaar', 'jual')}}">Jual Produk</a>
		</div>
	</div>
	<div class="row d-flex justify-content-center">
		<div class="col-12 text-center">
			<h3>- History Bazaar -</h3>
		</div>
		<div class="col-12">
			<table class="table table-sm shopTable" id="myTable">
				<thead>
					<tr>
						<th>No.</th>
						<th>Barang</th>
						<th>Status</th>
						<th>Jumlah</th>
						<th>Subtotal</th>
						{{-- <th>Bulan</th>
						<th>Pukul</th> --}}
					</tr>
				</thead>
				<tbody>
					@if (count($history) > 0)
						@foreach ($history as $item)
							<tr>
								<td>{{$loop->iteration}}</td>
								<td>{{$item->barang->nama}}</td>
								<td>{{$item->status}}</td>
								<td>{{$item->jml}} {{$item->barang->keterangan}}</td>
								@if ($item->status == 'beli')
									<td style="color: red">- {{$item->harga}}</td>
								@else
									<td style="color: greenyellow">+ {{$item->harga}}</td>
								@endif
								{{-- <td>{{$item->bulan->nama}}</td>
								<td>{{date('H:i:s', strtotime($item->created_at))}}</td> --}}
							</tr>
						@endforeach
					@endif
				</tbody>
			</table>
		</div>
	</div>
@elseif ($status == 'beli')
	<h3>Total point: {{Auth::user()->point}}</h3>
	@php
		$arr_hist = array();
	@endphp
	@foreach ($history as $itm)
		@php
			array_push($arr_hist, $itm)
		@endphp
	@endforeach
	<form action="{{route('bazaar.post')}}" method="post">
		@csrf
		<input type="hidden" name="status" value="beli">
		<div class="row">
			<div class="col">
				<table class="table table-sm shopTable">
					<thead>
						<tr>
							<th>Nama Item</th>
							<th style="width: 120px">Harga Beli</th>
							<th style="width: 100px" class="text-center">Check</th>
							<th class="text-center">Subtotal</th>
						</tr>
					</thead>
					<tbody>
						@if (count($barang) > 0)
							@foreach ($barang as $item)
								@if ($item->jenis == 'alat')
									<tr>
										<td>{{$item->nama}}</td>
										<td>{{number_format($item->harga_beli)}}</td>
										<td style="text-align: center;">
											{{-- <input type="hidden" name="arr_id[]" value="{{$item->id}}"> --}}
											{{-- <input type="number" class="form-control input_qty" id_barang="{{$item->id}}" name="arr_qty[]" min="1"> --}}
											
											@if(!in_array($item->id, $arr_hist))
												<input type="checkbox" class="myChkBox" name="arr_id[]" value="{{$item->id}}">
											@endif

										</td>
										<td class="text-center" id="subtotal_{{$item->id}}">0</td>
									</tr>
								@endif
							@endforeach
						@endif
					</tbody>
				</table>
			</div>
			{{-- <div class="col">
				<table class="table table-sm">
					<thead>
						<tr>
							<th>Nama Bahan</th>
							<th>Harga Beli</th>
							<th style="width: 100px" class="text-center">Jumlah</th>
							<th class="text-center">Subtotal</th>
						</tr>
					</thead>
					<tbody>
						@if (count($barang) > 0)
							@foreach ($barang as $item)
								@if ($item->jenis == 'bahan' && $item->nama != "Karagenan")
									<tr>
										<td>{{$item->nama}}</td>
										<td style="width: 120px">{{number_format($item->harga_beli)}} / {{$item->keterangan}}</td>
										<td>
											<input type="hidden" name="arr_id[]" value="{{$item->id}}">
											<input type="number" class="form-control input_qty" id_barang="{{$item->id}}" name="arr_qty[]" min="1">
										</td>
										<td class="text-center" id="subtotal_{{$item->id}}">0</td>
									</tr>
								@endif
							@endforeach
						@endif
					</tbody>
				</table>
			</div> --}}
		</div>
		{{-- <div class="row text-center mb-3">
			<div class="col">
				<h2>Total Harga : <span id="total">0</span></h2>
			</div>
		</div> --}}
		<div class="row text-center">
			<div class="col d-flex justify-content-center">
				<button class="btn btn-bazaar" type="submit">Beli</button>
			</div>
		</div>
	</form>
@elseif ($status == 'jual')
	<form action="{{route('bazaar.post')}}" method="post">
		@csrf
		<input type="hidden" name="status" value="jual">
		<div class="row">
			<div class="col">
				<table class="table table-sm shopTable">
					<thead>
						<tr>
							<th>Nama Produk</th>
							<th>Stok</th>
							<th style="width: 120px">Harga Jual</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						@if (count($inventory) > 0)
							@foreach ($inventory as $item)
								@if ($item->barang->jenis == 'produk')
									<tr>
										<td>{{$item->barang->nama}}</td>
										<td>{{$item->tdk_terpakai}}</td>
										<td>{{number_format($item->barang->harga_jual)}} / {{$item->barang->keterangan}}</td>
										<td>
											<input type="hidden" name="arr_id[]" value="{{$item->barang->id}}">
											<input type="number" class="form-control" name="arr_qty[]" step="0.01" min="0" max={{$item->tdk_terpakai}}>
										</td>
									</tr>
								@endif
							@endforeach
						@else
						<tr>
							<td class="text-center" colspan="4">Belum ada produk yang bisa dijual !</td>
						</tr>
						@endif
					</tbody>
				</table>
			</div>
		</div>
		<div class="row text-center">
			<div class="col d-flex justify-content-center">
				@if (count($inventory) > 0)
				<button class="btn btn-bazaar" type="submit">Jual</button>
				@endif
			</div>
		</div>
	</form>
@endif
@endsection
</div>

@section('script')
<script>
	$(".input_qty").on("keyup", function() {
		var id_barang = $(this).attr("id_barang");
		var qty = $(this).val();
		$('#subtotal_'+id_barang).html("<img height=\"30\" src=\"{{asset('mainweb/images/loading.gif')}}\">");
		$.ajax({
			type:'POST',
			url:'{{route("bazaar.getPrice")}}',
			data:{'_token':'<?php echo csrf_token() ?>',
				'id':id_barang,
				'qty':qty,
				},
			success: function(data){
				$('#subtotal_'+id_barang).html(data.msg);
			},
			error:function(x){
				console.log(x);
			},
		});
	});
</script>

@endsection

@section('modal')
	
@endsection