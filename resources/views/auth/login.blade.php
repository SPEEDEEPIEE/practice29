<form method="POST" action="/login">
    @csrf
    <input name="email" placeholder="Email">
    <input name="password" type="password" placeholder="Пароль">
    <button>Войти</button>
</form>