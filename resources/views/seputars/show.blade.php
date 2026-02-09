@extends('layouts.app', ['title' => 'Show Seputar'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Show Seputar</div>
        </h1>

        <div class="section-body">
            <div class="card">
                <div class="card-header"><h4>Show Seputar</h4></div>
                <div class="card-body">
                    <div class="row">
                        @include('seputars.show_fields')
                        <a href="{!! route('seputars.index') !!}" class="btn btn-default">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
