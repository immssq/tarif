@extends('layouts.app', ['title' => 'Edit Seputar'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Edit Seputar</div>
        </h1>
    
        <div class="section-body">
            @include('adminlte-templates::common.errors')

            <div class="card">
                <div class="card-header"><h4>Edit Seputar</h4></div>
                <div class="card-body">
                    <div class="row">
                         {!! Form::model($seputar, ['route' => ['seputars.update', $seputar->id], 'method' => 'patch']) !!}

                            @include('seputars.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection