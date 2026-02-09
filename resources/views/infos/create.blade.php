@extends('layouts.app', ['title' => 'Create Info'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Create Info</div>
        </h1>
    
        <div class="section-body">
            @include('adminlte-templates::common.errors')

            <div class="card">
                <div class="card-header"><h4>Create Info</h4></div>
                <div class="card-body">
                    <div class="row">
                        {!! Form::open(['route' => 'infos.store']) !!}

                            @include('infos.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
