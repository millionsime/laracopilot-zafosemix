@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-8">
            <div class="text-center mb-8">
                @if($isFirstScan)
                    <div class="w-20 h-20 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-green-800 mb-2">This product is genuine</h1>
                    <p class="text-gray-600">This is the first time this QR code has been scanned.</p>
                @else
                    <div class="w-20 h-20 mx-auto mb-4 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-yellow-800 mb-2">This product has been scanned before</h1>
                    <p class="text-gray-600">This QR code has been scanned multiple times. Please contact the manufacturer for assistance.</p>
                @endif
            </div>

            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Product Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Product Name</p>
                        <p class="font-medium">{{ $product->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Batch Number</p>
                        <p class="font-medium">{{ $batch->batch_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Manufacturer</p>
                        <p class="font-medium">AgriTech Solutions</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Place of Manufacture</p>
                        <p class="font-medium">{{ $product->manufacturing_location }}</p>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <p class="text-sm text-gray-500 mb-4">Scan time: {{ now()->format('Y-m-d H:i:s') }}</p>
                <p class="text-sm text-gray-500">Location: {{ $qrCode->scans->last()->location }}</p>
            </div>
        </div>

        <div class="bg-green-50 px-8 py-6">
            <p class="text-sm text-green-800 text-center">
                For product information and support, please contact our customer service team.
            </p>
        </div>
    </div>
</div>
@endsection