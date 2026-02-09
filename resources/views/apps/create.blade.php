@extends('layouts.app', ['title' => 'Create Apps'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Create Apps</div>
        </h1>
    
        <div class="section-body">
            @include('adminlte-templates::common.errors')

            @include('flash::message')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        {!! Form::open(['route' => 'apps.store','files'=>true]) !!}

                            @include('apps.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
