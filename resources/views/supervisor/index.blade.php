

@extends('supervisor.master')
@section('content')
@section('title' ,'Admin page')

@if (session('alert'))
    <script>
        alert("{{ session('alert') }}");
    </script>
@endif

<h1 class="h3 mb-4 text-gray-800">Blank Page</h1>
@endsection








