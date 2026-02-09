<!-- Id Page Field -->
<div class="form-group">
    {!! Form::label('id_page', 'Id Page:') !!}
    <p>{!! $pages->id_page !!}</p>
</div>

<!-- Page Title Field -->
<div class="form-group">
    {!! Form::label('page_title', 'Page Title:') !!}
    <p>{!! $pages->page_title !!}</p>
</div>

<!-- Page Content Field -->
<div class="form-group">
    {!! Form::label('page_content', 'Page Content:') !!}
    <p>{!! $pages->page_content !!}</p>
</div>

<!-- Created At Field -->
<div class="form-group">
    {!! Form::label('created_at', 'Created At:') !!}
    <p>{!! $pages->created_at !!}</p>
</div>

<!-- Updated At Field -->
<div class="form-group">
    {!! Form::label('updated_at', 'Updated At:') !!}
    <p>{!! $pages->updated_at !!}</p>
</div>

