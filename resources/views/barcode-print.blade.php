<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Barcode Rak</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #fff; }
        .grid-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        .barcode-box {
            border: 1px dashed #666;
            padding: 15px;
            text-align: center;
            background: #fff;
            page-break-inside: avoid;
        }
        .company-name { font-size: 10px; font-weight: bold; margin-bottom: 8px; text-transform: uppercase; }
        .barcode-svg svg { max-width: 100%; height: 50px; }
        .rack-code { font-size: 18px; font-weight: 900; margin-top: 5px; letter-spacing: 2px; }
        
        @media print {
            @page { margin: 10mm; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="grid-container">
        @foreach($barcodes as $rack => $svg)
            <div class="barcode-box">
                <div class="company-name">PT Duta Dimensi</div>
                <div class="barcode-svg">{!! $svg !!}</div>
                <div class="rack-code">{{ $rack }}</div>
            </div>
        @endforeach
    </div>
</body>
</html>