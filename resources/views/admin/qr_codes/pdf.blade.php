<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Codes for Batch {{ $batch->batch_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        h1 {
            color: #2e8540;
            text-align: center;
            margin-bottom: 30px;
        }
        .qr-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .qr-item {
            width: 200px;
            text-align: center;
            margin-bottom: 20px;
        }
        .qr-code {
            margin-bottom: 10px;
        }
        .qr-token {
            font-size: 12px;
            word-break: break-all;
            color: #666;
        }
        .product-info {
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .product-info h2 {
            color: #2e8540;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1>QR Codes for Batch {{ $batch->batch_number }}</h1>

    <div class="qr-container">
        @foreach($batch->qrCodes as $qrCode)
        <div class="qr-item">
            <div class="qr-code">
                {!! QrCode::size(150)->generate(route('verify', ['token' => $qrCode->token])) !!}
            </div>
            <div class="qr-token">{{ $qrCode->token }}</div>
        </div>
        @endforeach
    </div>

    <div class="product-info">
        <h2>Product Information</h2>
        <p><strong>Product:</strong> {{ $batch->product->name }}</p>
        <p><strong>Batch Number:</strong> {{ $batch->batch_number }}</p>
        <p><strong>Quantity:</strong> {{ $batch->quantity }}</p>
        <p><strong>Production Date:</strong> {{ $batch->production_date->format('Y-m-d') }}</p>
    </div>
</body>
</html>