@extends('layouts.app', ['title' => 'Show Promotion'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Show Promotion</div>
        </h1>

        <div class="section-body">
            <div class="card">
                <div class="card-header"><h4>Show Promotion</h4></div>
                <div class="card-body">
                    <div class="row">
                        @include('promotions.show_fields')
                        <a href="{!! route('promotions.index') !!}" class="btn btn-default">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
