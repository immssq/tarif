@extends('layouts.app', ['title' => 'Show Menu'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>Show Menu</div>
        </h1>

        <div class="section-body">
            <div class="card">
                <div class="card-header"><h4>Show Menu</h4></div>
                <div class="card-body">
                    <div class="row">
                        @include('menus.show_fields')
                        <a href="{!! route('menus.index') !!}" class="btn btn-default">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
