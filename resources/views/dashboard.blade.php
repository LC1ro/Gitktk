@extends('layouts.app')
@section('title', 'Дашборд')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Добро пожаловать, {{ $user->name }}</h1>
    <p class="text-gray-500 text-sm mt-1">Роль: <strong>{{ $user->role }}</strong></p>
</div>

{{-- ADMIN --}}
@if($user->isAdmin())
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <p class="text-sm text-gray-500">Конкурсов</p>
        <p class="text-3xl font-bold text-indigo-600">{{ $data['contests_count'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <p class="text-sm text-gray-500">Всего заявок</p>
        <p class="text-3xl font-bold text-gray-800">{{ $data['submissions_count'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <p class="text-sm text-gray-500">Ожидают рассмотрения</p>
        <p class="text-3xl font-bold text-yellow-600">{{ $data['pending_count'] }}</p>
    </div>
</div>
<div class="flex gap-3">
    <a href="{{ route('contests.index') }}"
        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg transition">
        Управление конкурсами
    </a>
</div>

{{-- JURY --}}
@elseif($user->isJury())
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <p class="text-sm text-gray-500">Всего заявок</p>
        <p class="text-3xl font-bold text-gray-800">{{ $data['submissions_count'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <p class="text-sm text-gray-500">На рассмотрении</p>
        <p class="text-3xl font-bold text-yellow-600">{{ $data['pending_count'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <p class="text-sm text-gray-500">Принято</p>
        <p class="text-3xl font-bold text-green-600">{{ $data['accepted_count'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <p class="text-sm text-gray-500">Отклонено</p>
        <p class="text-3xl font-bold text-red-600">{{ $data['rejected_count'] }}</p>
    </div>
</div>
<a href="{{ route('contests.index') }}"
    class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg transition">
    Просмотреть заявки
</a>

{{-- PARTICIPANT --}}
@else
<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-semibold text-gray-700">Мои заявки</h2>
    <a href="{{ route('contests.index') }}"
        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg transition">
        + Подать заявку
    </a>
</div>

@if($data['my_submissions']->isEmpty())
    <div class="bg-white rounded-xl shadow-sm p-10 text-center border border-gray-100">
        <p class="text-gray-400 mb-4">У вас пока нет заявок</p>
        <a href="{{ route('contests.index') }}"
            class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg">
            Выбрать конкурс
        </a>
    </div>
@else
    <div class="space-y-3">
        @foreach($data['my_submissions'] as $submission)
        <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100 flex items-center justify-between">
            <div>
                <a href="{{ route('submissions.show', $submission) }}"
                    class="font-medium text-gray-800 hover:text-indigo-600">
                    {{ $submission->title }}
                </a>
                <p class="text-xs text-gray-400 mt-0.5">{{ $submission->contest->title }}</p>
            </div>
            @php
                $colors = ['draft'=>'bg-gray-100 text-gray-600','submitted'=>'bg-blue-100 text-blue-700','needs_fix'=>'bg-orange-100 text-orange-700','accepted'=>'bg-green-100 text-green-700','rejected'=>'bg-red-100 text-red-700'];
                $labels = ['draft'=>'Черновик','submitted'=>'Отправлена','needs_fix'=>'Доработка','accepted'=>'Принята','rejected'=>'Отклонена'];
            @endphp
            <span class="text-xs px-2 py-0.5 rounded-full {{ $colors[$submission->status] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $labels[$submission->status] ?? $submission->status }}
            </span>
        </div>
        @endforeach
    </div>
@endif
@endif
@endsection
