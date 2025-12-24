<table>
    <thead>
    <tr>
        <th>Name</th>
        <th>Phone</th>
        <th>Package</th>
        <th>Date</th>
        <th>Amount</th>
    </tr>
    </thead>
    <tbody>
    @foreach($payments as $payment)
        <tr>
            <td>{{ $payment->user->name }}</td>
            <td>{{ $payment->user->phone }}</td>
            <td>{{ $payment->subscriptionPrice->display_name }}</td>
            <td>{{ $payment->created_at }}</td>
            <td>{{ $payment->amount }}</td>
        </tr>

    @endforeach
    <tr>
        <td></td>
        <td>Total</td>
        <td>{{$total}}</td>
    </tr>
    </tbody>
</table>
