@extends('layouts.app')
@section('title', 'Создать заявку')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('contests.show', $contest) }}" class="text-sm text-indigo-600 hover:underline">
        ← {{ $contest->title }}
    </a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2 mb-6">Новая заявка</h1>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('contests.submissions.store', $contest) }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Название заявки *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Название вашей работы">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
                <textarea name="description" rows="5"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Опишите вашу работу">{{ old('description') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-5 py-2 rounded-lg transition">
                    Создать черновик
                </button>
                <a href="{{ route('contests.show', $contest) }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-5 py-2 rounded-lg transition">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
