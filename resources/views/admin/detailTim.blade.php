@extends('layouts.mainweb')

@section('title')
CEG 2022 - Detail Tim
@endsection

@section('style')
<style>
    .selTim {
        color: #01934c;
        font-size: 1.8em;
        font-weight: bold
    }

    .myComboBox {
        display: inline-block;
        background-color: transparent;
        color: #01934c;
        font-weight: bold;
        border: 1px solid #01934c;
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
</style>
@endsection

@section('content')
<div class="container">
    <div class="form-group" style="margin-top: 80px;">
        <label for="selTim" class="selTim">Select Tim:</label>
        <select class="form-control myComboBox" id="selTim">
           
            @foreach ($users as $usr)
            <option value="{{ $usr->tim->id }}" name="comboBoxTim">{{ $usr->tim->nama}}</option>
            @endforeach
        </select>
    </div>

    <div>
        <table class="table table-bordered shopTable">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah Terpakai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inventory as $inv)
                <tr>
                    <td>{{ $inv->barang->nama }}</td>
                    <td>{{ $inv->tdk_terpakai }}</td>
                    <td> 
                        <form action="/penpos/detailtim/minus" method="POST">
                            @csrf
                            <input type="hidden" name="inpIdBarang" value="{{$inv->id}}">
                            <button type="submit" class="btn btn-primary">
                                -1
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                <tr>
                    <th>Balance</th>
                    <td colspan="2">{{ $user->saldo }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('script')
<script>
    $('#selTim').on('change', function () {
        const id = $(this).val();
        $('table tbody').html('');
        $.ajax({
            method: 'post',
            url: `{{ route('penpos.selecttim') }}`,
            data: {
                id: id,
                _token: "{{ csrf_token() }}"
            },
            dataType: 'json',
            success: function (data) {
                $('table').append(data)
            }
        })
    })

</script>
@endsection
