
<div class="container">
    <h3>Edit Admin</h3>

    <form method="POST" action="{{ route('admin.users.update',$admin->id) }}">
        @csrf

        <input class="form-control mb-2" name="name" value="{{ $admin->name }}">
        <input class="form-control mb-2" name="email" value="{{ $admin->email }}">

        <button class="btn btn-primary">Update</button>
    </form>
</div>

