<h1>All Items</h1>

<a href="{{ url('add_item') }}">Add New Item</a>

<ul>
    @foreach($items as $item)
        <li>
            <a href="{{ url('item_detail/'.$item->id) }}">{{ $item->summary }}</a>
        </li>
    @endforeach
</ul>
