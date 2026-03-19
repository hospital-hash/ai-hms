<!DOCTYPE html>
<html>
<head id="Head1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> {{website_setting()->title}}</title>
    <link href="{{url('assets/login')}}/StyleSheet.css" type="text/css" rel="stylesheet" />
    <link href="{{url('assets/login')}}/logindefault.css" rel="stylesheet" />
    <link id="Link1" rel="shortcut icon" href="{{url('login')}}/images/favicon.png" type="image/x-icon" />
</head>
<body>
         <div class="header-login">
            <div style="width: 100%;">
                <div class="logo-sec">
                    <img src="{{url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png" alt="Med Corp Hospital" style="height: 70px; width: auto; margin-top: 5px;">
                </div>
            </div>
        </div>
        <div class="inset">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <h1 class="login-title">Secure Login</h1>
                <div style="padding: 20px;">
                    <x-auth-session-status class="mb-4" :status="session('status')" />
                    <x-auth-validation-errors class="mb-4" :errors="$errors" />
                    <div class="user" id="user">
                        <x-input id="txtUserName" class="form-control"  type="text" name="email" placeholder="User Name" :value="old('email')" required autofocus />
                        <!--<input name="txtUserName" type="text" id="txtUserName" class="form-control" placeholder="User Name" />-->
                    </div>
                    <div class="pass">
                        <!--<input name="txtPassword" type="password" id="txtPassword" class="form-control" placeholder="Password" />-->
                        <x-input id="txtPassword" class="form-control" type="password" name="password" placeholder="Password" required autocomplete="current-password" />
                    </div>
                    <div>
                        <input type="submit" name="login" value="Login" id="login" class="button" />
                    </div>
                    <br />
                    <p class="copyright">Copyright &copy; The Hospicare - India. All Rights Reserved</p>
                </div>
            </form>
        </div>
</body>

</html>
