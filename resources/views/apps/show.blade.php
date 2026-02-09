@extends('layouts.app', ['title' => 'Show Apps'])

@section('content')
    <section class="section">
        <h2 class="section-header">
            <div>Show Apps</div>
        </h2>

        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        @include('apps.show_fields')
                        <a href="{!! route('apps.index') !!}" class="btn btn-default">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
