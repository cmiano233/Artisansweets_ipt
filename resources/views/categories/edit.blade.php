@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<div class="py-6">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Edit Category</h1>
                <a href="{{ route('categories.index') }}" class="text-gray-500 hover:text-gray-700">← Back to Categories</a>
            </div>

            @if($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category Name *</label>
                        <input type="text" name="name" required value="{{ old('name', $category->name) }}" 
                               class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3" 
                                  class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category Image</label>
                        <input type="file" name="image" accept="image/*" 
                               class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                        @if($category->image)
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 mb-1">Current Image:</p>
                                <img src="{{ filter_var($category->image, FILTER_VALIDATE_URL) ? $category->image : Storage::url($category->image) }}" 
                                     class="w-32 h-32 object-cover rounded-lg shadow">
                            </div>
                        @endif
                        <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="mr-2">
                        <label class="text-sm text-gray-700">Active</label>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="{{ route('categories.index') }}" class="px-4 py-2 border rounded-md hover:bg-gray-50">Cancel</a>
                        <button type="submit" class="px-4 py-2 bg-pink-600 text-white rounded-md hover:bg-pink-700">Update Category</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection