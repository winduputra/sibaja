@extends('layouts.app')
@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <h3 style="font-size:1.1rem;font-weight:700">Daftar User</h3>
    <button class="btn btn-primary" onclick="document.getElementById('createModal').classList.add('active')">
        <i class="fas fa-plus"></i> Tambah User
    </button>
</div>

<div class="data-card">
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($users as $i => $user)
                <tr>
                    <td>{{ $users->firstItem()+$i }}</td>
                    <td style="font-weight:600">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge-role {{ $user->role=='admin'?'badge-admin':'badge-user' }}">{{ $user->role }}</span></td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="btn-group">
                            <button class="btn btn-outline btn-sm" onclick="editUser({{ json_encode($user) }})"><i class="fas fa-edit"></i></button>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links('partials.pagination') }}
</div>

<!-- Create Modal -->
<div class="modal-backdrop" id="createModal">
    <div class="modal">
        <h3><i class="fas fa-user-plus" style="color:#00d4ff"></i> Tambah User Baru</h3>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-group"><label class="form-label">Nama</label><input type="text" name="name" class="form-input" required></div>
            <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-input" required></div>
            <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-input" required minlength="6"></div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" class="form-input"><option value="user">User</option><option value="admin">Admin</option></select>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px">
                <button type="button" class="btn btn-outline" onclick="this.closest('.modal-backdrop').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-backdrop" id="editModal">
    <div class="modal">
        <h3><i class="fas fa-user-edit" style="color:#00d4ff"></i> Edit User</h3>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="form-group"><label class="form-label">Nama</label><input type="text" name="name" id="editName" class="form-input" required></div>
            <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" id="editEmail" class="form-input" required></div>
            <div class="form-group"><label class="form-label">Password (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-input" minlength="6"></div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" id="editRole" class="form-input"><option value="user">User</option><option value="admin">Admin</option></select>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px">
                <button type="button" class="btn btn-outline" onclick="this.closest('.modal-backdrop').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function editUser(user) {
    document.getElementById('editForm').action = '/admin/users/' + user.id;
    document.getElementById('editName').value = user.name;
    document.getElementById('editEmail').value = user.email;
    document.getElementById('editRole').value = user.role;
    document.getElementById('editModal').classList.add('active');
}
</script>
@endsection
