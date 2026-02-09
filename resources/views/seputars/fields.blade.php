<!-- Id Page Field -->
<div class="form-group col-sm-6">
    {!! Form::label('id_page', 'Id Page:') !!}
    {!! Form::number('id_page', null, ['class' => 'form-control']) !!}
</div>

<!-- Submit Field -->
<div class="form-group col-sm-12">
    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
    <a href="{!! route('seputars.index') !!}" class="btn btn-default">Cancel</a>
</div>
