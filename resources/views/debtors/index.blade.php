<h1>Debtors</h1>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Address</th>
        <th>Phone</th>
        <th>Credit Limit</th>
    </tr>
    @foreach ($debtors as $d)
        <tr>
            <td>{{ $d->id }}</td>
            <td><a href="{{ route('debtor.show', $d) }}">{{ $d->name }}</a></td>
            <td>{{ $d->address }}</td>
            <td>{{ $d->phone }}</td>
            <td>{{ number_format($d->credit_limit, 2) }}</td>
        </tr>
    @endforeach
</table>

{{ $debtors->links() }}