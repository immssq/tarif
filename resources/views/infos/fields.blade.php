<!-- Info Name Field -->
<div class="form-group col-sm-6">
    {!! Form::label('info_name', 'Info Name:') !!}
    {!! Form::text('info_name', null, ['class' => 'form-control']) !!}
</div>

<!-- Info Content Field -->
<div class="form-group col-sm-6">
    {!! Form::label('info_content', 'Info Content:') !!}
    {!! Form::text('info_content', null, ['class' => 'form-control']) !!}
</div>

<!-- Info Href Field -->
<div class="form-group col-sm-6">
    {!! Form::label('info_href', 'Info Href:') !!}
    {!! Form::text('info_href', null, ['class' => 'form-control']) !!}
</div>

<!-- Info Fa Icon Field -->
<div class="form-group col-sm-6">
    {!! Form::label('info_fa_icon', 'Info Fa Icon:') !!}
    {!! Form::text('info_fa_icon', null, ['class' => 'form-control']) !!}
</div>

<!-- Submit Field -->
<div class="form-group col-sm-12">
    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
    <a href="{!! route('infos.index') !!}" class="btn btn-default">Cancel</a>
</div>
