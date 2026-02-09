<!-- Id News Field -->
<div class="form-group">
    {!! Form::label('id_news', 'Id News:') !!}
    <p>{!! $news->id_news !!}</p>
</div>

<!-- News Title Field -->
<div class="form-group">
    {!! Form::label('news_title', 'News Title:') !!}
    <p>{!! $news->news_title !!}</p>
</div>

<!-- News Img Field -->
<div class="form-group">
    {!! Form::label('news_img', 'News Img:') !!}
    <p>{!! $news->news_img !!}</p>
</div>

<!-- News Img Alt Field -->
<div class="form-group">
    {!! Form::label('news_img_alt', 'News Img Alt:') !!}
    <p>{!! $news->news_img_alt !!}</p>
</div>

<!-- News Content Field -->
<div class="form-group">
    {!! Form::label('news_content', 'News Content:') !!}
    <p>{!! $news->news_content !!}</p>
</div>

<!-- News String Date Field -->
<div class="form-group">
    {!! Form::label('news_string_date', 'News String Date:') !!}
    <p>{!! $news->news_string_date !!}</p>
</div>

<!-- News Tags Field -->
<div class="form-group">
    {!! Form::label('news_tags', 'News Tags:') !!}
    <p>{!! $news->news_tags !!}</p>
</div>

<!-- Created At Field -->
<div class="form-group">
    {!! Form::label('created_at', 'Created At:') !!}
    <p>{!! $news->created_at !!}</p>
</div>

<!-- Updated At Field -->
<div class="form-group">
    {!! Form::label('updated_at', 'Updated At:') !!}
    <p>{!! $news->updated_at !!}</p>
</div>

