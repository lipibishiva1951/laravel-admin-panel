<style>
     /* Admin Management Page */
.admin-management {
    margin-top: 30px;
}

.admin-management .card {
    border-radius: 12px;
    border: none;
}

.admin-management .card-header {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #fff;
    border-radius: 12px 12px 0 0;
}

.admin-management .card-header h4 {
    font-weight: 600;
}

.admin-management .btn-primary {
    background-color: #fff;
    color: #4f46e5;
    border: none;
    font-weight: 500;
}

.admin-management .btn-primary:hover {
    background-color: #e0e7ff;
}

/* Table */
.admin-table {
    margin-top: 15px;
    border-collapse: separate;
    border-spacing: 0 10px;
}

.admin-table thead th {
    border: none;
    color: #6b7280;
    font-size: 14px;
    text-transform: uppercase;
}

.admin-table tbody tr {
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    border-radius: 8px;
}

.admin-table tbody tr td {
    vertical-align: middle;
    padding: 14px;
    border-top: none;
}

.admin-table tbody tr:hover {
    transform: scale(1.01);
    transition: 0.2s ease;
}

/* Status Badge */
.status-badge {
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-badge.active {
    background: #dcfce7;
    color: #15803d;
}

.status-badge.blocked {
    background: #fee2e2;
    color: #b91c1c;
}

/* Buttons */
.admin-table .btn {
    margin-right: 5px;
    border-radius: 20px;
}

/* Modal */
.modal-content {
    border-radius: 14px;
}

.modal-header {
    background: #4f46e5;
    color: #fff;
    border-radius: 14px 14px 0 0;
}

.modal-header .btn-close {
    filter: invert(1);
}

.modal-body input {
    border-radius: 10px;
    padding: 10px;
}

.modal-footer .btn-success {
    border-radius: 20px;
    padding: 8px 25px;
}

</style>

<div class="container admin-management">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Admin Management</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                
                <a href="{{ route('admin.users.addForm')}}">+ Add Admin</a>
            </button>
        </div>

        <div class="card-body">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th width="200">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($admins as $admin)
                    <tr>
                        <td>{{ $admin->name }}</td>
                        <td>{{ $admin->email }}</td>
                        <td>
                            <span class="status-badge {{ $admin->status }}">
                                {{ ucfirst($admin->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.users.edit',$admin->id) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('admin.users.status',$admin->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-dark">
                                    {{ $admin->status == 'active' ? 'Block' : 'Unblock' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
