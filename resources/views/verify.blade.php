@extends('layouts.app')

@section('title', 'Product Verification')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md text-center">
        <div class="mb-6">
            @if($qrCode->status == 'unused')
                <div class="text-6xl text-green-500 mb-4">✓</div>
                <h1 class="text-2xl font-bold mb-2 text-green-600">This product is genuine</h1>
                <p class="text-gray-600">This QR code has been verified as authentic.</p>
            @elseif($qrCode->status == 'verified')
                <div class="text-6xl text-yellow-500 mb-4">⚠</div>
                <h1 class="text-2xl font-bold mb-2 text-yellow-600">This product has been scanned before</h1>
                <p class="text-gray-600">This QR code has been verified previously. For product authenticity, please contact our customer support.</p>
            @else
                <div class="text-6xl text-red-500 mb-4">✗</div>
                <h1 class="text-2xl font-bold mb-2 text-red-600">This product is not registered</h1>
                <p class="text-gray-600">This QR code does not match any registered product. For assistance, please contact our customer support.</p>
            @endif
        </div>

        <div class="bg-gray-50 p-6 rounded-lg mb-6">
            <h2 class="text-xl font-semibold mb-4">Product Details</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="text-left">
                    <p class="font-semibold">Product Name:</p>
                    <p>{{ $qrCode->product->name }}</p>
                </div>
                <div class="text-left">
                    <p class="font-semibold">Batch Number:</p>
                    <p>{{ $qrCode->batch_number }}</p>
                </div>
                <div class="text-left">
                    <p class="font-semibold">Manufacturer:</p>
                    <p>Baraka Agro PLC</p>
                </div>
                <div class="text-left">
                    <p class="font-semibold">Place of Manufacture:</p>
                    <p>Shashemene, Oromia, Ethiopia</p>
                </div>
            </div>
        </div>

        @if($qrCode->status != 'invalid')
            <div class="bg-gray-50 p-6 rounded-lg mb-6">
                <h2 class="text-xl font-semibold mb-4">Scan Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="text-left">
                        <p class="font-semibold">First Scan:</p>
                        <p>{{ $qrCode->first_scan ? $qrCode->first_scan->created_at->format('M d, Y H:i') : 'Not yet scanned' }}</p>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold">Total Scans:</p>
                        <p>{{ $qrCode->scans_count }}</p>
                    </div>
                    @if($qrCode->first_scan)
                        <div class="text-left">
                            <p class="font-semibold">First Scan Location:</p>
                            <p>{{ $qrCode->first_scan->location }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="text-center">
            <p class="text-gray-600 mb-4">For any questions about this verification, please contact our customer support.</p>
            <a href="{{ route('home') }}" class="bg-primary hover:bg-opacity-90 text-white font-bold py-2 px-6 rounded-full inline-block">
                Return to Homepage
            </a>
        </div>
    </div>
@endsection