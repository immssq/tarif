@extends('layouts.app', ['title' => 'Edit News'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Edit News1</div>
        </h1>
    
        <div class="section-body">
            @include('adminlte-templates::common.errors')

            <div class="card">
                <div class="card-header"><h4>Edit News</h4></div>
                <div class="card-body">
                    <div class="row">
                         {!! Form::model($news, ['route' => ['news.update', $news->id], 'method' => 'patch','files'=>true]) !!}

                            @include('news.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection