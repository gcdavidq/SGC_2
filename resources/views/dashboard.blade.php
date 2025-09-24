@extends('layouts.app')
@section('content')
    dashboard
    <br>
    <a href="{{route('convenio.create')}}" class="btn btn-primary" >
        Crear Convenio
    </a>
    
@endsection