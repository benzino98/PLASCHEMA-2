@extends('layouts.admin')

@section('title', 'Edit '.$leader->name)
@section('page_heading', 'Edit Director')

@section('content')
    <form method="POST" action="{{ route('admin.leadership.update', $leader) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.leadership._form')
    </form>
@endsection
