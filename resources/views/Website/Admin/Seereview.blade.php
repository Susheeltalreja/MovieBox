<title>Review list</title>

<x-admin-navbar>

</x-admin-navbar>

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
                    href="/admin/Review_list">Reviews</a></li>
        </ol>
    </nav>


    <div class="mt-4">
        <div class="d-flex justify-content-between mb-2 align-items-center">
            <h4 id="sol" class="mb-0">Reviews List</h4>
            <div class="d-flex gap-2">

                <form action="{{ url('admin/Delete_Review') }}" method="POST" class="m-0 p-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="text-light btn-sm px-3 py-2 rounded-3 d-flex align-items-center justify-content-center"
                        style="background-color: #1E293B; min-width: 120px; font-weight: 500;"
                        onclick="return confirm('Are you sure you want to delete all Reviews?')">
                        Delete All
                    </button>
                </form>
            </div>
        </div>
        <div id="tab" class="table-responsive shadow rounded-3 mb-4" style="height: 500px; overflow-y: auto;">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Id</th>
                        <th>User_id</th>
                        <th>User_Name</th>
                        <th>Movie_Name</th>
                        <th>Rating</th>
                        <th>Comment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($add as $adds)
                        <tr>
                            <td>{{($add->currentPage() - 1) * $add->perPage() + $loop->iteration }}</td>
                            <td>{{ $adds->user_id }}</td>
                            <td>{{ $adds->user->User_Name ?? 'murtaza' }}</td>
                            <td>{{ $adds->show_movie }}</td>
                            <td>⭐5/{{ $adds->rating }}</td>
                            <td>{{ $adds->comment }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No Review Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-3 mx-3">
                {{ $add->links('pagination::bootstrap-5') }}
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