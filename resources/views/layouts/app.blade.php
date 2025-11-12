{{-- resources/views/admin/layouts/app.blade.php --}}

@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content_header')
    <h1>@yield('page-title', 'Dashboard')</h1>
@stop

@section('content')
    @yield('content-body')
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    @yield('extra-css')
@stop

@section('js')
    <script> console.log('Admin Dashboard Loaded!'); </script>
    @yield('extra-js')
@stop
