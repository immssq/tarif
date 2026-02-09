@extends('layouts.app', ['title' => 'Create Menu'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>{{(isset($parrent_name)) ? 'Create Sub Menu to '.$parrent_name : 'Create Main Menu'}}</div>
        </h1>
    
        <div class="section-body">
            @include('adminlte-templates::common.errors')

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        {!! Form::open(['route' => 'menus.store']) !!}

                            @include('menus.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
