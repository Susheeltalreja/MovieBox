<title>Show list</title>

<x-admin-navbar>

</x-admin-navbar>


@if (session('Success'))
    <div id="success" class="alert alert-secondary">
        {{ session('Success') }}
    </div>
@endif
@if (session('Successeds'))
    <div id="success" class="alert alert-secondary">
        {{ session('Successeds') }}
    </div>
@endif
@if (session('Successed'))
    <div id="success" class="alert alert-secondary">
        {{ session('Successed') }}
    </div>
@endif

@if (session('hold'))
    <div id="success" class="alert alert-secondary">
        {{ session('hold') }}
    </div>
@endif

<div class="container">

    <nav aria-label="breadcrumb" class="bread mt-5">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-bold"
                    href="/admin/Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-semibold"
                    href="/admin/Show_list">Shows</a></li>
        </ol>
    </nav>


    <div class="mt-4">
        <div class="d-flex justify-content-between mb-2 align-items-center">
            <h4 id="sol" class="mb-0">Shows List</h4>
            <div class="d-flex gap-2">
                <a href="/admin/Add_Show"
                    class="btn btn-dark btn-sm px-3 py-2 rounded-3 d-flex align-items-center justify-content-center"
                    style="min-width: 120px; font-weight: 500;">
                    Add Show
                </a>

                <form action="{{url('admin/Delete_Show')}}" method="POST" class="m-0 p-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background-color: #1E293B"
                        class="text-light btn-sm px-3 py-2 rounded-3 d-flex align-items-center justify-content-center"
                        style="min-width: 120px; font-weight: 500;"
                        onclick="return confirm('Are you sure you want to delete all shows?')">
                        Delete All
                    </button>
                </form>
            </div>
        </div>
        <div id="tab" class="table-responsive shadow rounded-3 mb-4" style="height: 500px; overflow-y: auto;">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-dark text-light sticky-top">
                    <tr>
                        <th>Id</th>
                        <th>Movie_Name</th>
                        <th>Box_Price</th>
                        <th>Platinum_Price</th>
                        <th>Gold_Price</th>
                        <th>City</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($show_list as $list)
                        <tr>
                            <th class="fw-light">{{ ($show_list->currentPage() - 1) * $show_list->perpage() + $loop->iteration }}</th>
                            <th class="fw-light">{{ $list->Show_Movie }}</th>
                            <th class="fw-light">{{ $list->Box_Price }}</th>
                            <th class="fw-light">{{ $list->Platinum_Price }}</th>
                            <th class="fw-light">{{ $list->Gold_Price }}</th>
                            <th class="fw-light">{{ $list->Show_City }}</th>
                            <th class="fw-light">{{ $list->Show_location }}</th>
                            <th class="fw-light">{{ $list->Show_Date }}</th>
                            <th class="fw-light">{{ $list->Show_Time }}</th>
                            <td>
                                <a href="/admin/Edit_Show/{{ $list->Show_Id }}"
                                    class="btn btn-dark btn-sm text-light mb-1">Edit</a>
                                <form action="/admin/Delete_Show/{{ $list->Show_Id }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Are you Sure');" type="submit"
                                        class="btn btn-warning btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">No shows Added</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-3 mx-3">
                {{ $show_list->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

</div>

<script>
    setTimeout(() => {
        let dot = document.getElementById('success');
        if (dot) {
            dot.style.transition = 'opacity 1s ease';
            dot.style.opacity = '0';
            setTimeout(() => {
                dot.style.display = 'none';
            }, 1000);
        }
    }, 1500);
</script>

<x-footer>

</x-footer>