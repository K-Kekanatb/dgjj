<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PoziFynda — Sign Up</title>
  <link rel="stylesheet" href="<?php echo e(asset('assets/styles.css')); ?>" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    body {
      background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
      font-family: system-ui, -apple-system, sans-serif;
      padding: 20px;
    }

    .signup-container {
      background: white;
      border-radius: 16px;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
      padding: 48px;
      max-width: 520px;
      width: 100%;
    }

    .brand {
      text-align: center;
      margin-bottom: 32px;
    }

    .brand .logo {
      font-size: 48px;
      color: #d97706;
      margin-bottom: 12px;
    }

    .brand .name {
      font-size: 28px;
      font-weight: 700;
      color: #1f2937;
      margin-bottom: 4px;
    }

    .brand .tagline {
      color: #6b7280;
      font-size: 14px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #374151;
      font-size: 14px;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 12px 16px;
      border: 2px solid #e5e7eb;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color 0.2s;
      box-sizing: border-box;
      background: white;
    }

    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border-color: #d97706;
    }

    .btn-primary {
      width: 100%;
      padding: 14px 24px;
      background: #d97706;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
    }

    .btn-primary:hover {
      background: #b45309;
    }

    .btn-primary i {
      margin-right: 8px;
    }

    .divider {
      text-align: center;
      margin: 24px 0;
      color: #9ca3af;
      font-size: 14px;
    }

    .divider::before,
    .divider::after {
      content: '';
      display: inline-block;
      width: 30%;
      height: 1px;
      background: #e5e7eb;
      vertical-align: middle;
      margin: 0 10px;
    }

    .link-text {
      text-align: center;
      color: #6b7280;
      font-size: 14px;
    }

    .link-text a {
      color: #d97706;
      text-decoration: none;
      font-weight: 600;
    }

    .link-text a:hover {
      text-decoration: underline;
    }

    .alert {
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 16px;
      font-size: 14px;
      display: none;
    }

    .alert.error {
      background: #fef2f2;
      color: #dc2626;
      border: 1px solid #fecaca;
    }

    .alert.success {
      background: #f0fdf4;
      color: #16a34a;
      border: 1px solid #bbf7d0;
    }
  </style>
</head>
<body>
  <div class="signup-container">
    <div class="brand">
      <div class="logo"><i class="fa-solid fa-location-dot"></i></div>
      <div class="name">PoziFynda</div>
      <div class="tagline">Find student accommodation near your campus</div>
    </div>

    <div class="alert error" id="authAlert"></div>

    <form method="POST" action="<?php echo e(route('register.store')); ?>">
      <?php echo csrf_field(); ?>

      <div class="form-group">
        <label for="name">Full name</label>
        <input 
          id="name" 
          name="name" 
          type="text" 
          autocomplete="name" 
          required 
          placeholder="John Doe"
        />
      </div>

      <div class="form-group">
        <label for="email">Email address</label>
        <input 
          id="email" 
          name="email" 
          type="email" 
          autocomplete="email" 
          required 
          placeholder="you@example.com"
        />
      </div>

      <div class="form-group">
        <label for="role">I am a</label>
        <select id="role" name="role" required>
          <option value="">Select your role...</option>
          <option value="STUDENT">Student (looking for accommodation)</option>
          <option value="OWNER">Property Owner (listing property)</option>
          <option value="ADMIN">Administrator</option>
        </select>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input 
          id="password" 
          name="password" 
          type="password" 
          autocomplete="new-password" 
          required 
          placeholder="••••••••"
        />
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirm password</label>
        <input 
          id="password_confirmation" 
          name="password_confirmation" 
          type="password" 
          autocomplete="new-password" 
          required 
          placeholder="••••••••"
        />
      </div>

      <button type="submit" class="btn-primary">
        <i class="fa-solid fa-user-plus"></i> Create Account
      </button>
    </form>

    <div class="divider">or</div>

    <div class="link-text">
      Already have an account? 
      <a href="<?php echo e(route('login.page')); ?>">Sign in</a>
    </div>
  </div>

  <script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\dev\Pozi-Fyndar\resources\views/pozifynda/signup.blade.php ENDPATH**/ ?>