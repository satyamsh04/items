<h1>{{ $item->summary }}</h1>

<p>{{ $item->details }}</p>

<a href="{{ url('/') }}">Back to List</a> |
<a href="{{ url('item_update/'.$item->id) }}">Edit</a> |
<a href="{{ url('item_delete/'.$item->id) }}">Delete</a>
