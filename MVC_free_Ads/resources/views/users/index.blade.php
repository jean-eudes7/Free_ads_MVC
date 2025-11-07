<h2>Liste des utilisateurs</h2>
@if(session('success')) <p style="color:green">{{ session('success') }}</p> @endif
<a href="{{ route('users.create') }}">Ajouter un utilisateur</a>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Login</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Actions</th>
    </tr>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->login }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->phone_number }}</td>
        <td>
            <a href="{{ route('users.edit', $user->id) }}">Modifier</a>
            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
