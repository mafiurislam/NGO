@extends('admin.layout')
@section('title', 'Documents Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Simplified Colorful Direct Document Upload Card -->
    <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5 h-fit">
        @csrf
        <div class="text-center space-y-1">
            <h2 class="font-extrabold text-xl text-slate-900">Upload Document</h2>
            <p class="text-xs text-slate-500">Choose one or multiple documents and upload directly</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl border-2 border-dashed border-lime-400 bg-gradient-to-br from-lime-50 via-emerald-50 to-green-50 p-6 text-center space-y-4">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-rose-500 via-red-500 to-pink-600 text-white flex items-center justify-center shadow-lg">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </div>

            <input id="doc-files-input" type="file" name="files[]" multiple accept=".pdf,.doc,.docx,image/*" required class="sr-only">

            <label for="doc-files-input" class="cursor-pointer inline-flex items-center justify-center gap-2 w-full bg-gradient-to-r from-rose-500 via-red-500 to-rose-600 hover:from-rose-600 hover:via-red-600 hover:to-rose-700 text-white font-extrabold py-4 px-6 rounded-xl text-base shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Choose Document
            </label>

            <p id="selected-docs-label" class="text-xs font-medium text-slate-600">No document selected yet (PDF, DOC, JPG, PNG up to 10MB)</p>
            <ul id="selected-docs-list" class="hidden text-left text-xs text-slate-700 bg-white/80 rounded-xl p-2.5 border border-lime-300 space-y-1"></ul>
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-lime-500 via-green-500 to-emerald-500 hover:from-lime-600 hover:via-green-600 hover:to-emerald-600 text-white font-extrabold py-4 rounded-xl text-base shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
            Upload Document
        </button>
    </form>

    <!-- Uploaded Documents List -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b pb-3">
            <h2 class="font-bold text-base text-slate-900">Uploaded Documents ({{ $documents->total() }})</h2>
            <a href="{{ route('documents') }}" target="_blank" class="text-xs font-semibold text-blue-700 hover:underline">View Documents Page &rarr;</a>
        </div>

        @forelse($documents as $doc)
            <div class="border rounded-xl p-3.5 space-y-3">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div>
                        <h3 class="font-semibold text-sm text-slate-900">{{ $doc->title }}</h3>
                        <p class="text-xs text-slate-500">{{ $doc->publication_date ? $doc->publication_date->format('d M Y') : '' }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-xs bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-3 py-1.5 rounded-lg font-semibold">View / Download</a>
                        <button type="button" onclick="document.getElementById('edit-doc-{{ $doc->id }}').classList.toggle('hidden')" class="text-xs bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-3 py-1.5 rounded-lg font-semibold">Edit / Update</button>
                        <form action="{{ route('admin.documents.delete', $doc) }}" method="POST" onsubmit="return confirm('Delete this document?')">
                            @csrf @method('DELETE')
                            <button class="text-xs bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-3 py-1.5 rounded-lg font-semibold">Delete</button>
                        </form>
                    </div>
                </div>

                <form id="edit-doc-{{ $doc->id }}" action="{{ route('admin.documents.update', $doc) }}" method="POST" enctype="multipart/form-data" class="hidden pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Title (Optional)</label>
                        <input type="text" name="title" value="{{ $doc->title }}" class="w-full border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Replace File</label>
                        <input type="file" name="file" accept=".pdf,.doc,.docx,image/*" class="w-full text-[11px] border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:cursor-pointer">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-1.5 rounded-lg">Update Document</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-slate-50 rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                No documents uploaded yet. Use the button on the left to upload documents.
            </div>
        @endforelse

        {{ $documents->links() }}
    </div>
</div>

<script>
    const docInput = document.getElementById('doc-files-input');
    const docLabel = document.getElementById('selected-docs-label');
    const docList = document.getElementById('selected-docs-list');

    docInput?.addEventListener('change', function () {
        const files = Array.from(this.files || []);
        docList.innerHTML = '';

        if (files.length === 0) {
            docLabel.textContent = 'No document selected yet (PDF, DOC, JPG, PNG up to 10MB)';
            docList.classList.add('hidden');
            return;
        }

        docLabel.textContent = files.length + (files.length === 1 ? ' document selected' : ' documents selected');
        docList.classList.remove('hidden');

        files.forEach(file => {
            const li = document.createElement('li');
            li.className = 'truncate font-medium';
            li.textContent = '📄 ' + file.name;
            docList.appendChild(li);
        });
    });
</script>
@endsection
