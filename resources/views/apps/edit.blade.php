@extends('layouts.app', ['title' => 'Edit Apps'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Edit Apps</div>
        </h1>
    
        <div class="section-body">
            @include('adminlte-templates::common.errors')

            <div class="card">
                <div class="card-header"><h4>Edit Apps</h4></div>
                <div class="card-body">
                    <div class="row">
                         {!! Form::model($apps, ['route' => ['apps.update', $apps->id], 'method' => 'patch','files'=>true]) !!}

                            @include('apps.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection