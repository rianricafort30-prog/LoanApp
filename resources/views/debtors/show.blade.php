<h1>{{ $debtor->name }}</h1>
<p>Address: {{ $debtor->address }}</p>
<p>Phone: {{ $debtor->phone }}</p>
<p>Credit Limit: {{ number_format($debtor->credit_limit, 2) }}</p>

<h2>Loans</h2>
<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Type</th>
        <th>Terms</th>
        <th>Principal</th>
    </tr>
    @forelse ($debtor->loans as $l)
        <tr>
            <td><a href="{{ route('loans.show', $l) }}">{{ $l->id }}</a></td>
            <td>{{ $l->type }}</td>
            <td>{{ $l->terms }}</td>
            <td>{{ number_format($l->principal, 2) }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4">No loans found.</td>
        </tr>
    @endforelse
</table>

<p><a href="{{ route('debtor.index') }}">Back to Debtors</a></p>