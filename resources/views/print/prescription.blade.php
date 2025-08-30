<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription - {{ $prescription->document->type ?? 'N/A' }}</title>
    <style>
        @page {
            size: A4;
            margin: 1cm;
        }
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .clinic-info {
            flex: 2;
        }
        .patient-info {
            flex: 1;
            text-align: right;
        }
        .prescription-title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }
        .medication-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .medication-table th, .medication-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .medication-table th {
            background-color: #f2f2f2;
        }
        .footer {
            margin-top: 40px;
            padding-top: 10px;
            border-top: 2px solid #333;
            display: flex;
            justify-content: space-between;
        }
        .doctor-signature {
            text-align: center;
            margin-top: 50px;
        }
        .no-print {
            display: none;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                font-size: 12pt;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="clinic-info">
            <h2>Your Clinic Name</h2>
            <p>123 Medical Street, Healthcare City</p>
            <p>Phone: (123) 456-7890</p>
            <p>Email: contact@yourclinic.com</p>
        </div>
        <div class="patient-info">
            <p><strong>Patient:</strong> {{ $prescription->document->patient->first_name }} {{ $prescription->document->patient->first_name }}</p>
            <p><strong>Date:</strong> {{ $prescription->created_at->format('M d, Y') }}</p>
            <p><strong>Prescription ID:</strong> {{ $prescription->id }}</p>
        </div>
    </div>

    <div class="prescription-title">
        MEDICAL PRESCRIPTION
    </div>

    @if($prescription->note)
    <div class="prescription-notes">
        <p><strong>Notes:</strong> {{ $prescription->note }}</p>
    </div>
    @endif

    <table class="medication-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Medication</th>
                <th>Dosage</th>
                <th>Quantity</th>
                <th>Frequency</th>
                <th>Duration</th>
                <th>Instructions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescription->prescriptionItems as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->medication_name }}</td>
                <td>{{ $item->dosage }}</td>
                <td>{{ $item->quantity ?? 'N/A' }}</td>
                <td>{{ $item->frequency }}</td>
                <td>{{ $item->duration ?? 'N/A' }}</td>
                <td>{{ $item->instructions ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div>
            <p><strong>Clinic Stamp:</strong></p>
        </div>
        <div class="doctor-signature">
            <p>_________________________</p>
            <p>Dr. {{ auth()->user()->name }}</p>
            <p>License No: {{ auth()->user()->doctor_license ?? 'XXXXXX' }}</p>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;">
            Print Prescription
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #f44336; color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 10px;">
            Close Window
        </button>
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