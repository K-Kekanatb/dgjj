<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PoziFynda — Sign Up</title>
  <link rel="stylesheet" href="<?php echo e(asset('assets/styles.css')); ?>" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body data-page="auth">
<header class="topbar">
  <div class="brand">
    <div class="logo"><i class="fa-solid fa-location-dot"></i></div>
    <div>
      <div class="name">PoziFynda</div>
      <div class="tagline">Find student accommodation near your campus.</div>
    </div>
  </div>

  <nav class="tabs" aria-label="PoziFynda main tabs">
    <a class="tab" href="<?php echo e(route('home')); ?>"><i class="fa-solid fa-house"></i> Home</a>
    <a class="tab" href="<?php echo e(route('find')); ?>"><i class="fa-solid fa-compass"></i> Find</a>
    <a class="tab" href="<?php echo e(route('owner')); ?>"><i class="fa-solid fa-house-circle-check"></i> Owner</a>
    <a class="tab" href="<?php echo e(route('admin')); ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
    <a class="tab" href="<?php echo e(route('login.page')); ?>"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
    <a class="tab active" href="<?php echo e(route('signup.page')); ?>"><i class="fa-solid fa-user-plus"></i> Sign up</a>
  </nav>
</header>

<main class="shell">
  <div class="panel-head">
    <div>
      <h1>Create an account</h1>
      <p class="muted">Join PoziFynda to find or list student accommodation.</p>
    </div>
  </div>

  <section class="card">
    <h2>Register</h2>

    <div class="form">
      <div class="row">
        <label>Full name</label>
        <input id="signupName" autocomplete="name" />
      </div>

      <div class="row">
        <label>Email address</label>
        <input id="signupEmail" type="email" autocomplete="email" />
      </div>

      <div class="row">
        <label>Password</label>
        <input id="signupPass" type="password"  autocomplete="new-password" />
      </div>

      <div class="inline">
        <button class="btn" id="signupBtn" type="button">
          <i class="fa-solid fa-user-plus"></i> Create account
        </button>
        <button class="btn ghost" id="fillSignupDemo" type="button">
          <i class="fa-solid fa-wand-magic-sparkles"></i> Quick fill
        </button>
      </div>

      <div class="muted small" style="margin-top:10px">
        Already have an account?
        <a href="<?php echo e(route('login.page')); ?>"><b>Login</b></a>
      </div>

      <div class="alert" id="authAlert" style="display:none;"></div>
    </div>
  </section>
</main>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\Users\khuts\OneDrive\Desktop\PoziFynda\resources\views/pozifynda/signup.blade.php ENDPATH**/ ?>