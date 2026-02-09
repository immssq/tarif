
<!-- Logo Field -->
<div class="form-group col-sm-12">
    {!! Form::label('new_logo', 'Logo:') !!}
    {!! Form::file('new_logo', null, ['class' => 'form-control']) !!}<br>
    @if(isset($apps->logo))
	    <label>Uploaded Logo :</label><br>
	    <img src="{{url('uploaded_images/apps/'.$apps->logo)}}" width="200" height="200" />
    @endif
</div>

<!-- App Name Field -->
<div class="form-group col-sm-12">
    {!! Form::label('app_name', 'App Name:') !!}
    {!! Form::text('app_name', null, ['class' => 'form-control']) !!}
</div>
@if(isset($apps->logo))
{!! Form::hidden('logo', null, ['class' => 'form-control']) !!}
@endif
<!-- App Desc Field -->
<div class="form-group col-sm-12">
    {!! Form::label('app_desc', 'App Desc:') !!}
    {!! Form::textarea('app_desc', null, ['class' => 'form-control']) !!}
</div>

<!-- Url Field -->
<div class="form-group col-sm-12">
    {!! Form::label('url', 'Url:') !!}
    {!! Form::text('url', null, ['class' => 'form-control']) !!}
</div>

<!-- Submit Field -->
<div class="form-group col-sm-12">
    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
    <a href="{!! route('apps.index') !!}" class="btn btn-default">Cancel</a>
</div>
