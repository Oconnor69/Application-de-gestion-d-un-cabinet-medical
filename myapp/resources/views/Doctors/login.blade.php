<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Reservation - Sign In</title>
    <!-- CSS -->
    <link href="{{ asset('import/assets/css/DoctorArea/doctor-area-sign-in.css') }}" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        h3 {
            font-weight: bold;
            color: #0A758A;
        }
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }
        .container {
            max-width: 1000px;
        }
        .logo h3 {
            font-weight: bold;
            color: #0A758A;
        }
        .form-container, #right-content {
            background-color: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 97%;
        }
        .input-with-icon {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .input-with-icon input {
            padding-left: 2.5rem;
            border-radius: 50px;
            border: 1px solid #ced4da;
        }
        .input-with-icon svg {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            fill: #0A758A;
        }
        .form-check-label {
            margin-left: 1.5rem;
        }
        .btn-custom {
            width: 150px;
            height: 40px;
            border: none;
            border-radius: 50px;
            background: #0A758A;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            margin-top: 1rem;
            transition: background-color 0.3s ease;
        }
        .btn-custom:hover {
            background: #064d61;
        }
        #right-content h3 {
            color: white;
            font-size: 1.75rem;
        }
        #right-content p {
            color: black;
            margin-bottom: 1rem;
        }
        #right-content .btn-s {
            background: #0A758A;
            color: #fff;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            transition: background-color 0.3s ease;
        }
        #right-content .btn-s:hover {
            background: #064d61;
        }
        #img-doctors {
            border-radius: 10px;
            margin-top: 2rem;
        }
        .row-equal {
            display: flex;
            flex-wrap: wrap;
        }
        .row-equal > [class*='col-'] {
            display: flex;
            flex-direction: column;
        }
        .form-container form {
            flex-grow: 1;
        }
        .form-container .form-title {
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <a href="/" class="bg-dark text-white rounded p-2" style="text-decoration: none;">Home</a>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-container">
                    <div class="form-title">
                        <h3>Doctor Reservation</h3>
                    </div>
                    <form class="form-horizontal" method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="input-with-icon">
                            <input required type="email" name="email" class="form-control" placeholder="Email Address*" value="{{ old('email') }}">
                        </div>
                        <div class="input-with-icon">
                            <input required type="password" name="password" class="form-control" placeholder="Password*">
                        </div>
                        <div class="form-group form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Se souvenir de moi</label>
                        </div>
                        <button type="submit" class="btn btn-custom">Sign in</button>
                    </form>
                </div>
            </div>
            <div class="col-md-6" id="right-content">
                
                <div>
                    <div class="icon">
     
    </div>
                    <img src="{{ asset('import/assets/img/login-doctors/doctors2.jpg') }}" alt="Doctors" class="img-fluid" id="img-doctors">
                </div>
                   
                   <br>
                    <a href="{{ route('register.show') }}"><button class="btn-s">Sign up</button></a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if ($errors->any())
    <script>
        let errorMessage = "";
        @foreach($errors->all() as $error)
            errorMessage += "- {{ $error }}<br>";
        @endforeach
        Swal.fire({
            icon: 'error',
            title: 'Tu dois vérifier les valeurs des champs...',
            html: errorMessage,
            confirmButtonColor: '#0A758A'
        });
    </script>
    @endif
    @if (Session::has('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Inscription réussie',
            text: '{{ Session::get('success') }}',
            confirmButtonColor: '#0A758A'
        });
    </script>
    @endif
    @if (Session::has('logout_success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'À bientôt',
            text: '{{ Session::get('logout_success') }}',
            confirmButtonColor: '#0A758A'
        });
    </script>
    @endif
</body>
</html>
