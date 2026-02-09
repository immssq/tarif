@extends('layouts.app', ['title' => 'News'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>News</div>
            <div class="float-right">
               <a class="btn btn-primary btn-sm" href="{!! route('news.create') !!}">Add New</a>
           </div>
        </h1>
    
        <div class="section-body">
            @include('flash::message')

            <div class="card">
                <div class="card-header"><h4>News</h4></div>
                <div class="card-body">
                    @include('news.table')
                </div>
                <div class="card-footer">
                    <div class="text-center">
                    
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

