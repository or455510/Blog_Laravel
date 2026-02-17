<div class="card shadow-sm p-4">

<h4 class="mb-3">My Profile</h4>

@if(session('success'))

<div class="alert alert-success">
{{ session('success') }}
</div>

@endif


<form method="POST"
      action="{{ route('profile.update') }}"
      enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="text-center mb-4">

<img
src="{{ $user->avatar
? asset('storage/'.$user->avatar)
: 'https://ui-avatars.com/api/?name='.urlencode($user->name)
}}"
class="rounded-circle mb-2"
width="120"
height="120">

<input type="file"
       name="avatar"
       class="form-control">

</div>


<div class="mb-3">

<label>Name</label>

<input type="text"
       name="name"
       class="form-control"
       value="{{ $user->name }}">

</div>


<div class="mb-3">

<label>Email</label>

<input type="email"
       name="email"
       class="form-control"
       value="{{ $user->email }}">

</div>


<div class="text-end">

<button class="btn btn-primary px-4">
Save
</button>

</div>

</form>

</div>
