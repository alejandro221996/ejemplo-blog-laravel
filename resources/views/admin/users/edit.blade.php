@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Editar rol de usuario</h2>
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Rol</label>
            <select name="role" class="form-control" required>
                <option value="user" @if($user->role=='user') selected @endif>Usuario</option>
                <option value="admin" @if($user->role=='admin') selected @endif>Administrador</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
