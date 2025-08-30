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
        
        @if($filters['search'] || $filters['stockFilter'] !== 'all')
        <div class="filters">
            <strong>Filters:</strong>
            @if($filters['search'])
                Search: "{{ $filters['search'] }}"
            @endif
            @if($filters['stockFilter'] !== 'all')
                | Stock: {{ ucfirst($filters['stockFilter']) }}
            @endif
        </div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Drug</th>
                <th>Manufacturer</th>
                <th>Total In</th>
                <th>Total Out</th>
                <th>Current Stock</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($drugs as $drug)
            @php
                $current_stock = $drug->stock_in_transactions_sum_quantity - $drug->stock_out_transactions_sum_quantity;
            @endphp
            <tr>
                <td>{{ $drug->name }}</td>
                <td>{{ $drug->manufacturer }}</td>
                <td class="text-right">{{ $drug->stock_in_transactions_sum_quantity ?? 0 }}</td>
                <td class="text-right">{{ $drug->stock_out_transactions_sum_quantity ?? 0 }}</td>
                <td class="text-right">{{ $current_stock }}</td>
                <td>
                    @if($current_stock <= 0)
                        <span class="badge badge-out">Out of Stock</span>
                    @elseif($current_stock < 10)
                        <span class="badge badge-out">Low Stock</span>
                    @else
                        <span class="badge badge-in">In Stock</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Page 1 of 1
    </div>
</body>
</html>