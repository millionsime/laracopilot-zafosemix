@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-8">
            <div class="text-center mb-8">
                <div class="w-20 h-20 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-red-800 mb-2">Invalid QR Code</h1>
                <p class="text-gray-600">This QR code is not registered in our system. Please contact the manufacturer for assistance.</p>
            </div>

            <div class="text-center">
                <p class="text-sm text-gray-500 mb-4">Scan time: {{ now()->format('Y-m-d H:i:s') }}</p>
            </div>
        </div>

        <div class="bg-red-50 px-8 py-6">
            <p class="text-sm text-red-800 text-center">
                For product information and support, please contact our customer service team.
            </p>
        </div>
    </div>
</div>
@endsection