@extends('layouts.app')

@section('content')
    @include('components.jumbo', [
        'title' => strtoupper($option),
    ])

    @include('components.continuous.' . $option)
@endsection
