@extends('layouts.app')

@section('content')

<h2>Dashboard</h2>

<p>You're logged in!</p>

<a href="{{ route('tasks.index') }}"
class="btn btn-primary">

Manage Tasks

</a>

@endsection