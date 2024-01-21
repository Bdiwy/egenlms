<form action="{{ route('management.storeGroup') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <input type="text" name="admin_id" value="{{ Auth::user()->id }}">
  <label for="group_name">Group Name</label>
  <input type="text" name="name" id="group_name">
  <br>

  <label for="bio">Bio</label>
  <input type="text" name="bio" id="bio">
  <br>

  <label for="image">Image</label>
  <input type="file" name="image" id="image">
  <br>

  <button type="submit">Create Group</button>
</form>

{{-- <form action="{{ route('management.storeGroup') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <label for="group_name">Group Name</label>
  <input type="text" name="name" id="group_name">
  <br>

  <label for="bio">Bio</label>
  <input type="text" name="bio" id="bio">
  <br>

  <label for="image">Image</label>
  <input type="file" name="image" id="image">
  <br>

  <button type="submit">Create Group</button>
</form> --}}
