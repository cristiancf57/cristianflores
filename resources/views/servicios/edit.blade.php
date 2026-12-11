@extends('layouts.adminlayout')

@section('contenido')
    @include('servicios._form', [
        'servicio' => $servicio,
        'action'   => route('servicios.update', $servicio->id),
        'method'   => 'PUT',
    ])
@endsection
