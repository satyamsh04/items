<h1>Update Item</h1>

<form method="post" action="{{ url('update_item_action') }}">
    @csrf
    <input type="hidden" name="id" value="{{ $item->id }}">

    <label>Summary:</label><br>
    <input type="text" name="summary" value="{{ $item->summary }}"><br><br>

    <label>Details:</label><br>
    <textarea name="details">{{ $item->details }}</textarea><br><br>

    <button type="submit">Update Item</button>
</form>

<a href="{{ url('/') }}">Back to List</a>
