    <style>
        .category-container {
            width: 90%;
            max-width: 1000px;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .add-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 25px;
            background: #4f46e5;
            color: #fff;
            border: none;
            text-decoration: none;
            border-radius: 10px;
            transition: background 0.3s, transform 0.2s;
        }

        .add-btn:hover {
            color: #09d8ca;
            background: #4338ca;
            transform: translateY(-2px);
        }

        .alert-success {
            background: #d1fae5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        table th,
        table td {
            padding: 12px 15px;
            text-align: left;
        }

        table th {
            background: #4f46e5;
            color: #fff;
        }

        table tbody tr {
            transition: background 0.3s, transform 0.2s;
        }

        table tbody tr:hover {
            background: #f1f3ff;
            transform: scale(1.01);
        }

        /* Action Buttons */
        .action-btn {
            padding: 6px 12px;
            border-radius: 10px;
            color: #fff;
            font-size: 14px;
            border: none;
            cursor: pointer;
            margin-right: 5px;
            transition: background 0.3s, transform 0.2s;
        }

        .edit-btn {
            background: #10b981;
        }

        .edit-btn:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .delete-btn {
            background: #ef4444;
        }

        .delete-btn:hover {
            background: #b91c1c;
            transform: translateY(-2px);
        }

        /* Pagination */
        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #4f46e5;
            transition: background 0.3s, color 0.3s;
        }

        .pagination a:hover {
            background: #4f46e5;
            color: #fff;
        }

        .pagination .active {
            background: #4f46e5;
            color: #fff;
            border-color: #4338ca;
        }

        @media (max-width: 600px) {
            .category-container {
                width: 95%;
                padding: 15px;
            }

            table th,
            table td {
                padding: 8px 10px;
                font-size: 14px;
            }

            .add-btn {
                width: 100%;
                text-align: center;
            }
        }

        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        /* Modal Content */
        .category-modal-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 6px 40px rgba(214, 134, 4, 0.514);
            z-index: 1000;
            width: 400px;
            height: 300px;
            text-align: center;
        }

        /* Buttons inside modal */
        .confirm-btn,
        .cancel-btn {
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            margin: 10px;
            font-weight: bold;
        }

        .confirm-btn {
            background: #ef4444;
            color: #fff;
            box-shadow: 0 5px 20px rgba(214, 113, 4, 0.514);

        }

        .confirm-btn:hover {
            background: #b91c1c;
            box-shadow: 0 10px 30px rgba(124, 42, 224, 0.514);

        }

        .cancel-btn {
            background: #ccc;
            color: #333;
            box-shadow: 0 10px 30px rgba(42, 160, 224, 0.514);

        }

        .cancel-btn:hover {
            background: #999;
        }
    </style>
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
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created at</th>
                        <th>Updated at</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($category as $cat)
                        <tr>
                            <td>{{ $cat->id }}</td>
                            <td>{{ $cat->name }}</td>
                            <td>{{ $cat->description }}</td>
                            <td>{{ $cat->created_at }}</td>
                            <td>{{ $cat->updated_at }}</td>
                            <td>
                                {{-- <a href="/category/edit/{{ $cat->id }}" class="action-btn edit-btn">Edit</a> --}}
                                <button class="action-btn edit-btn"
                                    onclick="openEditModal({{ $cat->id }}, '{{ $cat->name }}', '{{ $cat->description }}')">
                                    Edit
                                </button>
                                <button class="action-btn delete-btn"
                                    onclick="openModal({{ $cat->id }}, '{{ $cat->name }}')">Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                @if ($category->onFirstPage())
                    <span class="active">&laquo;</span>
                @else
                    <a href="{{ $category->previousPageUrl() }}">&laquo;</a>
                @endif

                @foreach ($category->getUrlRange(1, $category->lastPage()) as $page => $url)
                    @if ($page == $category->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($category->hasMorePages())
                    <a href="{{ $category->nextPageUrl() }}">&raquo;</a>
                @else
                    <span class="active">&raquo;</span>
                @endif
            </div>

        </div>
        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" style="display:none;">
            <div class="modal-overlay"></div>
            <div class="category-modal-content">
                <h3>CONFIRM DELETE</h3>
                <p id="modal-text">Are you sure you want to delete this category?</p>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="cancel-btn" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="confirm-btn">Delete</button>
                </form>
            </div>
        </div>
        <!-- Add Category Modal -->
        <div id="addModal" style="display:none;">
            <div class="modal-overlay"></div>
            <div class="category-modal-content">
                <h3>ADD CATEGORY</h3>

                <form method="POST" action="{{route('addCat')}}">
                    @csrf

                    <input type="text" name="name" placeholder="Category Name" required
                        style="width:100%; padding:10px; margin-bottom:10px; border-radius:8px; border:1px solid #ccc;">

                    <textarea name="description" placeholder="Description" required
                        style="width:100%; padding:10px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc;"></textarea>

                    <button type="button" class="cancel-btn" onclick="closeAddModal()">Cancel</button>
                    <button type="submit" class="confirm-btn">Save</button>
                </form>
            </div>
        </div>
        <!-- Edit Category Modal -->
        <div id="editModal" style="display:none;">
            <div class="modal-overlay"></div>
            <div class="category-modal-content">
                <h3>EDIT CATEGORY</h3>

                <form id="editForm" method="POST">
                    @csrf

                    <input type="text" id="edit-name" name="name" required
                        style="width:100%; padding:10px; margin-bottom:10px; border-radius:8px; border:1px solid #ccc;">

                    <textarea id="edit-description" name="description" required
                        style="width:100%; padding:10px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc;"></textarea>

                    <button type="button" class="cancel-btn" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="confirm-btn">Update</button>
                </form>
            </div>
        </div>

        <script>
            function openModal(id, name) {
                const modal = document.getElementById('deleteModal');
                const form = document.getElementById('deleteForm');
                const modalText = document.getElementById('modal-text');

                modal.style.display = 'block';
                modalText.textContent = `Are you sure you want to delete the category "${name}"?`;

                form.action = `/category/delete/${id}`;
            }

            function closeModal() {
                document.getElementById('deleteModal').style.display = 'none';
            }

            function openAddModal() {
                document.getElementById('addModal').style.display = 'block';
            }

            function closeAddModal() {
                document.getElementById('addModal').style.display = 'none';
            }

            function openEditModal(id, name, description) {
                const modal = document.getElementById('editModal');
                const form = document.getElementById('editForm');

                document.getElementById('edit-name').value = name;
                document.getElementById('edit-description').value = description;

                form.action = `/category/update/${id}`;
                modal.style.display = 'block';
            }

            function closeEditModal() {
                document.getElementById('editModal').style.display = 'none';
            }
            document.addEventListener('DOMContentLoaded', function() {
                const alert = document.getElementById('success-alert');

                if (alert) {
                    setTimeout(() => {
                        alert.style.transition = 'all 0.5s ease';
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateY(-10px)';

                        setTimeout(() => {
                            alert.remove();
                        }, 500);
                    }, 2000);
                }
            });
        </script>
    @endsection
