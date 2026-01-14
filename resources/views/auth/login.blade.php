<!DOCTYPE html>
<html class="h-100" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Metapos</title>
    <link href="{{asset('Admin/assets/css/style.css')}}" rel="stylesheet">
    
</head>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">               

                <div class="card-body pt-5">
                    <a class="" href="#"><h4>Metapos</h4></a>
                    <form class=" mt-5 mb-5 login-input" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-group">                
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror                            
                        </div>

                        <div class="form-group">                 
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        </div>

                        <button type="submit" class="btn login-form__btn submit w-100">{{ __('Login') }}</button>
                    </form>
                    <div class="text-center mt-3">
                    <p>New user?
                        <a href="{{ route('register') }}">Register here</a>
                    </p>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
</html>
