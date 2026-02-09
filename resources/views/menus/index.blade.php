@extends('layouts.app', ['title' => 'Menus'])

@section('content')
    <section class="section">
        <h1 class="section-header">
            <div>{{(isset($breadcrumbs)) ? 'Sub Menu' : 'Main Menu'}}</div>
            <div class="float-right">
                @if(!isset($id_parrent))
                    <a class="btn btn-primary btn-sm" href="{!! route('menus.create') !!}">Add New</a>
               @else
                    <a class="btn btn-primary btn-sm" href="{!! route('sub-menus.create',$id_parrent) !!}">Add New</a>
               @endif
           </div>
        </h1>
    
        <div class="section-body">
            @include('flash::message')
            <div class="card">
                <div class="card-header"><h4>{{(isset($breadcrumbs)) ? $breadcrumbs :'Main Menu'}}</h4></div>
                <div class="card-body">
                    @include('menus.table')
                </div>
                <div class="card-footer">
                    <div class="text-center">
                    
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

