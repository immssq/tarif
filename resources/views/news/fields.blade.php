
<!-- News Title Field -->
<div class="form-group col-sm-12">
    {!! Form::label('news_title', 'News Title:') !!}
    {!! Form::text('news_title', null, ['class' => 'form-control']) !!}
</div>

@if(isset($news->news_img))
<div class="form-group col-sm-6">
    {!! Form::label('uploaded_image', 'Uploaded Image:') !!}
    <img src="{{url('/uploaded_images/news/'.$news->news_img)}}" width="150" height="150" />
</div>
@endif

<div class="form-group col-sm-6">
    {!! Form::label('new_img', 'Upload New News Image:') !!}
    {!! Form::file('new_img', null, ['class' => 'form-control']) !!}
</div>

<!-- News Img Field -->
<div class="form-group col-sm-6">
    {!! Form::hidden('news_img', null, ['class' => 'form-control']) !!}
</div>
<!-- News Img Alt Field -->
<div class="form-group col-sm-6">
    {!! Form::label('news_img_alt', 'News Img Alt:') !!}
    {!! Form::text('news_img_alt', null, ['class' => 'form-control']) !!}
</div>

<!-- News Content Field -->
<div class="form-group col-sm-12 col-lg-12">
    {!! Form::label('news_content', 'News Content:') !!}
    {!! Form::textarea('news_content', null, ['class' => 'form-control editor']) !!}
</div>

<!-- News String Date Field -->
<div class="form-group col-sm-6">
    {!! Form::label('news_string_date', 'News String Date:') !!}
    {!! Form::text('news_string_date', null, ['class' => 'form-control']) !!}
</div>

<!-- News Tags Field -->
<div class="form-group col-sm-6">
    {!! Form::label('news_tags', 'News Tags:') !!}
    {!! Form::text('news_tags', null, ['class' => 'form-control']) !!}
</div>

<!-- Submit Field -->
<div class="form-group col-sm-12">
    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
    <a href="{!! route('news.index') !!}" class="btn btn-default">Cancel</a>
</div>
