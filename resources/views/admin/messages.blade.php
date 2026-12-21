@extends('admin.layout')
@section('title', 'Contact Messages')

@section('content')
<div class="bg-white rounded-xl border p-5 shadow-sm space-y-4">
    <h2 class="font-bold text-base">Enquiries & Messages</h2>
    @forelse($messages as $msg)
        <div class="border rounded-xl p-4 {{ $msg->is_read ? 'bg-white' : 'bg-blue-50 border-blue-200' }}">
            <div class="flex justify-between items-start gap-4">
                <div>
                    <h3 class="font-bold text-sm">{{ $msg->subject }}</h3>
                    <p class="text-xs text-slate-500">From: {{ $msg->name }} • <a href="tel:{{ $msg->mobile }}" class="text-blue-600 hover:underline">{{ $msg->mobile }}</a> • <a href="mailto:{{ $msg->email }}" class="text-blue-600 hover:underline">{{ $msg->email }}</a></p>
                    <p class="text-sm text-slate-700 mt-2">{{ $msg->message }}</p>
                </div>
                <div class="flex gap-2 shrink-0">
                    @if(!$msg->is_read)
                        <form action="{{ route('admin.messages.read', $msg) }}" method="POST">
                            @csrf
                            <button class="text-xs bg-blue-600 text-white px-2.5 py-1 rounded">Mark Read</button>
                        </form>
                    @endif
                    <form action="{{ route('admin.messages.delete', $msg) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-xs bg-red-600 text-white px-2.5 py-1 rounded">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-slate-500 text-sm">No contact messages yet.</p>
    @endforelse
    {{ $messages->links() }}
</div>
@endsection
