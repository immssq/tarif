@extends('layouts.app', ['title' => 'Show Info'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Show Info</div>
        </h1>

        <div class="section-body">
            <div class="card">
                <div class="card-header"><h4>Show Info</h4></div>
                <div class="card-body">
                    <div class="row">
                        @include('infos.show_fields')
                        <a href="{!! route('infos.index') !!}" class="btn btn-default">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
