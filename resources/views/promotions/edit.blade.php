@extends('layouts.app', ['title' => 'Edit Promotion'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Edit Promotion</div>
        </h1>
    
        <div class="section-body">
            @include('adminlte-templates::common.errors')

            <div class="card">
                <div class="card-header"><h4>Edit Promotion</h4></div>
                <div class="card-body">
                    <div class="row">
                         {!! Form::model($promotion, ['route' => ['promotions.update', $promotion->id], 'method' => 'patch']) !!}

                            @include('promotions.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection