<div class="card shadow-sm p-3">

<h4 class="mb-3">Manage Users</h4>

<table class="table table-hover">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
</tr>

@foreach($users as $row)

<tr>

<td>{{ $row->id }}</td>
<td>{{ $row->name }}</td>
<td>{{ $row->email }}</td>
<td>{{ $row->role }}</td>

</tr>

@endforeach

</table>

{{ $users->links() }}

</div>
