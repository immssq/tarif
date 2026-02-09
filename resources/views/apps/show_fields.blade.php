<div class="col-sm-6">
    <!-- Id App Field -->
    <div class="form-group">
        {!! Form::label('id_app', 'Id App:') !!}
        <p>{!! $apps->id !!}</p>
    </div>

    <!-- App Desc Field -->
    <div class="form-group">
        {!! Form::label('app_desc', 'App Desc:') !!}
        <p>{!! $apps->app_desc !!}</p>
    </div>

    <!-- Logo Field -->
    <div class="form-group">
        {!! Form::label('logo', 'Logo:') !!}<br>
        <img src="{{url('uploaded_images/apps/'.$apps->logo)}}" width="200" height="200">
    </div>    
</div>

<div class="col-sm-6">
    <!-- Url Field -->
    <div class="form-group">
        {!! Form::label('url', 'Url:') !!}
        <p>{!! $apps->url !!}</p>
    </div>

    <!-- Created At Field -->
    <div class="form-group">
        {!! Form::label('created_at', 'Created At:') !!}
        <p>{!! $apps->created_at !!}</p>
    </div>

    <!-- Updated At Field -->
    <div class="form-group">
        {!! Form::label('updated_at', 'Updated At:') !!}
        <p>{!! $apps->updated_at !!}</p>
    </div>
</div>




