

<!-- Id Parent Field -->
@if(isset($menu->id_parent))
<div class="form-group col-sm-6">
    <label>ID Parent</label>
    <p>{{$menu->id_parent}}</p>
</div>
@endif

@if(isset($id_parent))
<input type="hidden" name="id_parent" value="{{isset($id_parent)?$id_parent:null}}" />
@else
{!! Form::hidden('id_parent', null, ['class' => 'form-control']) !!}
@endif

<!-- Id Page Field -->
{!! Form::hidden('id_page', null, ['class' => 'form-control']) !!}

<!-- Menu Type Field -->
<div class="form-group col-sm-6">
    {!! Form::label('menu_type', 'Menu Type:') !!}
    <select name="menu_type" class="form-control" > 

        <option value="page" @if(isset($menu->menu_type)) {{($menu->menu_type == 'page') ? 'selected' : ''}} @endif>Page</option>
        <option value="drop" @if(isset($menu->menu_type)) {{($menu->menu_type == 'drop') ? 'selected' : ''}} @endif>Drop-down</option>
    </select>
</div>

<!-- Menu Name Field -->
<div class="form-group col-sm-6">
    {!! Form::label('menu_name', 'Menu Name:') !!}
    {!! Form::text('menu_name', null, ['class' => 'form-control']) !!}
</div>

<!-- Submit Field -->
<div class="form-group col-sm-12">
    {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
    <a href="{!! route('menus.index') !!}" class="btn btn-default">Cancel</a>
</div>
