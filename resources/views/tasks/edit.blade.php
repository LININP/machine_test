@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Edit Task</h2>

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

    <form action="{{ route('tasks.update', $task->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label class="form-label">Title</label>

            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title', $task->title) }}">

        </div>

        <div class="mb-3">

            <label class="form-label">Description</label>

            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description', $task->description) }}</textarea>

        </div>

        <div class="mb-3">

            <label class="form-label">Status</label>

            <select name="status" class="form-control">

                <option value="pending"
                    {{ $task->status == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="in_progress"
                    {{ $task->status == 'in_progress' ? 'selected' : '' }}>
                    In Progress
                </option>

                <option value="completed"
                    {{ $task->status == 'completed' ? 'selected' : '' }}>
                    Completed
                </option>

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">Due Date</label>

            <input type="date"
                   name="due_date"
                   class="form-control"
                   value="{{ old('due_date', $task->due_date) }}">

        </div>

        <button type="submit"
                class="btn btn-primary">
            Update Task
        </button>

        <a href="{{ route('tasks.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </form>

</div>



@endsection