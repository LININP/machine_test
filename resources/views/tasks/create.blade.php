@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Create Task</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('tasks.store') }}" method="POST">

        @csrf

        <div class="mb-3">

            <label class="form-label">Title</label>

            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title') }}">

        </div>

        <div class="mb-3">

            <label class="form-label">Description</label>

            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description') }}</textarea>

        </div>

        <div class="mb-3">

            <label class="form-label">Due Date</label>

            <input type="date"
                   name="due_date"
                   class="form-control"
                   value="{{ old('due_date') }}">

        </div>

        <div class="mb-3">

            <label class="form-label">Assign Users</label>

            <select name="users[]"
                    class="form-control"
                    multiple>

                @foreach($users as $user)

                    @if($user->id != auth()->id())

                        <option value="{{ $user->id }}">

                            {{ $user->name }}

                        </option>

                    @endif

                @endforeach

            </select>

            <small class="text-muted">
                Hold Ctrl and select multiple users.
            </small>

        </div>

        <button type="submit"
                class="btn btn-success">
            Save Task
        </button>

        <a href="{{ route('tasks.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

@endsection