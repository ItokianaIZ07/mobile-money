<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login — MoneyLink</title>
  <meta name="viewport" content="width=1440">
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>

<body>
  <div class="toast-stack" id="toast-stack"></div>

  <div class="login-wrap">
    <div class="login-card">
      <div class="login-logo">ML</div>
      <div class="login-title">Welcome to MoneyLink</div>
      <div class="login-sub">Sign in with your registered phone number</div>
      <div class="field">
        <label class="field-label">Phone number</label>
        <div class="input-prefix-wrap">
          <span class="prefix-slug">+261</span>
          <input id="numero" class="input" placeholder="31 12 345 67" value="310000001">
        </div>

        <span class="field-hint">Use the number linked to your mobile money account. <a class="client-nav-links" style="color:blue; text-decoration: underline;" href="/operator/prefixes">Se connecter en tant qu'opérateur</a> </span>

        <div id="numero-error" class="field-error"></div>
      </div>

      <button id="log-btn" class="btn btn-primary btn-block btn-lg">
        Continue
      </button>
    </div>
  </div>

  <script src="/assets/js/client/login.js"></script>
</body>

</html>