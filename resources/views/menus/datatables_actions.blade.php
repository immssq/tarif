{!! Form::open(['route' => ['menus.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group'>
    @if($menu_type == 'drop')
    <a href="{{ route('sub-menus.index', $id) }}" class='btn btn-default btn-xs'>
        View Sub Menus
    </a>
    @else
        @if($id_parent == null)
        <a href="{{ route('pages.edit', $id_page) }}" class='btn btn-default btn-xs'>
            View / Edit Page
        </a>
        @else
        <a href="{{ route('submenu_page.edit', ['id_parrent' => $id_parent, 'id_page'=>$id_page])}}" class='btn btn-default btn-xs'>
            View / Edit Page
        </a>
        @endif
    @endif
    <a href="{{ route('menus.edit', $id) }}" class='btn btn-default btn-xs'>
        Edit Menu 
    </a>
    {!! Form::button('Delete', [
        'type' => 'submit',
        'class' => 'btn btn-danger btn-xs',
        'onclick' => "return confirm('Are you sure?')"
    ]) !!}
</div>
{!! Form::close() !!}
