<!doctype html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'نظام الانتخابات') }}</title>

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.19.1/css/mdb.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    *, *::before, *::after { box-sizing: border-box; }

    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Cairo', sans-serif;
      background: linear-gradient(160deg, #e8f0fe 0%, #f0f4ff 50%, #e4eef9 100%);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
    }

    /* ── Card ── */
    .voter-card {
      width: 100%;
      max-width: 460px;
      border-radius: 1.25rem;
      overflow: hidden;
      box-shadow: 0 8px 40px rgba(13, 110, 253, 0.10), 0 1px 6px rgba(0,0,0,0.06);
      border: 1px solid #dce8ff;
      background: #fff;
    }

    /* ── Header ── */
    .voter-header {
      background: linear-gradient(160deg, #f0f6ff 0%, #ddeaff 100%);
      border-bottom: 1px solid #c9dcff;
      padding: 2.25rem 2rem 1.75rem;
      text-align: center;
      color: #1a3a6b;
    }

    .voter-header .logo-ring {
      width: 130px;
      height: 130px;
      border-radius: 50%;
      border: 4px solid #c2d9ff;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.25rem;
      overflow: hidden;
      box-shadow: 0 6px 24px rgba(13, 110, 253, 0.18);
    }

    .voter-header .logo-ring img {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      object-fit: cover;
    }

    .voter-header h3 {
      font-size: 1.5rem;
      font-weight: 800;
      margin: 0 0 0.3rem;
      color: #1a3a6b;
      letter-spacing: 0.3px;
    }

    .voter-header p {
      font-size: 0.88rem;
      color: #5a7aaa;
      margin: 0;
    }

    /* ── Body ── */
    .voter-body {
      padding: 2rem 2.25rem 1.75rem;
    }

    /* Alerts */
    .voter-body .alert {
      border-radius: 0.6rem;
      font-size: 0.92rem;
      padding: 0.75rem 1rem;
      margin-bottom: 1.5rem;
      text-align: center;
    }

    /* Input */
    .voter-field-wrap {
      margin-bottom: 1.5rem;
    }

    .voter-field-wrap label {
      display: block;
      font-size: 0.8rem;
      font-weight: 700;
      color: #3a5a90;
      margin-bottom: 0.45rem;
      letter-spacing: 0.4px;
    }

    .voter-field-inner {
      position: relative;
    }

    .voter-field-inner .field-icon {
      position: absolute;
      right: 0.9rem;
      top: 50%;
      transform: translateY(-50%);
      color: #adb5bd;
      font-size: 1rem;
      pointer-events: none;
      transition: color 0.2s;
    }

    .voter-field-inner input {
      width: 100%;
      height: 50px;
      padding: 0 2.8rem 0 1rem;
      border-radius: 0.65rem;
      border: 1.5px solid #dee2e6;
      font-size: 1.1rem;
      font-family: 'Cairo', sans-serif;
      font-weight: 600;
      text-align: center;
      letter-spacing: 2px;
      transition: border-color 0.2s, box-shadow 0.2s;
      background: #f8f9ff;
    }

    .voter-field-inner input::placeholder {
      font-size: 0.92rem;
      letter-spacing: 0.5px;
      color: #ced4da;
      font-weight: 400;
    }

    .voter-field-inner input:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.13);
      outline: none;
      background: #fff;
    }

    .voter-field-inner input:focus ~ .field-icon {
      color: #0d6efd;
    }

    /* Button */
    .btn-voter {
      width: 100%;
      height: 50px;
      border-radius: 0.65rem;
      font-size: 1.05rem;
      font-weight: 700;
      font-family: 'Cairo', sans-serif;
      letter-spacing: 0.5px;
      background: #0d6efd;
      border: none;
      color: #fff;
      transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
      box-shadow: 0 4px 14px rgba(13, 110, 253, 0.25);
      cursor: pointer;
    }

    .btn-voter:hover {
      background: #0b5ed7;
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(13, 110, 253, 0.32);
      color: #fff;
    }

    .btn-voter:active {
      transform: translateY(0);
    }

    /* ── Footer ── */
    .voter-footer {
      background: #f8f9fa;
      border-top: 1px solid #f0f0f0;
      padding: 0.85rem 1.5rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 0.4rem;
    }

    .voter-footer .copyright {
      font-size: 0.78rem;
      color: #adb5bd;
    }

    .voter-footer .enc-badge {
      display: flex;
      align-items: center;
      gap: 0.35rem;
      font-size: 0.78rem;
      font-weight: 600;
      color: #28a745;
    }

    .voter-footer .enc-badge i {
      font-size: 0.85rem;
    }

    /* ── Subtle dot grid ── */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        radial-gradient(circle, rgba(13,110,253,0.07) 1px, transparent 1px);
      background-size: 32px 32px;
      pointer-events: none;
      z-index: 0;
    }

    .voter-card { position: relative; z-index: 1; }
  </style>
</head>

<body>

  <div class="voter-card">

    <!-- Header -->
    <div class="voter-header">
      <div class="logo-ring">
        <img src="{{ URL('images/logo.jpg') }}" alt="شعار">
      </div>
      <h3>{{ config('app.name', 'نظام الانتخابات') }}</h3>
      <p>أدخل رقم المقترع للمتابعة</p>
    </div>

    <!-- Body -->
    <div class="voter-body">

      @if (Session::has('success'))
        <div class="alert alert-success">
          <i class="fas fa-check-circle me-1"></i> {{ Session::get('success') }}
        </div>
      @endif

      @if (Session::has('fail'))
        <div class="alert alert-danger">
          <i class="fas fa-exclamation-circle me-1"></i> {{ Session::get('fail') }}
        </div>
      @endif

      <form method="post" action="/home" id="login_form">
        @csrf

        <div class="voter-field-wrap">
          <label for="User_Code">رقم المقترع</label>
          <div class="voter-field-inner">
            <input
              type="text"
              id="User_Code"
              name="user_code"
              value=""
              placeholder="أدخل رقمك هنا"
              dir="rtl"
              autofocus
              autocomplete="off"
              required
              oninvalid="this.setCustomValidity('يرجى إدخال رقم المقترع')"
              oninput="this.setCustomValidity('')"
            >
            <i class="fas fa-id-card field-icon"></i>
          </div>
        </div>

        <button type="submit" class="btn-voter">
          <i class="fas fa-sign-in-alt"></i>&nbsp; تسجيل الدخول
        </button>

      </form>
    </div>

    <!-- Footer -->
    <div class="voter-footer">
      <span class="copyright" id="copyright"></span>
      <span class="enc-badge">
        <i class="fas fa-lock"></i> تشفير كامل
      </span>
    </div>

  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.19.1/js/mdb.min.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var currentYear = new Date().getFullYear();
      document.getElementById('copyright').innerHTML = '&copy; ' + currentYear + ' ACI';
    });
  </script>

</body>
</html>
