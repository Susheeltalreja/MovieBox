<title>Movie list</title>

<x-admin-navbar>

</x-admin-navbar>

@if(session('Destroy'))
    <div id="del" class="alert alert-secondary">
        {{ session('Destroy') }}
    </div>
@endif

@if(session('Edit'))
    <div id="del" class="alert alert-secondary">
        {{ session('Edit') }}
    </div>
@endif

@if (session('hold'))
    <div id="del" class="alert alert-secondary">
        {{ session('hold') }}
    </div>
@endif

@if (session('Success'))
    <div id="del" class="alert alert-secondary">
        {{ session('Success') }}
    </div>
@endif

<div class="container">

    <nav aria-label="breadcrumb" class="bread mt-5">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-bold"
                    href="/admin/Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a class="text-dark text-decoration-none fw-semibold"
                    href="/admin/Movie_list">Movies</a></li>
        </ol>
    </nav>


    <div class="mt-4">
        <div class="d-flex justify-content-between mb-2 align-items-center">
            <h4 id="sol" class="mb-0">Movies List</h4>
            <div class="d-flex gap-2">
                <a href="/admin/Add_Movie"
                    class="btn btn-dark btn-sm px-3 py-2 rounded-3 d-flex align-items-center justify-content-center"
                    style="min-width: 120px; font-weight: 500;">
                    Add Movie
                </a>

                <form action="{{url('admin/Delete_Movie')}}" method="POST" class="m-0 p-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background-color: #1E293B"
                        class="text-light btn-sm px-3 py-2 rounded-3 d-flex align-items-center justify-content-center"
                        style="min-width: 120px; font-weight: 500;"
                        onclick="return confirm('Are you sure you want to delete all movies?')">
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
                        <th>Category</th>
                        <th>Language</th>
                        <th>Date</th>
                        <th>Duration</th>
                        <th>Rating</th>
                        <th>Description</th>
                        <th>Trailer</th>
                        <th>Link</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list as $movielist)
                        <tr>
                            <td>{{ ($list->currentPage() - 1) * $list->perpage() + $loop->iteration }}</td>
                            <td>{{ $movielist->Movie_Name }}</td>
                            <td>{{ $movielist->Movie_Category }}</td>
                            <td>{{ $movielist->Movie_Language }}</td>
                            <td>{{ $movielist->Movie_Date }}</td>
                            <td>{{ $movielist->Movie_Duration }}</td>
                            <td>{{ $movielist->Movie_Rating }}</td>
                            <td title="{{ $movielist->Movie_Description }}">
                                {{ \Illuminate\Support\Str::limit($movielist->Movie_Description, 20) }}
                            </td>
                            <td><a class="text-dark text-decoration-none" href="{{ $movielist->Movie_Trailer }}"
                                    target="_blank">Watch Trailer</a></td>
                            <td>
                                @if ($movielist->Movie_link)
                                    <a class="text-dark text-decoration-none" href="{{ $movielist->Movie_link }}"
                                        target="_blank">Watch Movie</a>
                                @else
                                    <span class="text-muted">No link</span>
                                @endif
                            </td>


                            <td><img src="{{ asset('Movie/Upload/Images/' . $movielist->Movie_Image) }}" alt="No Image"
                                    class="img-thumbnail" style="height:50px; width:50px;">
                            </td>
                            <td>
                                <a href="/admin/Edit_Movie/{{ $movielist->Movie_id }}"
                                    class="btn btn-dark btn-sm text-light mb-1">Edit</a>
                                <form action="/admin/Delete_Movie/{{ $movielist->Movie_id }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return alert('Are you Sure');" type="submit"
                                        class="btn btn-warning btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12">No Movie Add Yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-3 mx-3">
                {{ $list->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

</div>

<script>

    setTimeout(() => {

        let subscribe = document.getElementById('del');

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