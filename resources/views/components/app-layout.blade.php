@extends('layouts.app')
@section('content')
    @if(isset($header))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
            {{ $header }}
        </div>
    @endif
    {{ $slot }}
@endsection
