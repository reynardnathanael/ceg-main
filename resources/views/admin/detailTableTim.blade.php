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