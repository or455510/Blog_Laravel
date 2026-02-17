<div class="card shadow-sm p-3">

<h4 class="mb-3">Manage Articles</h4>

@if($articles->count())

<table class="table table-hover">

<tr>
<th>ID</th>
<th>Title</th>
<th>Status</th>
<th>Action</th>
</tr>

@foreach($articles as $row)

<tr>
<td>{{ $row->id }}</td>
<td>{{ $row->title }}</td>
<td>{{ $row->status }}</td>

<td>

<a href="{{ route('articles.edit',$row->id) }}"
   class="btn btn-sm btn-primary">Edit</a>

<form method="POST"
      action="{{ route('articles.destroy',$row->id) }}"
      class="d-inline">

@csrf
@method('DELETE')

<button class="btn btn-sm btn-danger">Delete</button>

</form>

</td>

</tr>

@endforeach

</table>

{{ $articles->links() }}

@else

<p>No Articles</p>

@endif

</div>
