@extends('layouts.app')

@section('content')

<h2>Archived Tasks</h2>

<table class="table">

    <tr>
        <th>Title</th>
        <th>Action</th>
    </tr>

    @foreach($tasks as $task)

    <tr>

        <td>{{ $task->title }}</td>

        <td>

            <form action="{{ route('tasks.restore',$task->id) }}"
                  method="POST">

                @csrf

                <button class="btn btn-success">
                    Restore
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection