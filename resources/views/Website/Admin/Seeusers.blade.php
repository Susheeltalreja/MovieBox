<title>User list</title>

<x-admin-navbar>

</x-admin-navbar>

@if(session('Success'))
    <div id="soo" class="alert alert-secondary">
        {{ session('Success') }}
    </div>
@endif
@if(session('Successed'))
    <div id="soo" class="alert alert-secondary">
        {{ session('Successed') }}
    </div>
@endif

@if (session('hold'))
    <div id="soo" class="alert alert-secondary">
        {{ session('hold') }}
    </div>
@endif

<div class="container">

    <nav aria-label="breadcrumb" class="bread mt-5">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-bold"
                    href="/admin/Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-semibold"
                    href="/admin/User_list">User_list</a></li>
        </ol>
    </nav>


    <div class="mt-4">
        <div class="d-flex justify-content-between">
            <h4 id="sol" class="mb-3">User_Information</h4>
            <form action="{{url('admin/Delete_User')}}" method="POST" class="mb-2 p-0">
                @csrf
                @method('DELETE')
                <button type="submit" style="background-color: #1E293B"
                    class="text-light btn-sm px-3 py-2 rounded-3 d-flex align-items-center justify-content-center"
                    style="min-width: 120px; font-weight: 500;"
                    onclick="return confirm('Are you sure you want to delete all users?')">
                    Delete All
                </button>
            </form>
        </div>
    </div>
    <div id="tab" class="table-responsive shadow rounded-3 mb-4" style="height: 500px; overflow-y: auto;">
        <table class="table table-hover align-middle text-center mb-0">
            <thead class="table-dark sticky-top">
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                        </td>
                        <td>{{ $user->User_Name }}</td>
                        <td>{{ $user->User_Email }}</td>
                        <td>{{ $user->Role }}</td>
                        <td>{{ optional($user->created_at)->format('d M, Y') ?? 'Not Avaliable' }}</td>
                        <td>
                            <a href="/admin/Edit_User/{{ $user->User_Id }}" class="btn btn-dark btn-sm text-light">Edit</a>
                            <form action="/admin/Delete_User/{{ $user->User_Id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Are you Sure');" type="submit"
                                    class="btn btn-warning btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3 mx-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

</div>

<script>

    setTimeout(() => {

        let subscribe = document.getElementById('soo');

        if (subscribe) {
            subscribe.style.transition = 'opacity 1s ease';
            subscribe.style.opacity = '0';
            setTimeout(() => {
                subscribe.style.display = 'none';
            }, 1000);
        }
    }, 1500);

</script>

<x-footer>

</x-footer>