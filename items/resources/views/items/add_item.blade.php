<h1>Add Item</h1>

<form method="post" action="{{ url('add_item_action') }}">
    @csrf
    <label>Summary:</label><br>
    <input type="text" name="summary"><br><br>

    <label>Details:</label><br>
    <textarea name="details"></textarea><br><br>

    <button type="submit">Add Item</button>
</form>

<a href="{{ url('/') }}">Back to List</a>
