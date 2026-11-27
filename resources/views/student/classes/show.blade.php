@extends('layouts.student')
@section('title', $class->name)
@section('heading', $class->name)
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/class-detail.css') }}">
@endpush

@section('content')
<div id="detailRoot" style="--c: {{ $class->color }}">
    <a class="back-link" href="{{ route('student.classes.index') }}"><i class="fa-solid fa-arrow-left"></i>All classes</a>

    @if ($tab === 'stream')
        <div class="banner">
            <div><h1>{{ $class->name }}</h1><p>{{ $class->code }} &middot; {{ $class->section }} &middot; {{ $class->teacher->name ?? '' }}</p></div>
            <i class="big {{ $class->icon }}"></i>
        </div>
    @else
        <div class="title-bar">
            <div class="dot"><i class="{{ $class->icon }}"></i></div>
            <div><h3>{{ $class->name }}</h3><p>{{ $class->code }} &middot; {{ $class->section }}</p></div>
        </div>
    @endif

    <div class="detail-tabs">
        <a class="detail-tab {{ $tab === 'stream' ? 'active' : '' }}" href="{{ route('student.classes.show', [$class->id, 'tab' => 'stream']) }}" style="text-decoration:none"><i class="fa-regular fa-comment-dots"></i>Stream</a>
        <a class="detail-tab {{ $tab === 'classwork' ? 'active' : '' }}" href="{{ route('student.classes.show', [$class->id, 'tab' => 'classwork']) }}" style="text-decoration:none"><i class="fa-solid fa-clipboard-list"></i>Classwork</a>
        <a class="detail-tab {{ $tab === 'people' ? 'active' : '' }}" href="{{ route('student.classes.show', [$class->id, 'tab' => 'people']) }}" style="text-decoration:none"><i class="fa-solid fa-user-group"></i>People</a>
    </div>

    {{-- ================= STREAM ================= --}}
    @if ($tab === 'stream')
        <div class="stream-layout">
            <div class="panel panel-body upcoming">
                <h4>Upcoming</h4>
                @forelse ($upcoming as $w)
                    <a class="up-item" href="{{ route('student.classes.show', [$class->id, 'tab' => 'classwork', 'item' => $w->id]) }}" style="text-decoration:none">
                        <small class="{{ $w->due_in === 0 ? 'up-due-today' : '' }}">{{ $w->due_label }}</small>
                        <span>{{ $w->title }}</span>
                    </a>
                @empty
                    <p class="none">Woohoo, no work due soon!</p>
                @endforelse
                @if ($upcoming->count())
                    <a class="view-all-btn" href="{{ route('student.classes.show', [$class->id, 'tab' => 'classwork']) }}" style="text-decoration:none">View all</a>
                @endif
            </div>

            <div class="feed">
                @forelse ($feed as $f)
                    <div class="panel post">
                        @if ($f['kind'] === 'post')
                            <div class="post-head">
                                <div class="avatar">{{ \App\Support\Fmt::initials($class->teacher->name ?? 'T') }}</div>
                                <div><strong>{{ $class->teacher->name ?? '' }}</strong><small>{{ \App\Support\Fmt::short($f['date']) }}</small></div>
                            </div>
                            <p>{{ $f['text'] }}</p>
                        @else
                            @php $w = $f['item']; $t = $w->type_info; @endphp
                            <a class="post-work" href="{{ route('student.classes.show', [$class->id, 'tab' => 'classwork', 'item' => $w->id]) }}" style="text-decoration:none;color:inherit">
                                <div class="w-ic"><i class="{{ $t['icon'] }}"></i></div>
                                <div>
                                    <strong>{{ $class->teacher->name ?? 'Teacher' }} {{ $t['verb'] }}: {{ $w->title }}</strong>
                                    <small>{{ \App\Support\Fmt::short($f['date']) }}</small>
                                </div>
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="panel"><div class="empty"><i class="fa-regular fa-comment-dots"></i>No posts yet.</div></div>
                @endforelse
            </div>
        </div>

    {{-- ================= CLASSWORK ================= --}}
    @elseif ($tab === 'classwork')
        @forelse ($topics as $topicName => $items)
            <section class="topic">
                <h3>{{ $topicName }}</h3>
                @foreach ($items as $it)
                    @php $ty = $it->type_info; @endphp
                    <div class="work {{ $openItem == $it->id ? 'open' : '' }}" id="work-{{ $it->id }}">
                        <button type="button" class="work-head" aria-expanded="{{ $openItem == $it->id ? 'true' : 'false' }}">
                            <div class="w-ic"><i class="{{ $ty['icon'] }}"></i></div>
                            <div class="w-title">
                                <strong>{{ $it->title }}</strong>
                                <small>Posted {{ \App\Support\Fmt::short($it->posted_at) }} &middot; {{ $ty['label'] }}</small>
                            </div>
                            <span class="w-due">{{ $it->due_label }}</span>
                            <i class="fa-solid fa-chevron-down chev"></i>
                        </button>
                        <div class="work-body">
                            <div class="work-meta">
                                <div><small>Deadline</small><strong>{{ $it->due_at ? \App\Support\Fmt::date($it->due_at) . ', 11:59 PM' : 'No deadline' }}</strong></div>
                                <div><small>Points</small><strong>{{ $it->points !== null ? $it->points . ' points' : 'Not graded' }}</strong></div>
                                <div><small>Type</small><strong>{{ $ty['label'] }}</strong></div>
                            </div>
                            <p class="desc">{{ $it->description }}</p>

                            @if ($it->due_at && $it->due_in >= 0)
                                @if (in_array($it->id, $addedToTodo))
                                    <button type="button" class="button button-soft" disabled><i class="fa-solid fa-check"></i>Added to To-Do</button>
                                @else
                                    <form method="POST" action="{{ route('student.todos.fromClasswork', $it) }}">
                                        @csrf
                                        <button type="submit" class="button button-soft"><i class="fa-solid fa-plus"></i>Add to To-Do</button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>
                @endforeach
            </section>
        @empty
            <div class="panel"><div class="empty"><i class="fa-solid fa-clipboard-list"></i>No classwork yet.</div></div>
        @endforelse

    {{-- ================= PEOPLE ================= --}}
    @else
        <section class="people-section">
            <h3>Teacher</h3>
            <div class="person">
                <div class="avatar">{{ \App\Support\Fmt::initials($class->teacher->name ?? 'T') }}</div>
                <div>{{ $class->teacher->name ?? '-' }}<small>{{ $class->teacher->email ?? '' }}</small></div>
            </div>
        </section>
        <section class="people-section">
            <h3>Students<span>{{ $people->count() }} students</span></h3>
            @foreach ($people as $p)
                <div class="person">
                    <div class="avatar">{{ \App\Support\Fmt::initials($p->name) }}</div>
                    <div>{{ $p->name }} @if ($p->id == $me)<span class="badge badge-blue">You</span>@endif</div>
                </div>
            @endforeach
        </section>
    @endif
</div>
@endsection
