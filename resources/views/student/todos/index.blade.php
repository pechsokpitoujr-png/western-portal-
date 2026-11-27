@extends('layouts.student')
@section('title', 'To-Do List')
@section('heading', 'To-Do List')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/todo.css') }}">
@endpush

@section('content')
    <div class="infor-cart three">
        <div class="total-cart"><div class="icon ic-blue"><i class="fa-solid fa-hourglass-half"></i></div>
            <div class="info"><h4>Pending</h4><p>{{ $counts['pending'] }}</p></div></div>
        <div class="total-cart"><div class="icon ic-red"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div class="info"><h4>Missed</h4><p>{{ $counts['missed'] }}</p></div></div>
        <div class="total-cart"><div class="icon ic-green"><i class="fa-solid fa-circle-check"></i></div>
            <div class="info"><h4>Finished</h4><p>{{ $counts['done'] }}</p></div></div>
    </div>

    <form class="panel add-form" method="POST" action="{{ route('student.todos.store') }}" autocomplete="off">
        @csrf
        <input type="text" name="title" class="field" value="{{ old('title') }}" placeholder="What do you need to do? (e.g. Finish PHP assignment)" maxlength="120" required>
        <input type="date" name="date" class="field" value="{{ old('date', today()->toDateString()) }}" required>
        <input type="time" name="time" class="field" value="{{ old('time') }}" title="Optional time">
        <button type="submit" class="button button-primary"><i class="fa-solid fa-plus"></i>Add Task</button>
    </form>
    @foreach ($errors->all() as $e) <p class="badge badge-red" style="margin-bottom:10px">{{ $e }}</p> @endforeach

    <div class="todo-toolbar">
        <div class="tabs">
            @foreach (['all' => 'All', 'pending' => 'Pending', 'missed' => 'Missed', 'done' => 'Finished'] as $key => $label)
                <a class="tab {{ $filter === $key ? 'active' : '' }}" href="{{ route('student.todos.index', ['filter' => $key]) }}" style="text-decoration:none">
                    {{ $label }} <span class="count">{{ $counts[$key] }}</span>
                </a>
            @endforeach
        </div>

        @if ($counts['done'] > 0)
            <form method="POST" action="{{ route('student.todos.clear') }}" data-confirm="{{ $counts['done'] }} finished task(s) will be removed from your list.">
                @csrf @method('DELETE')
                <button type="submit" class="button button-danger"><i class="fa-solid fa-broom"></i>Remove finished</button>
            </form>
        @endif
    </div>

    <div id="todoList">
        @forelse ($groups as $g)
            <div class="day-group">
                <div class="day-title {{ $g['today'] ? 'is-today' : '' }}">{{ $g['name'] }} <small>{{ $g['sub'] }}</small></div>
                @foreach ($g['items'] as $t)
                    @php $s = $t->status; @endphp
                    <div class="todo-item {{ $s }}">
                        <form method="POST" action="{{ route('student.todos.toggle', $t) }}" style="display:contents">
                            @csrf @method('PATCH')
                            <button type="submit" class="check" role="checkbox" aria-checked="{{ $s === 'done' ? 'true' : 'false' }}" aria-label="Mark as finished">
                                @if ($s === 'done')<i class="fa-solid fa-check"></i>@endif
                            </button>
                        </form>
                        <div class="todo-text">
                            <strong>{{ $t->title }}</strong>
                            @if ($t->time)<small><i class="fa-regular fa-clock"></i> {{ \App\Support\Fmt::time($t->time) }}</small>@endif
                        </div>
                        <div class="todo-actions">
                            @if ($s === 'missed')<span class="badge badge-red"><i class="fa-solid fa-triangle-exclamation"></i>Missed</span>
                            @elseif ($s === 'done')<span class="badge badge-green">Finished</span>@endif
                            <form method="POST" action="{{ route('student.todos.destroy', $t) }}" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn" aria-label="Delete task"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="panel"><div class="empty"><i class="fa-regular fa-square-check"></i>Nothing here. Add a task above!</div></div>
        @endforelse
    </div>
@endsection
