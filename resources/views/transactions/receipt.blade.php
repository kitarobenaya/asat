<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Receipt {{ $transaction->ticket_number }}</title>
    {{-- <style>
        * {
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            color: #333; 
            padding: 24px; 
        }
        .header { 
            text-align: center; 
            margin-bottom: 24px; 
            border-bottom: 2px solid #1a1f3c; 
            padding-bottom: 16px; 
        }
        .header h1 { 
            font-size: 20px; 
            color: #1a1f3c; 
            margin-bottom: 4px; 
        }
        .header p { 
            font-size: 11px; 
            color: #666; 
        }
        .section { 
            margin-bottom: 16px; 
        }
        .section h2 { 
            font-size: 13px; 
            color: #1a1f3c; 
            margin-bottom: 8px; 
            border-bottom: 1px solid #ddd; 
            padding-bottom: 4px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
        }
        td { 
            padding: 6px 0; 
            vertical-align: top; 
        }
        td.label { 
            width: 40%; 
            color: #666; 
        }
        td.value { 
            font-weight: bold; 
        }
        .total-box { 
            margin-top: 20px; 
            padding: 12px; 
            background: #f8f9fa; 
            border: 1px solid #ddd; 
            text-align: center; 
        }
        .total-box .amount { 
            font-size: 18px; 
            font-weight: bold; 
            color: #1a1f3c; 
        }
        .footer { 
            margin-top: 32px; 
            text-align: center; 
            font-size: 10px; 
            color: #999; 
        }
    </style> --}}
</head>
<body>
    <div class="header">
        <h1>SIJA PARKING</h1>
        <p>Parking Receipt</p>
    </div>

    <div class="section">
        <h2>Transaction Details</h2>
        <table>
            <tr>
                <td class="label">Ticket Number</td>
                <td class="value">{{ $transaction->ticket_number }}</td>
            </tr>
            <tr>
                <td class="label">Police Number</td>
                <td class="value">{{ $transaction->police_number }}</td>
            </tr>
            <tr>
                <td class="label">Location</td>
                <td class="value">{{ $transaction->location->location_name }}</td>
            </tr>
            <tr>
                <td class="label">Vehicle Type</td>
                <td class="value">{{ strtoupper($transaction->vehicleType->type) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h2>Time &amp; Fee</h2>
        <table>
            <tr>
                <td class="label">Entry Time</td>
                <td class="value">{{ $transaction->entry_time->format('d M Y H:i') }}</td>
            </tr>
            <tr>
                <td class="label">Exit Time</td>
                <td class="value">{{ $transaction->exit_time->format('d M Y H:i') }}</td>
            </tr>
            <tr>
                <td class="label">Total Hours</td>
                <td class="value">{{ $transaction->total_hours }} hour(s)</td>
            </tr>
        </table>
    </div>

    <div class="total-box">
        <p style="margin-bottom: 4px; color: #666;">Total Fee</p>
        <p class="amount">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
    </div>

    <div class="footer">
        <p>Thank you for using our parking service.</p>
        <p>Printed on {{ now()->format('d M Y H:i') }}</p>
    </div>
</body>
</html>
