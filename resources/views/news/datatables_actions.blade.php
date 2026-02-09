{!! Form::open(['route' => ['news.destroy', $id_news], 'method' => 'delete']) !!}
<div class='btn-group'>
    <a href="{{ route('news.show', $id_news) }}" class='btn btn-default btn-xs'>
        View
    </a>
    <a href="{{ route('news.edit', $id_news) }}" class='btn btn-default btn-xs'>
        Edit
    </a>
    {!! Form::button('Delete', [
        'type' => 'submit',
        'class' => 'btn btn-danger btn-xs',
        'onclick' => "return confirm('Are you sure?')"
    ]) !!}
</div>
{!! Form::close() !!}
