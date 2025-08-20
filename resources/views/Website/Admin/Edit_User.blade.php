<title>Edit User</title>

<link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
<style>
    body {
        background-color: #1E293B;
    }
</style>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4" style="width: 100%; max-width:500px;">
        <form action="{{ url('/admin/Edit_User_Info/' . $upd->User_Id) }}" method="POST">
            @csrf
            @method('PUT')
            <h2 id="head" class="fw-bold mt-2 mb-4 text-center">Edit User</h2>
            <div class="form-floating mb-3">
                <input type="text" class="form-control move" name="e_name" id="name" placeholder="Name"
                    value="{{$upd->User_Name}}" />
                <label for="name" class="form-label">Name</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control move" name="m_category" id="email" placeholder="Email"
                    value="{{ $upd->User_Email }}" Disabled />
                <label for="email" class="form-label">Email</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control move" name="e_role" id="role" aria-describedby="helpId"
                    placeholder="Role" value="{{ $upd->Role }}" />
                <label for="role" class="form-label">Role</label>
            </div>
            <div class="d-flex justify-content-end">
                <button class="btn btn-outline-dark mt-2 px-3">Edit</button>
            </div>
        </form>
    </div>
</div>