<h1>Loan #{{ $loan->id }}</h1>
<p>Debtor: <a href="{{ route('debtor.show', $loan->debtor) }}">{{ $loan->debtor->name }}</a></p>
<p>Type: {{ $loan->type }}</p>
<p>Terms: {{ $loan->terms }}</p>
<p>Principal: {{ number_format($loan->principal, 2) }}</p>

<h2>Payments</h2>
<table border="1" cellpadding="6">
    <tr>
        <th>Date</th>
        <th>OR No</th>
        <th>Payee</th>
        <th>Amount</th>
    </tr>
    @forelse ($loan->payments as $p)
        <tr>
            <td>{{ $p->payment_date->format('M d, Y') }}</td>
            <td>{{ $p->or_no }}</td>
            <td>{{ $p->payee }}</td>
            <td>{{ number_format($p->amount, 2) }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4">No payments recorded.</td>
        </tr>
    @endforelse
</table>

<p><a href="{{ route('loans.index') }}">Back to Loans</a></p>