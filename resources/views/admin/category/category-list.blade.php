@extends('master')
@section('title', 'category')
@section('contents')
    <div class="category-container">
        <h2>CATEGORY LIST</h2>

        {{-- <a href="/add_category" class="add-btn">Add New Category</a> --}}
        <button class="add-btn" onclick="openAddModal()">ADD CATEGORY</button>

        <!-- Success Alert -->
        @if (session('status'))
            <div id="success-alert" class="alert-success">
                {{ session('status') }}
            </div>
        @endif

        <!-- Category Table -->
        <table class="category-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description }}</td>
                        <td>
                            <a href="/admin/category/edit/{{ $category->id }}" class="edit-btn">Edit</a>
                            <a href="/admin/category/delete/{{ $category->id }}" class="delete-btn">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            @if ($categories->onFirstPage())
                <span class="active">&laquo;</span>
            @else
                <a href="{{ $categories->previousPageUrl() }}">&laquo;</a>
            @endif

            @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                @if ($page == $categories->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($categories->hasMorePages())
                <a href="{{ $categories->nextPageUrl() }}">&raquo;</a>
            @else
                <span class="active">&raquo;</span>
            @endif
        </div>
    </div>

    <!-- Add Category Modal -->
    <div id="add-modal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h2>Add New Category</h2>
            <form action="/admin/category/add" method="post">
                @csrf
                <input type="text" name="name" placeholder="Category Name" required>
                <input type="text" name="description" placeholder="Category Description" required>
                <button type="submit">Add Category</button>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById("add-modal").style.display = "block";
        }

        function closeAddModal() {
            document.getElementById("add-modal").style.display = "none";
        }
    </script>

@endsection
