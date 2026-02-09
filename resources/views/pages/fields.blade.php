<!-- Page Menu Owner if Exist -->
@if(isset($id_parent))
	<input type="hidden" name="id_menu" value="{{$id_parent}}" />
@endif

<!-- Page Title Field -->
<div class="form-group col-sm-12">
    {!! Form::label('page_title', 'Page Title:') !!}
    {!! Form::text('page_title', null, ['class' => 'form-control']) !!}
</div>

<!-- Page Content Field -->
<div class="form-group col-sm-12">
    {!! Form::label('page_content', 'Page Content:') !!}
    {!! Form::textarea('page_content', null, ['class' => 'form-control editor']) !!}
</div>

<!-- Submit Field -->
<div class="form-group col-sm-12">
    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
    <a href="{!! route('pages.index') !!}" class="btn btn-default">Cancel</a>
</div>
