@extends('layouts.app', ['title' => 'Edit Pages'])

@section('content')
    <section class="section">
        <h2 class="section-header">
            <div>Edit Pages</div>
        </h2>
    
        <div class="section-body">
            @include('adminlte-templates::common.errors')

            <div class="card">
                <div class="card-body">
                    <div class="row">
                         {!! Form::model($pages, ['route' => ['pages.update', $pages->id], 'method' => 'patch']) !!}

                            @include('pages.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection