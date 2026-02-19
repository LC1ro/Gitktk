@extends('layouts.app')
@section('title', $contest->title)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <a href="{{ route('contests.index') }}" class="text-sm text-indigo-600 hover:underline">← Конкурсы</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-1">{{ $contest->title }}</h1>
        @if($contest->description)
            <p class="text-sm text-gray-500 mt-1">{{ $contest->description }}</p>
        @endif
    </div>
    @if($user->isParticipant() && $contest->isAcceptingSubmissions())
    <a href="{{ route('contests.submissions.create', $contest) }}"
        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg transition">
        + Подать заявку
    </a>
    @endif
</div>

<div class="space-y-3">
    @forelse($submissions as $submission)
    <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
        <div class="flex items-start justify-between">
            <div>
                <a href="{{ route('submissions.show', $submission) }}"
                    class="font-medium text-gray-800 hover:text-indigo-600">
                    {{ $submission->title }}
                </a>
                @if(!$user->isParticipant())
                    <p class="text-xs text-gray-400 mt-0.5">{{ $submission->user->name }}</p>
                @endif
                <div class="flex items-center gap-3 mt-2">
                    @php
                        $colors = [
                            'draft'     => 'bg-gray-100 text-gray-600',
                            'submitted' => 'bg-blue-100 text-blue-700',
                            'needs_fix' => 'bg-orange-100 text-orange-700',
                            'accepted'  => 'bg-green-100 text-green-700',
                            'rejected'  => 'bg-red-100 text-red-700',
                        ];
                        $labels = [
                            'draft'     => 'Черновик',
                            'submitted' => 'Отправлена',
                            'needs_fix' => 'Требует доработки',
                            'accepted'  => 'Принята',
                            'rejected'  => 'Отклонена',
                        ];
                    @endphp
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $colors[$submission->status] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $labels[$submission->status] ?? $submission->status }}
                    </span>
                    <span class="text-xs text-gray-400">
                        {{ $submission->attachments->count() }} файл(ов)
                    </span>
                </div>
            </div>
            <a href="{{ route('submissions.show', $submission) }}"
                class="text-sm text-indigo-600 hover:underline">
                Открыть →
            </a>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-xl p-10 text-center text-gray-400 border border-gray-100">
        @if($user->isParticipant())
            У вас пока нет заявок в этом конкурсе
        @else
            Заявок пока нет
        @endif
    </div>
    @endforelse
</div>

{{ $submissions->links() }}
@endsection
