<h2>Ajouter un utilisateur</h2>
@if($errors->any()) <p style="color:red">{{ $errors->first() }}</p> @endif
<form action="{{ route('users.store') }}" method="POST">
    @csrf
    <input type="text" name="login" placeholder="Login"><br>
    <input type="email" name="email" placeholder="Email"><br>
    <input type="text" name="phone_number" placeholder="Téléphone"><br>
    <input type="password" name="password" placeholder="Mot de passe"><br>
    <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe"><br>
    <button type="submit">Ajouter</button>
</form>
<a href="{{ route('users.index') }}">Retour à la liste</a>
