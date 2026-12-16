@extends('layouts.pharmacy')

@section('title', $title)
@section('meta_desription', $meta_description)

@section('content')
    @livewire('pharmacy-search')
@endsection
