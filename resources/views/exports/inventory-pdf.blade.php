<!DOCTYPE html>
<html>
<head>
    <title>Part List Inventory Form</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; text-transform: uppercase; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>INVENTORY CONTROL - PART LIST INVENTORY FORM</h2>
        <p>Dicetak pada: {{ date('d M Y H:i:s') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>S/N</th>
                <th>P/N</th>
                <th>Material Name</th>
                <th>Dimension</th>
                <th>Qty</th>
                <th>R/N</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventories as $item)
            <tr>
                <td>{{ $item->serial_number }}</td>
                <td>{{ $item->p_n ?? '-' }}</td>
                <td>{{ $item->material_name }}</td>
                <td>
                    @if($item->dimension_type === 'THK')
                        {{ $item->thickness }} x {{ $item->width }} x {{ $item->length }}
                    @elseif($item->dimension_type === 'Ø')
                        Ø {{ $item->diameter }}
                    @else
                        -
                    @endif
                </td>
                <td style="text-align:center;">{{ $item->qty }}</td>
                <td style="text-align:center;">{{ $item->rack_no }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>