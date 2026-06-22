@extends('layouts.app')

@push('styles')
    @include('entregas.partials.styles')
@endpush

@section('content')
<div id="wrapper">
    @include('entregas.partials.sidebar')

    <div id="page-content">
        @include('entregas.partials.navbar')

        <div class="container-fluid mt-4">
            @yield('page-content')
        </div>
    </div>
</div>
@endsection

