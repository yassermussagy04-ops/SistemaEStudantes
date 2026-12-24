<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin</title>


<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
 <div class="login-container">
    <h1>Login</h1>
    <p>Entre na sua conta</p>

    <div class="campoAp">
        <input type="email" id="email" placeholder=" " required>
        <label for="email">Email</label>
        <svg class="icone" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="14" rx="2"/>
            <path d="M3 7l9 6 9-6"/>
        </svg>
    </div>

    <div class="campoAp">
        <input type="password" id="senha" placeholder=" " required>
        <label for="senha">Senha</label>
        <svg class="icone" viewBox="0 0 24 24">
            <rect x="5" y="11" width="14" height="9" rx="2"/>
            <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
        </svg>
        <button type="button" class="ver-senha" onclick="alternarSenha()" aria-label="Mostrar senha">
            <svg viewBox="0 0 24 24">
                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        </button>
    </div>

    <button type="submit">Entrar</button>
</div>\

<script>
function alternarSenha() {
    const campo = document.getElementById('senha');
    campo.type = campo.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>