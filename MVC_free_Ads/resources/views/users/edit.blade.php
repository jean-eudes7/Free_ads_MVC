<h2>Modifier utilisateur</h2>
@if($errors->any()) <p style="color:red">{{ $errors->first() }}</p> @endif
<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="login" value="{{ $user->login }}" placeholder="Login"><br>
    <input type="email" name="email" value="{{ $user->email }}" placeholder="Email"><br>
    <input type="text" name="phone_number" value="{{ $user->phone_number }}" placeholder="Téléphone"><br>
    <button type="submit">Mettre à jour</button>
</form>
<a href="{{ route('users.index') }}">Retour à la liste</a>
