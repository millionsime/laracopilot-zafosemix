@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold text-green-800 mb-8">Create New Batch</h1>

        <form action="{{ route('admin.batches.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">Product</label>
                <select name="product_id" id="product_id" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" required>
                    <option value="">Select a product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label for="batch_number" class="block text-sm font-medium text-gray-700 mb-2">Batch Number</label>
                <input type="text" name="batch_number" id="batch_number" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" required>
            </div>

            <div class="mb-6">
                <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                <input type="number" name="quantity" id="quantity" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" required min="1">
            </div>

            <div class="mb-6">
                <label for="production_date" class="block text-sm font-medium text-gray-700 mb-2">Production Date</label>
                <input type="date" name="production_date" id="production_date" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" required>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-md transition duration-300">
                    Create Batch
                </button>
            </div>
        </form>
    </div>
</div>
@endsection