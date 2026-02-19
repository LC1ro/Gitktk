@extends('layouts.app')
@section('title', 'Конкурсы')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Конкурсы</h1>
    @if(Auth::user()->isAdmin())
    <button onclick="document.getElementById('modal-create').classList.remove('hidden')"
        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg transition">
        + Создать конкурс
    </button>
    @endif
</div>

<div class="grid gap-4">
    @forelse($contests as $contest)
    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <h2 class="text-lg font-semibold text-gray-800">{{ $contest->title }}</h2>
                    @if($contest->is_active)
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Активен</span>
                    @else
                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Закрыт</span>
                    @endif
                </div>
                @if($contest->description)
                    <p class="text-sm text-gray-500 mb-2">{{ Str::limit($contest->description, 120) }}</p>
                @endif
                @if($contest->deadline_at)
                    <p class="text-xs text-gray-400">
                        Дедлайн: {{ $contest->deadline_at->format('d.m.Y H:i') }}
                        @if($contest->deadline_at->isPast())
                            <span class="text-red-500">(истёк)</span>
                        @endif
                    </p>
                @endif
            </div>
            <div class="flex gap-2 ml-4">
                <a href="{{ route('contests.show', $contest) }}"
                    class="text-sm bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-3 py-1.5 rounded-lg transition">
                    Заявки
                </a>
                @if(Auth::user()->isParticipant() && $contest->isAcceptingSubmissions())
                <a href="{{ route('contests.submissions.create', $contest) }}"
                    class="text-sm bg-green-50 hover:bg-green-100 text-green-700 px-3 py-1.5 rounded-lg transition">
                    Подать
                </a>
                @endif
                @if(Auth::user()->isAdmin())
                <form method="POST" action="{{ route('contests.destroy', $contest) }}"
                    onsubmit="return confirm('Удалить конкурс?')">
                    @csrf @method('DELETE')
                    <button class="text-sm bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1.5 rounded-lg transition">
                        Удалить
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-xl p-10 text-center text-gray-400 border border-gray-100">
        Конкурсов пока нет
    </div>
    @endforelse
</div>

{{ $contests->links() }}

{{-- Модальное окно создания конкурса (только admin) --}}
@if(Auth::user()->isAdmin())
<div id="modal-create" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-lg mx-4">
        <h2 class="text-lg font-bold mb-4">Создать конкурс</h2>
        <form method="POST" action="{{ route('contests.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Название *</label>
                <input type="text" name="title" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
                <textarea name="description" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Дедлайн</label>
                <input type="datetime-local" name="deadline_at"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" checked id="is_active">
                <label for="is_active" class="text-sm text-gray-700">Активен</label>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg">
                    Создать
                </button>
                <button type="button"
                    onclick="document.getElementById('modal-create').classList.add('hidden')"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-4 py-2 rounded-lg">
                    Отмена
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
