@extends('layouts.teacher')
@section('title', $class->name)

@section('content')
    <p style="margin-bottom:14px"><a href="{{ route('teacher.myclasses.index') }}"><i class="fa-solid fa-arrow-left"></i> All my classes</a></p>

    <div class="row2">
        <div class="card">
            <div class="card-head"><h3>Students ({{ $class->students->count() }})</h3></div>
            <div class="table-container">
                <table>
                    <thead><tr><th>ID</th><th>Name</th><th>Email</th></tr></thead>
                    <tbody>
                    @forelse ($class->students as $s)
                        <tr><td>{{ $s->student_code }}</td><td>{{ $s->name }}</td><td>{{ $s->email }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="empty-row">No students enrolled.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-head"><h3>Post to class stream</h3></div>
                <form method="POST" action="{{ route('teacher.myclasses.posts.store', $class) }}">
                    @csrf
                    <textarea name="text" rows="3" style="width:100%;padding:8px;border:1px solid #d9dee7;border-radius:8px;font-family:inherit" placeholder="Share something with the class..." required>{{ old('text') }}</textarea>
                    @error('text') <span class="field-error">{{ $message }}</span> @enderror
                    <button class="btn small" type="submit" style="margin-top:8px">Post</button>
                </form>
                @foreach ($posts as $p)
                    <div class="mini-item"><span><b>{{ $p->created_at->format('M j') }}</b><small>{{ $p->text }}</small></span></div>
                @endforeach
            </div>

            <div class="card">
                <div class="card-head"><h3>Add classwork</h3></div>
                <form method="POST" action="{{ route('teacher.myclasses.classwork.store', $class) }}" class="panel-form" style="box-shadow:none;padding:0;margin:0">
                    @csrf
                    <div class="grid">
                        <div><label>Topic</label><input type="text" name="topic" value="{{ old('topic', 'General') }}" required></div>
                        <div><label>Title</label><input type="text" name="title" value="{{ old('title') }}" required></div>
                        <div><label>Type</label>
                            <select name="type">@foreach ($types as $key => $t)<option value="{{ $key }}">{{ $t['label'] }}</option>@endforeach</select></div>
                        <div><label>Due date</label><input type="date" name="due_at" value="{{ old('due_at') }}"></div>
                        <div><label>Points</label><input type="number" name="points" min="0" value="{{ old('points') }}"></div>
                    </div>
                    <label style="margin-top:10px">Description</label>
                    <textarea name="description">{{ old('description') }}</textarea>
                    @foreach ($errors->all() as $e) <span class="field-error">{{ $e }}</span> @endforeach
                    <button class="submit" type="submit">Post classwork</button>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Classwork</h3></div>
        <div class="table-container">
            <table>
                <thead><tr><th>Topic</th><th>Title</th><th>Type</th><th>Posted</th><th>Due</th><th>Points</th></tr></thead>
                <tbody>
                @forelse ($classworks as $w)
                    <tr>
                        <td>{{ $w->topic }}</td><td>{{ $w->title }}</td><td>{{ $w->type_info['label'] }}</td>
                        <td>{{ $w->posted_at->format('M j') }}</td>
                        <td>{{ $w->due_at ? $w->due_at->format('M j') : '-' }}</td>
                        <td>{{ $w->points ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-row">No classwork yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
