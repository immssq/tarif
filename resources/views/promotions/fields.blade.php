<!-- Promo Title Field -->
<div class="form-group col-sm-12">
    {!! Form::label('promo_title', 'Promo Title:') !!}
    {!! Form::text('promo_title', null, ['class' => 'form-control']) !!}
</div>

<!-- Promo Short Desc Field -->
<div class="form-group col-sm-12 col-lg-12">
    {!! Form::label('promo_short_desc', 'Promo Short Desc:') !!}
    {!! Form::textarea('promo_short_desc', null, ['class' => 'form-control']) !!}
</div>

@if(isset($promotion->promo_img))
<div class="form-group col-sm-6">
    {!! Form::label('uploaded_promo_img', 'Uploaded Promo Img:') !!}
    <img src="{{url('/uploaded_images/promotions/'.$promotion->promo_img)}}" width="150" height="150"/>
</div>
@endif

<!-- Promo Img Field -->
<div class="form-group col-sm-6">
    {!! Form::label('new_promo_img', 'Upload Promo Img:') !!}
    {!! Form::file('new_promo_img', null, ['class' => 'form-control']) !!}
</div>
{!! Form::hidden('promo_img', null, ['class' => 'form-control']) !!}
<!-- Promo Img Alt Field -->
<div class="form-group col-sm-6">
    {!! Form::label('promo_img_alt', 'Promo Img Alt:') !!}
    {!! Form::text('promo_img_alt', null, ['class' => 'form-control']) !!}
</div>

<!-- Promo Content Field -->
<div class="form-group col-sm-12 col-lg-12">
    {!! Form::label('promo_content', 'Promo Content:') !!}
    {!! Form::textarea('promo_content', null, ['class' => 'form-control editor']) !!}
</div>

<!-- Promo Tags Field -->
<div class="form-group col-sm-12 col-lg-12">
    {!! Form::label('promo_tags', 'Promo Tags:') !!}
    {!! Form::textarea('promo_tags', null, ['class' => 'form-control']) !!}
</div>

<!-- Submit Field -->
<div class="form-group col-sm-12">
    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
    <a href="{!! route('promotions.index') !!}" class="btn btn-default">Cancel</a>
</div>
