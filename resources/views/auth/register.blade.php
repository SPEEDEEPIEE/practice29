<form method="POST" action="/register">
    @csrf
    <input name="name" placeholder="Имя">
    <input name="email" placeholder="Email">
    <input name="password" type="password">
    <button>Регистрация</button>
</form>