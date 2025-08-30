<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Drug Inventory Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header img {
            max-height: 60px;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            margin-top: 10px;
        }
        .report-date {
            font-size: 12px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        tfoot td {
            font-weight: bold;
        }
        .footer {
            text-align: center;
            font-size: 10px;
            margin-top: 30px;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/logo.png') }}" alt="Company Logo">
        <div class="title">Drug Inventory Report</div>
        <div class="report-date">Generated on: {{ now()->format('F d, Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Drug Name</th>
                <th>Category</th>
                <th>Cost</th>
                <th>Expiry Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($drugs as $index => $drug)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $drug->name }}</td>
                    <td>{{ $drug->category->name ?? 'N/A' }}</td>
                    <td>${{ number_format($drug->cost_price, 2) }}</td>
                    <td>{{ $drug->expiration_date ?      $drug->expiration_date->format('M d, Y') : 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Total Drugs</td>
                <td colspan="2">{{ $drugs->count() }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Your Company Name. All rights reserved.
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        };
    </script>
</body>
</html>
