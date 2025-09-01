<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-5 mt-5">
                <div class="card">
                    <div class="card-header">
                        <h3>Login</h3>                    
                    </div>
                    <div class="card-body">
                        <form action=" {{ route('login') }} " method="POST">
                            @csrf
                        <div class="mb-3">
                            <label for="useremail" class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" id="useremail">
                        </div>
                        <div class="mb-3">
                            <label for="userpassword" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="userpassword">
                        </div>
                        <button type="submit" class="btn btn-primary">Login</button>
                        <a href="/" class="btn btn-secondary">Back</a>
                        </form>
                    </div>
                    @if ($errors->any())
                    <div class="card-footer text-body-secondary">
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li> {{ $error }} </li>                                    
                                @endforeach
                            </ul>
                        </div>
                    </div>                        
                    @endif
                </div>
            </div>
        </div>
    </div>

</body>
</html>
