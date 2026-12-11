@extends('layouts.adminlayout')

@section('contenido')
    @include('servicios._form', [
        'servicio' => null,
        'action'   => route('servicios.store'),
        'method'   => 'POST',
    ])
@endsection
