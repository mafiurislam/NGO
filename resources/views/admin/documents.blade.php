@extends('admin.layout')
@section('title', 'Documents Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border p-5 shadow-sm space-y-3 h-fit">
        @csrf
        <h2 class="font-bold text-base">Upload PDF Document</h2>
        <input type="text" name="title" placeholder="Document Title *" required class="w-full border rounded-lg px-3 py-2 text-sm">
        <input type="text" name="category" placeholder="Category (e.g. Circular)" class="w-full border rounded-lg px-3 py-2 text-sm">
        <textarea name="description" rows="2" placeholder="Description" class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
        <input type="date" name="publication_date" value="{{ date('Y-m-d') }}" class="w-full border rounded-lg px-3 py-2 text-sm">
        <input type="file" name="file" accept=".pdf" required class="w-full text-xs border rounded-lg p-1.5">
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg text-sm">Upload PDF</button>
    </form>

    <div class="lg:col-span-2 bg-white rounded-xl border p-5 shadow-sm space-y-3">
        <h2 class="font-bold text-base">Uploaded Documents</h2>
        @foreach($documents as $doc)
            <div class="flex justify-between items-center border-b pb-3">
                <div>
                    <h3 class="font-semibold text-sm">{{ $doc->title }}</h3>
                    <p class="text-xs text-slate-500">{{ $doc->category }}</p>
                </div>
                <form action="{{ route('admin.documents.delete', $doc) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-xs text-red-600 hover:underline">Delete</button>
                </form>
            </div>
        @endforeach
        {{ $documents->links() }}
    </div>
</div>
@endsection
