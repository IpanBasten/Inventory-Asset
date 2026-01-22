<!DOCTYPE html>
<html>
<head>
    <title>Print Asset Label</title>

    <style>
        @page {
            size: 70mm 30mm;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .label {
            width: 70mm;
            height: 30mm;
            padding: 3mm;
            box-sizing: border-box;
            border: 1px solid #000;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 3mm;
        }

        .info {
            width: 42mm;
            font-size: 9px;
            line-height: 1.3;
        }

        .info .code {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 2px;
        }

        .qr {
            width: 22mm;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body onload="window.print()">
    <div class="label">
        <!-- KIRI -->
        <div class="info">
            <div class="code">{{ $asset->asset_code }}</div>
            <div>{{ $asset->asset_name }}</div>
            <div>{{ $asset->location }}</div>
        </div>

        <!-- KANAN -->
        <div class="qr">
            {!! QrCode::size(80)->generate($asset->asset_code) !!}
        </div>
    </div>
</body>
</html>
