@extends('layouts.app')
@section('title', $submission->title)

@section('content')
@php
    $statusColors = [
        'draft'     => 'bg-gray-100 text-gray-700',
        'submitted' => 'bg-blue-100 text-blue-700',
        'needs_fix' => 'bg-orange-100 text-orange-700',
        'accepted'  => 'bg-green-100 text-green-700',
        'rejected'  => 'bg-red-100 text-red-700',
    ];
    $statusLabels = [
        'draft'     => 'Черновик',
        'submitted' => 'Отправлена',
        'needs_fix' => 'Требует доработки',
        'accepted'  => 'Принята',
        'rejected'  => 'Отклонена',
    ];
@endphp

<div class="flex items-center gap-2 mb-4">
    <a href="{{ route('contests.show', $submission->contest) }}" class="text-sm text-indigo-600 hover:underline">
        ← {{ $submission->contest->title }}
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Левая колонка: основная информация --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Заголовок и статус --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-start justify-between mb-3">
                <h1 class="text-xl font-bold text-gray-800">{{ $submission->title }}</h1>
                <span class="text-sm px-3 py-1 rounded-full {{ $statusColors[$submission->status] ?? '' }}">
                    {{ $statusLabels[$submission->status] ?? $submission->status }}
                </span>
            </div>
            @if($submission->description)
                <p class="text-gray-600 text-sm">{{ $submission->description }}</p>
            @endif
            <p class="text-xs text-gray-400 mt-3">
                Автор: {{ $submission->user->name }} &middot;
                {{ $submission->created_at->format('d.m.Y H:i') }}
            </p>

            {{-- Кнопки участника --}}
            @if($user->isParticipant() && $submission->user_id === $user->id)
            <div class="flex gap-2 mt-4 pt-4 border-t border-gray-100">
                @if($submission->isEditable())
                <button onclick="document.getElementById('modal-edit').classList.remove('hidden')"
                    class="text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg">
                    Редактировать
                </button>
                @endif
                @if(in_array($submission->status, ['draft', 'needs_fix']) && $submission->hasScannedAttachment())
                <form method="POST" action="{{ route('submissions.submit', $submission) }}">
                    @csrf
                    <button class="text-sm bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg">
                        Отправить на рассмотрение
                    </button>
                </form>
                @elseif(in_array($submission->status, ['draft', 'needs_fix']) && !$submission->hasScannedAttachment())
                <p class="text-xs text-orange-600 py-1.5">Загрузите файл для отправки</p>
                @endif
            </div>
            @endif

            {{-- Кнопки жюри/admin --}}
            @if(($user->isJury() || $user->isAdmin()) && $submission->status === 'submitted')
            <div class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-sm font-medium text-gray-700 mb-2">Изменить статус:</p>
                <form method="POST" action="{{ route('submissions.changeStatus', $submission) }}" class="space-y-2">
                    @csrf
                    <textarea name="comment" rows="2" placeholder="Комментарий (необязательно)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    <div class="flex gap-2">
                        <button type="submit" name="status" value="accepted"
                            class="text-sm bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg">
                            Принять
                        </button>
                        <button type="submit" name="status" value="needs_fix"
                            class="text-sm bg-orange-500 hover:bg-orange-600 text-white px-3 py-1.5 rounded-lg">
                            Доработать
                        </button>
                        <button type="submit" name="status" value="rejected"
                            class="text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg">
                            Отклонить
                        </button>
                    </div>
                </form>
            </div>
            @endif
        </div>

        {{-- Файлы --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h2 class="font-semibold text-gray-700 mb-3">Файлы</h2>

            @if($submission->attachments->isEmpty())
                <p class="text-sm text-gray-400">Файлов нет</p>
            @else
            <div class="space-y-2">
                @foreach($submission->attachments as $attachment)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="text-2xl">
                            @php
                                $ext = pathinfo($attachment->original_name, PATHINFO_EXTENSION);
                                $icons = ['pdf' => '📄', 'zip' => '📦', 'png' => '🖼️', 'jpg' => '🖼️', 'jpeg' => '🖼️'];
                            @endphp
                            {{ $icons[$ext] ?? '📎' }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700">{{ $attachment->original_name }}</p>
                            <p class="text-xs text-gray-400">
                                {{ round($attachment->size / 1024, 1) }} KB &middot;
                                @php
                                    $attColors = ['pending' => 'text-yellow-600', 'scanned' => 'text-green-600', 'rejected' => 'text-red-600'];
                                    $attLabels = ['pending' => 'Проверяется', 'scanned' => 'Проверен', 'rejected' => 'Отклонён'];
                                @endphp
                                <span class="{{ $attColors[$attachment->status] ?? '' }}">
                                    {{ $attLabels[$attachment->status] ?? $attachment->status }}
                                </span>
                                @if($attachment->rejection_reason)
                                    : {{ $attachment->rejection_reason }}
                                @endif
                            </p>
                        </div>
                    </div>
                    @if($user->isParticipant() && $submission->isEditable() && $submission->user_id === $user->id)
                    <form method="POST" action="{{ route('submissions.attachments.delete', [$submission, $attachment]) }}"
                        onsubmit="return confirm('Удалить файл?')">
                        @csrf @method('DELETE')
                        <button class="text-xs text-red-500 hover:text-red-700">Удалить</button>
                    </form>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            {{-- Загрузка файла --}}
            @if($user->isParticipant() && $submission->isEditable() && $submission->user_id === $user->id && $submission->attachments->count() < 3)
            <form method="POST" action="{{ route('submissions.attachments.upload', $submission) }}"
                enctype="multipart/form-data" class="mt-3 pt-3 border-t border-gray-100">
                @csrf
                <div class="flex gap-2">
                    <input type="file" name="file" required accept=".pdf,.zip,.png,.jpg,.jpeg"
                        class="text-sm text-gray-600 flex-1 border border-gray-300 rounded-lg px-3 py-1.5">
                    <button type="submit"
                        class="text-sm bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg whitespace-nowrap">
                        Загрузить
                    </button>
                </div>
                <p class="text-xs text-gray-400 mt-1">PDF, ZIP, PNG, JPG — до 10 MB. Осталось {{ 3 - $submission->attachments->count() }} слот(а)</p>
            </form>
            @endif
        </div>

        {{-- Комментарии --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h2 class="font-semibold text-gray-700 mb-3">Комментарии ({{ $submission->comments->count() }})</h2>

            @forelse($submission->comments as $comment)
            <div class="mb-3 pb-3 border-b border-gray-100 last:border-0 last:mb-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-sm font-medium text-gray-700">{{ $comment->user->name }}</span>
                    <span class="text-xs text-gray-400">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                    <span class="text-xs px-1.5 py-0.5 rounded
                        @if($comment->user->isJury()) bg-yellow-100 text-yellow-700
                        @elseif($comment->user->isAdmin()) bg-red-100 text-red-700
                        @else bg-gray-100 text-gray-500
                        @endif">
                        {{ $comment->user->role }}
                    </span>
                </div>
                <p class="text-sm text-gray-600">{{ $comment->body }}</p>
            </div>
            @empty
            <p class="text-sm text-gray-400">Комментариев нет</p>
            @endforelse

            <form method="POST" action="{{ route('submissions.comments', $submission) }}" class="mt-4 pt-3 border-t border-gray-100">
                @csrf
                <textarea name="body" rows="2" required placeholder="Написать комментарий..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                <button type="submit"
                    class="mt-2 text-sm bg-gray-700 hover:bg-gray-800 text-white px-4 py-1.5 rounded-lg">
                    Отправить
                </button>
            </form>
        </div>
    </div>

    {{-- Правая колонка: инфо --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-700 mb-3">Информация</h3>
            <dl class="space-y-2 text-sm">
                <div>
                    <dt class="text-gray-400">Конкурс</dt>
                    <dd class="font-medium text-gray-700">{{ $submission->contest->title }}</dd>
                </div>
                <div>
                    <dt class="text-gray-400">Автор</dt>
                    <dd class="font-medium text-gray-700">{{ $submission->user->name }}</dd>
                </div>
                <div>
                    <dt class="text-gray-400">Создана</dt>
                    <dd class="text-gray-700">{{ $submission->created_at->format('d.m.Y') }}</dd>
                </div>
                <div>
                    <dt class="text-gray-400">Обновлена</dt>
                    <dd class="text-gray-700">{{ $submission->updated_at->format('d.m.Y H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>

{{-- Модалка редактирования --}}
@if($user->isParticipant() && $submission->isEditable() && $submission->user_id === $user->id)
<div id="modal-edit" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-lg mx-4">
        <h2 class="text-lg font-bold mb-4">Редактировать заявку</h2>
        <form method="POST" action="{{ route('submissions.update', $submission) }}" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Название</label>
                <input type="text" name="title" value="{{ $submission->title }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ $submission->description }}</textarea>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg">
                    Сохранить
                </button>
                <button type="button"
                    onclick="document.getElementById('modal-edit').classList.add('hidden')"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-4 py-2 rounded-lg">
                    Отмена
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@endsection
