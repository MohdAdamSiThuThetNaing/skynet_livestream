<table>
    <thead>
    <tr>
        <th>User Name</th>
        <th>Match</th>
        <th>Type</th>
        <th>Date</th>
    </tr>
    </thead>
    <tbody>
    @foreach($reports as $key=>$report)
        <tr>
            <td>{{ $report->user->name }}</td>
            <td>
                @if($report->orderable_type === "App\Models\Match")
                    {{ $report->orderable->title }}
                @elseif($report->orderable_type === "App\Models\Round")
                    Round {{ $report->orderable->number }}
                @elseif($report->orderable_type === "App\Models\Season")
                    Season
                @endif
            </td>
            <td>@if($report->buy_type === "App\Models\SubscriptionPrice") Subscription @elseif($report->buy_type === "Tintnaingwin\GiftCards\Models\GiftCard") GiftCard @endif</td>
            <td>{{ date('Y-m-d', strtotime($report->created_at)) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
