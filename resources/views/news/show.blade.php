@extends('layouts.app', ['title' => 'Show News'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Show News</div>
        </h1>

        <div class="section-body">
            <div class="card">
                <div class="card-header"><h4>Show News</h4></div>
                <div class="card-body">
                    <div class="row">
                        @include('news.show_fields')
                        <a href="{!! route('news.index') !!}" class="btn btn-default">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
