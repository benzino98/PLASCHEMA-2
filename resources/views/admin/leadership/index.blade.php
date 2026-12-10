@extends('layouts.admin')

@section('title', 'Leadership')
@section('page_heading', 'Leadership & Directors')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Leadership &amp; Directors</h2>
            <p class="mt-1 text-sm text-slate-600">Manage director profiles, photos, departments, biographies, and personal social links shown on the About page.</p>
        </div>
        <a href="{{ route('admin.leadership.create') }}" class="btn-primary">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Add director
        </a>
    </div>

    <div class="card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-600">Director</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-600">Position &amp; Department</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-600">Social Links</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-slate-600">Order</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-slate-600">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leaders as $leader)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($leader->photoUrl())
                                        <img src="{{ $leader->photoUrl() }}" alt="{{ $leader->name }}" class="h-11 w-11 shrink-0 rounded-full object-cover ring-2 ring-slate-200">
                                    @else
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary">
                                            {{ $leader->initials() }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <p class="font-semibold text-slate-900">{{ $leader->name }}</p>
                                            @if($leader->is_featured)
                                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-800">Featured</span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 max-w-md text-xs text-slate-500">{{ Str::limit($leader->bio, 75) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-slate-800">{{ $leader->position }}</p>
                                @if($leader->department)
                                    <p class="text-xs text-slate-500">{{ $leader->department }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php $links = $leader->social_links ?? []; @endphp
                                @if(count($links))
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($links as $network => $url)
                                            <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium capitalize text-slate-700">{{ $network }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">None</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-slate-600">{{ $leader->sort_order }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($leader->is_active)
                                    <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Active</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Hidden</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.leadership.edit', $leader) }}" class="rounded-lg bg-primary px-3 py-2 text-xs font-semibold text-white">Edit</a>
                                    <form method="POST" action="{{ route('admin.leadership.destroy', $leader) }}" onsubmit="return confirm('Delete this director profile?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">No directors added yet. Click "Add director" to create the first profile.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
