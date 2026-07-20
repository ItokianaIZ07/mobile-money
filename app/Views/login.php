<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>
    <div class="screen active" id="screen-login">
        <div class="login-wrapper">
            <div class="login-card">
                <div class="login-logo">
                    <div class="icon-wrap"><i class="ti ti-building-store" aria-hidden="true"></i></div>
                    <h2>SuperMarché</h2>
                    <p>Connectez-vous pour accéder à votre caisse</p>
                </div>

                <div class="alert alert-warning" id="login-error" style="display:none">
                    <i class="ti ti-alert-circle" aria-hidden="true"></i>
                    <span>Identifiant ou mot de passe incorrect.</span>
                </div>

                <div class="login-form">
                    <form action="/log" method="POST">
                        <div class="form-group">
                            <label for="login-user" class="required">Identifiant</label>
                            <input type="text" value="caissiere@supermarche.local" id="login-user" placeholder="Ex : marie.dupont" autocomplete="username">
                        </div>
                        <div class="form-group">
                            <label for="login-pass" class="required">Mot de passe</label>
                            <input type="password" value="12345678" id="login-pass" placeholder="••••••••" autocomplete="current-password">
                        </div>
                        <button class="btn btn-primary btn-full btn-lg" style="margin-top:20px" onclick="doLogin()">
                            <i class="ti ti-login" aria-hidden="true"></i> Se connecter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>