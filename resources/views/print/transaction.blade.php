<!DOCTYPE html>
<html>
<head>
     <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    
    <title>{{ $title }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; }
        .subtitle { font-size: 14px; color: #666; margin-bottom: 10px; }
        .filters { margin-bottom: 15px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-right { text-align: right; }
        .badge { padding: 2px 6px; border-radius: 10px; font-size: 12px; }
        .badge-in { background-color: #d1fae5; color: #065f46; }
        .badge-out { background-color: #fee2e2; color: #991b1b; }
        .footer { margin-top: 20px; font-size: 10px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ $title }}</div>
        <div class="subtitle">Generated on {{ now()->format('Y-m-d H:i') }}</div>
        
        @if($filters['search'] || $filters['type'] || $filters['dateFrom'] || $filters['dateTo'])
        <div class="filters">
            <strong>Filters:</strong>
            @if($filters['search'])
                Search: "{{ $filters['search'] }}"
            @endif
            @if($filters['type'])
                | Type: {{ ucfirst($filters['type']) }}
            @endif
            @if($filters['dateFrom'] || $filters['dateTo'])
                | Date: 
                @if($filters['dateFrom']) 
                    {{ $filters['dateFrom'] }}
                @else
                    Start
                @endif
                to
                @if($filters['dateTo'])
                    {{ $filters['dateTo'] }}
                @else
                    Now
                @endif
            @endif
        </div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Drug</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Stock After</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $transaction->drug->name ?? 'Deleted Drug' }}</td>
                <td>
                    @if($transaction->type === 'in')
                        <span class="badge badge-in">In</span>
                    @else
                        <span class="badge badge-out">Out</span>
                    @endif
                </td>
                <td class="text-right">{{ $transaction->quantity }}</td>
                <td class="text-right">{{ $transaction->stock_after }}</td>
                <td>{{ $transaction->description ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Page 1 of 1
    </div>
</body>
</html>