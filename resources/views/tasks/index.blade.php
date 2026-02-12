<!DOCTYPE html>
<html>

<head>
    <title>Dashboard | Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4 p-3">
        <div class="container">
            <span class="navbar-brand">Task Manager</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger btn-sm">Logout ({{ auth()->user()->name }})</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            @can('create tasks')
                <div class="col-md-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">Add New Task</div>
                        <div class="card-body">
                            <form action="{{ route('tasks.store') }}" method="POST">
                                @csrf
                                <input type="text" name="title" class="form-control mb-2" placeholder="Task Title"
                                    required>
                                <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
                                <button class="btn btn-success w-100">Save Task</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

            <div class="{{ auth()->user()->can('create tasks') ? 'col-md-8' : 'col-md-12' }}">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-primary text-white shadow-sm">
                            <div class="card-body">
                                <h6>Total Tasks</h6>
                                <h3 id="total-count">{{ $total }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white shadow-sm">
                            <div class="card-body">
                                <h6>Completed</h6>
                                <h3 id="completed-count">{{ $completed }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-warning text-dark shadow-sm">
                            <div class="card-body">
                                <h6>Pending</h6>
                                <h3 id="pending-count">{{ $pending }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm">
                    <div class="card-header bg-white">All Tasks</div>
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Status</th>
                                <th>Created By</th>
                                @canany(['edit tasks','delete tasks'])
                                <th>Actions</th>
                                @endcanany

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $task)
                                <tr>
                                    <td>
                                        <strong>{{ $task->title }}</strong><br>
                                        <small class="text-muted">{{ $task->description }}</small>
                                    </td>

                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input status-checkbox" type="checkbox"
                                                data-id="{{ $task->id }}"
                                                {{ $task->status == 'Completed' ? 'checked' : '' }}
                                                {{ auth()->user()->hasRole('Viewer') ? 'disabled' : '' }}>
                                            <span
                                                class="badge {{ $task->status == 'Completed' ? 'bg-success' : 'bg-warning' }}">
                                                {{ $task->status }}
                                            </span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark">{{ $task->user->name }}</span></td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            @can('edit tasks')
                                                <button class="btn btn-sm btn-info text-white edit-btn"
                                                    data-id="{{ $task->id }}" data-title="{{ $task->title }}"
                                                    data-description="{{ $task->description }}">
                                                    Edit
                                                </button>
                                            @endcan

                                            @can('delete tasks')
                                                <button class="btn btn-sm btn-outline-danger delete-task-btn"
                                                    data-id="{{ $task->id }}">
                                                    Delete
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editTaskModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editTaskForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" id="edit_task_id">
                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" id="edit_title" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea id="edit_description" name="description" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {

            $('.delete-task-btn').on('click', function() {
                let taskId = $(this).data('id');
                let row = $(this).closest('tr');

                Swal.fire({
                    title: 'Are you Sure?',
                    text: "This task will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/tasks/' + taskId,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                row.fadeOut(600);
                                $('#total-count').text(response.total);
                                $('#completed-count').text(response.completed);
                                $('#pending-count').text(response.pending);
                                Swal.fire('Deleted!', 'Task removed.', 'success');
                            },
                            error: function() {
                                Swal.fire('Error!', 'Something Went Wrong.', 'error');
                            }
                        });
                    }
                });
            });


            $('.edit-btn').on('click', function() {
                let id = $(this).data('id');
                let title = $(this).data('title');
                let desc = $(this).data('description');

                $('#edit_title').val(title);
                $('#edit_description').val(desc);
                $('#editTaskForm').attr('action', '/tasks/' + id);
                $('#editTaskModal').modal('show');
            });


            $('.status-checkbox').on('change', function() {
                let id = $(this).data('id');
                let badge = $(this).siblings('.badge');
                let checkbox = $(this);

                $.ajax({
                    url: '/tasks/status/' + id,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status == 'Completed') {
                            badge.removeClass('bg-warning').addClass('bg-success').text(
                                'Completed');
                        } else {
                            badge.removeClass('bg-success').addClass('bg-warning').text(
                                'Pending');
                        }

                        $('#completed-count').text(response.completed);
                        $('#pending-count').text(response.pending);

                        Swal.fire({
                            icon: 'success',
                            title: 'Status Updated!',
                            timer: 800,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status == 403) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Denied!',
                                text: 'Permission Denied!'
                            });
                        }
                        checkbox.prop('checked', !checkbox.prop('checked'));
                    }
                });
            });
        });
    </script>

    <script>
        $('.edit-btn').click(function() {
            let id = $(this).data('id');
            let title = $(this).data('title');
            let desc = $(this).data('description');

            $('#edit_title').val(title);
            $('#edit_description').val(desc);
            $('#editTaskForm').attr('action', '/tasks/' + id);
            $('#editTaskModal').modal('show');
        });


        $('.status-checkbox').change(function() {
                    let id = $(this).data('id');
                    let badge = $(this).siblings('.badge');

                    $.ajax({
                            url: '/tasks/status/' + id,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                
                                if (response.status == 'Completed') {
                                    badge.removeClass('bg-warning').addClass('bg-success').text('Completed');
                                } else {
                                    badge.removeClass('bg-success').addClass('bg-warning').text('Pending');
                                }

                                
                                $('#completed-count').text(response.completed);
                                $('#pending-count').text(response.pending);

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Status Updated!',
                                    timer: 800,
                                    showConfirmButton: false
                                });
                            },
                            error: function(xhr) {
                                
                                if (xhr.status == 403) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Permission Denied!',
                                        text: 'Only Admin have Permission!'
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error!',
                                        text: 'Somthing Went Wrong Try Again.'
                                    });
                                }
                                
                                $(this).prop('checked', !$(this).prop('checked'));
                            });
                    });
    </script>
</body>

</html>
