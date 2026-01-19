{{-- resources/views/admin/keuzedelen/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Keuzedelen Beheer')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Keuzedelen Beheer</h2>
        <a href="{{ route('admin.keuzedelen.create') }}" 
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + Nieuw Keuzedeel
        </a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titel</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Inschrijvingen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acties</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($keuzedelen as $keuzedeel)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $keuzedeel->titel }}</div>
                        <div class="text-sm text-gray-500">{{ $keuzedeel->docent }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $keuzedeel->periode->naam }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $keuzedeel->inschrijvingen_count }} / {{ $keuzedeel->max_studenten }}
                        @if($keuzedeel->inschrijvingen_count < $keuzedeel->min_studenten)
                            <span class="text-red-600">⚠️</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <form method="POST" action="{{ route('admin.keuzedelen.toggle', $keuzedeel) }}" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="px-2 py-1 text-xs font-semibold rounded {{ $keuzedeel->is_actief ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $keuzedeel->is_actief ? 'Actief' : 'Inactief' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('admin.keuzedelen.edit', $keuzedeel) }}" 
                           class="text-blue-600 hover:text-blue-900 mr-3">Bewerken</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection