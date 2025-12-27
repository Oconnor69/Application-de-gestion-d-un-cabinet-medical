<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
            padding: 20px;
        }

        .container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h3 {
            color: #0A758A;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-container {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .label-input {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon svg {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            fill: #0A758A;
        }

        .form-control {
            padding-left: 40px;
            border-radius: 50px;
            border: 2px solid #0A758A;
            padding: 10px;
        }

        .form-control:focus {
            border-color: #0056b3;
            box-shadow: 0 0 5px rgba(0, 86, 179, 0.5);
        }

        #btn-responsive {
            width: 150px;
            height: 40px;
            border: none;
            border-radius: 50px;
            background: #0A758A;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-s {
            border-radius: 50px;
            background: #17a2b8;
            color: #fff;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

        .btn-s:hover {
            background: #138496;
        }

        .img-fluid {
            border-radius: 8px;
            margin-top: 20px;
        }

        textarea.form-control {
            border-radius: 50px;
            padding: 20px;
        }

        select.form-control {
            padding-left: 30px;
            border-radius: 50px;
            border: 2px solid #0A758A;
        }

        .center-content {
            text-align: center;
        }

        .row .form-group {
            margin-bottom: 0;
        }

        .row .form-group .form-control {
            border-radius: 50px;
            border: 2px solid #0A758A;
        }
    </style>
</head>

<body>

    <div class="container" id="main">
        <a href="/" class="bg-dark text-white rounded p-2 animated-link" style="text-decoration: none; position: relative; top: -1px; left: -12px;">Home</a>
        <div class="row">
            <div class="col-md-6 center-content">
                <div class="content">
                    <h3>Bienvenue sur notre plateforme</h3>
                    <p>Inscrivez-vous maintenant pour prendre rendez-vous avec nos médecins qualifiés.</p>
                    <a href="{{route('login.show')}}"><input type="button" value="Sign in" class="btn-s"></a>
                </div>
                <div>
                    <img src="{{ asset('import/assets/img/login-doctors/doctors.jpg')}}" alt="" class="img-fluid" id="img-doctors">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-container">
                    <form class="form-horizontal" method="post" action="{{route('register.post')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="label-input">Prénom</label>
                                <div class="input-with-icon">
                                    <input type="text" name="firstname" class="form-control" placeholder="Prénom*" value="{{old('firstname')}}">
                                </div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="label-input">Nom</label>
                                <div class="input-with-icon">
                                    <input type="text" name="lastname" class="form-control" placeholder="Nom*" value="{{old('lastname')}}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="label-input">Email</label>
                            <div class="input-with-icon">
                                <input type="email" name="email" class="form-control" placeholder="Email Adresse*" value="{{old('email')}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="label-input">Téléphone</label>
                            <div class="input-with-icon">
                                <input type="tel" name="phonenumber" class="form-control" placeholder="Téléphone*" value="{{old('phonenumber')}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="label-input">Ville</label>
                            <div class="input-with-icon">
                                <select name="city" id="departements" class="form-control">
                                    <option value="" disabled selected>Sélectionner une ville</option>
                                    @foreach($villes as $ville)
                                    <option value="{{$ville->id}}">{{$ville->libelle}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="label-input">Spécialité</label>
                            <div class="input-with-icon">
                                <select name="speciality" id="Specialities" class="form-control">
                                    <option value="" disabled selected>Sélectionner une Spécialité</option>
                                    @foreach($departements as $departement)
                                    <option value="{{$departement->id}}">{{$departement->libelle}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="label-input">Profile image</label>
                            <div class="input-with-icon">
                                <input name="profileimage" class="form-control" type="file">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="label-input">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Se décrire *"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="label-input">Mot de passe</label>
                            <div class="input-with-icon">
                                <input type="password" name="password" class="form-control" placeholder="Password*">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="label-input">Confirmer le mot de passe</label>
                            <div class="input-with-icon">
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password*">
                            </div>
                        </div>
                        <input id="btn-responsive" type="submit" value="Sign up" class="btn btn-success">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- errors -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    @if ($errors->any())
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let errorMessage = "";
        @foreach($errors -> all() as $error)
        errorMessage += "- {{ $error }}<br>";
        @endforeach

        Swal.fire({
            icon: 'error',
            title: 'Tu dois verifier les valeurs des champs...',
            html: errorMessage,
            confirmButtonColor: '#0A758A'
        });
    </script>
    @endif
    <!-- enderrors -->

</body>

</html>
