@extends('layouts.admin')

@section('title', 'Add Director')
@section('page_heading', 'Add Director')

@section('content')
    <form method="POST" action="{{ route('admin.leadership.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.leadership._form')
    </form>
@endsection
