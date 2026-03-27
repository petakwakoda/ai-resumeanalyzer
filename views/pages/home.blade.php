@extends('layout.master')

@section('title', 'Home')

@section('content')
    <h3>Welcome to the resume analyzer app</h3>
     <p>click <a href="{{ $routes['upload'] }}">here </a> to upload your resume</p>
@endsection