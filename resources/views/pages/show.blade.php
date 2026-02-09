@extends('layouts.app', ['title' => 'Show Pages'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Show Pages</div>
        </h1>

        <div class="section-body">
            <div class="card">
                <div class="card-header"><h4>Show Pages</h4></div>
                <div class="card-body">
                    <div class="row">
                        @include('pages.show_fields')
                        <a href="{!! route('pages.index') !!}" class="btn btn-default">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
