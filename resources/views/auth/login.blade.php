<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>{{ website_setting()->title }}</title>

<!-- Google font -->
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">

<!-- icons -->
<link href="{{url('')}}/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{url('')}}/assets/bundles/iconic/css/material-design-iconic-font.min.css">

<!-- bootstrap -->
<link href="{{url('')}}/assets/bundles/bootstrap/css/bootstrap.min.css" rel="stylesheet">

<!-- style -->
<link rel="stylesheet" href="{{url('')}}/assets/css/extra_pages.css">

<!-- favicon -->
<link rel="shortcut icon" href="{{url('')}}/assets/img/favicon.ico"/>
</head>

<body>

<div class="limiter">
<div class="container-login100 page-background">

<div class="wrap-login100">

<form method="POST" action="{{ route('login') }}" class="login100-form validate-form">
@csrf

<!-- Hospital Logo -->
<div class="text-center mb-3">
<div class="text-center mb-3">
    <img src="{{ asset('assets/img/united-logo.png') }}" 
         alt="United Medicity Logo"
         style="height:80px;width:auto;">
</div>
<!-- Title -->
<span class="login100-form-title p-b-34 p-t-10">
LOG IN
</span>

<x-auth-session-status class="mb-4" :status="session('status')" style="color:red;" />
<x-auth-validation-errors class="mb-4" :errors="$errors" />

<!-- Username -->
<div class="wrap-input100 validate-input" data-validate="Enter username">
<x-input id="txtUserName" class="input100" type="text" name="email"
placeholder="User Name" :value="old('email')" required autofocus />
<span class="focus-input100" data-placeholder="&#xf207;"></span>
</div>

<!-- Password -->
<div class="wrap-input100 validate-input" data-validate="Enter password">
<x-input id="txtPassword" class="input100" type="password" name="password"
placeholder="Password" required autocomplete="current-password" />
<span class="focus-input100" data-placeholder="&#xf191;"></span>
</div>

<!-- Login Button -->
<div class="container-login100-form-btn">
<button class="login100-form-btn">
Login
</button>
</div>

<!-- Footer -->
<div class="text-center mt-3" style="color:white;font-size:13px;">
Hospital Information System (HIS)
</div>

</form>

</div>
</div>
</div>

<!-- JS -->
<script src="{{url('')}}/assets/bundles/jquery/jquery.min.js"></script>
<script src="{{url('')}}/assets/bundles/bootstrap/js/bootstrap.min.js"></script>
<script src="{{url('')}}/assets/data/login-data.js"></script>

</body>
</html>