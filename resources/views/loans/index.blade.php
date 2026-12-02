<h1>Loans</h1>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Debtor Name</th>
        <th>Type</th>
        <th>Terms</th>
        <th>Principal</th>
    </tr>
    @foreach ($loans as $l)
        <tr>
            <td><a href="{{ route('loans.show', $l) }}">{{ $l->id }}</a></td>
            <td>{{ $l->debtor->name }}</td>
            <td>{{ $l->type }}</td>
            <td>{{ $l->terms }}</td>
            <td>{{ number_format($l->principal, 2) }}</td>
        </tr>
    @endforeach
</table>

{{ $loans->links() }}