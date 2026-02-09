@extends('layouts.app', ['title' => 'Create Pages'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Create Pages</div>
        </h1>
    
        <div class="section-body">
            @include('adminlte-templates::common.errors')

            <div class="card">
                <div class="card-header"><h4>Create Pages</h4></div>
                <div class="card-body">
                    <div class="row">
                        {!! Form::open(['route' => 'pages.store']) !!}

                            @include('pages.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
