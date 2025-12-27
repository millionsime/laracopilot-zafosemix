@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold text-green-800 mb-8">Create New Product</h1>

        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                <input type="text" name="name" id="name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" required>
            </div>

            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" required></textarea>
            </div>

            <div class="mb-6">
                <label for="formulation_info" class="block text-sm font-medium text-gray-700 mb-2">Formulation Information</label>
                <textarea name="formulation_info" id="formulation_info" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" required></textarea>
            </div>

            <div class="mb-6">
                <label for="recommended_application_rate" class="block text-sm font-medium text-gray-700 mb-2">Recommended Application Rate</label>
                <input type="text" name="recommended_application_rate" id="recommended_application_rate" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" required>
            </div>

            <div class="mb-6">
                <label for="manufacturing_location" class="block text-sm font-medium text-gray-700 mb-2">Manufacturing Location</label>
                <input type="text" name="manufacturing_location" id="manufacturing_location" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" required>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-md transition duration-300">
                    Create Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection