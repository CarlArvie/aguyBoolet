<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daily Time Record - {{ $user->name }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #000;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
            color: #666;
        }
        .user-info {
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        .user-info table {
            width: 100%;
        }
        .user-info td {
            padding: 3px 0;
        }
        .label {
            font-weight: bold;
            color: #555;
            width: 100px;
        }
        table.dtr-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table.dtr-table th, table.dtr-table td {
            border: 1px solid #ddd;
            padding: 8px 6px;
            text-align: center;
        }
        table.dtr-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        .text-left { text-align: left !important; }
        .text-right { text-align: right !important; }
        .footer {
            margin-top: 50px;
        }
        .signatures {
            margin-top: 60px;
            width: 100%;
        }
        .signatures td {
            width: 50%;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 200px;
            margin: 0 auto;
            padding-top: 5px;
        }
        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Daily Time Record</h1>
        <p>Generated on {{ now()->format('F d, Y h:i A') }}</p>
    </div>

    <div class="user-info">
        <table>
            <tr>
                <td class="label">Name:</td>
                <td>{{ $user->name }}</td>
                <td class="label">Target Hours:</td>
                <td class="text-right">{{ number_format($user->target_hours, 2) }} hrs</td>
            </tr>
            <tr>
                <td class="label">Username:</td>
                <td>{{ $user->username ?: 'N/A' }}</td>
                <td class="label">Total Hours:</td>
                <td class="text-right">{{ number_format($totalHours, 2) }} hrs</td>
            </tr>
        </table>
    </div>

    <table class="dtr-table">
        <thead>
            <tr>
                <th rowspan="2">Date</th>
                <th colspan="2">Morning</th>
                <th colspan="2">Afternoon</th>
                <th rowspan="2">Daily<br>Hours</th>
            </tr>
            <tr>
                <th>In</th>
                <th>Out</th>
                <th>In</th>
                <th>Out</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entries as $entry)
                <tr>
                    <td>{{ $entry->work_date->format('M d, Y') }}</td>
                    <td>{{ $entry->morning_in ? date('h:i A', strtotime($entry->morning_in)) : '-' }}</td>
                    <td>{{ $entry->morning_out ? date('h:i A', strtotime($entry->morning_out)) : '-' }}</td>
                    <td>{{ $entry->afternoon_in ? date('h:i A', strtotime($entry->afternoon_in)) : '-' }}</td>
                    <td>{{ $entry->afternoon_out ? date('h:i A', strtotime($entry->afternoon_out)) : '-' }}</td>
                    <td class="total-row">{{ number_format($entry->calculated_hours, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-right">GRAND TOTAL</td>
                <td>{{ number_format($totalHours, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p><em>I certify on my honor that the above is a true and correct report of the hours of work performed, record of which was made daily at the time of arrival and departure from office.</em></p>
        
        <table class="signatures">
            <tr>
                <td>
                    <div class="signature-line">Employee Signature</div>
                </td>
                <td>
                    <div class="signature-line">Supervisor Signature</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
