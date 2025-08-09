@extends('layouts.dashboard')

@section('content')
    @include('partials.header')
    @include('partials.nav')
    @include('partials.indicadores')
    @include('partials.graficos')
    @include('partials.resultados')
    @include('partials.metas')
    @include('partials.footer')
@endsection
