<!-- Id Field -->
<div class="form-group">
    {!! Form::label('id', 'Id:') !!}
    <p>{!! $menu->id !!}</p>
</div>

<!-- Id Parent Field -->
<div class="form-group">
    {!! Form::label('id_parent', 'Id Parent:') !!}
    <p>{!! $menu->id_parent !!}</p>
</div>

<!-- Id Page Field -->
<div class="form-group">
    {!! Form::label('id_page', 'Id Page:') !!}
    <p>{!! $menu->id_page !!}</p>
</div>

<!-- Menu Type Field -->
<div class="form-group">
    {!! Form::label('menu_type', 'Menu Type:') !!}
    <p>{!! $menu->menu_type !!}</p>
</div>

<!-- Menu Name Field -->
<div class="form-group">
    {!! Form::label('menu_name', 'Menu Name:') !!}
    <p>{!! $menu->menu_name !!}</p>
</div>

<!-- Created At Field -->
<div class="form-group">
    {!! Form::label('created_at', 'Created At:') !!}
    <p>{!! $menu->created_at !!}</p>
</div>

<!-- Updated At Field -->
<div class="form-group">
    {!! Form::label('updated_at', 'Updated At:') !!}
    <p>{!! $menu->updated_at !!}</p>
</div>

