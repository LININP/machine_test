@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<a href="{{ route('tasks.create') }}"
   class="btn btn-primary mb-3">
    Create Task
</a>

<a href="{{ route('tasks.archived') }}"
   class="btn btn-secondary mb-3">
    Archived Tasks
</a>

<table class="table table-bordered">

    <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Status</th>
        <th>Due Date</th>
        <th>Action</th>
    </tr>

    @foreach($tasks as $task)

    <tr>

        <td>{{ $task->title }}</td>
        <td>{{ $task->description }}</td>
        <td>{{ $task->status }}</td>
        <td>{{ $task->due_date }}</td>

        <td>

            <a href="{{ route('tasks.edit', $task->id) }}"
               class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="{{ route('tasks.destroy', $task->id) }}"
                  method="POST"
                  style="display:inline;">

                @csrf
                @method('DELETE')

                <button type="submit"
                        onclick="return confirm('Are you sure?')"
                        class="btn btn-danger btn-sm">
                    Archive
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection