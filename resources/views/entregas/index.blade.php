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
            @include('entregas.partials.card-resumen')
            {{-- aquí luego pondremos la tabla de entregas, filtros, etc --}}
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @include('entregas.partials.scripts')
@endpush