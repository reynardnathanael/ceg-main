<tbody>
    @foreach ($inventory as $inv)
    <tr>
        <td>{{ $inv->barang->nama }}</td>
        <td>{{ $inv->tdk_terpakai }}</td>
        <td>{{ $inv->terpakai }}</td>
    </tr>
    @endforeach
    <tr>
        <th>Balance</th>
        <td colspan="2">{{ $user->saldo }}</td>
    </tr>
</tbody>
