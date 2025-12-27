<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <title>Réserver un rendez-vous</title>
    <style>
        body {
            background-color: #f0f2f5;
            font-family: Arial, sans-serif;
        }
        .navbar {
            margin-bottom: 50px;
        }
        .form-container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        .form-title {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .form-label {
            color: #555;
        }
        .btn-custom {
            background-color: #28a745;
            color: white;
        }
        .header-image {
            width: 100%;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .text-success {
            color: #28a745 !important;
        }
        .custom-select {
            height: calc(2.25rem + 2px);
        }
        .btn-custom {
        background-color: rgb(0,139,139); /* Turquoise color */
         color: white;
        border: none;
}
.btn-custom:hover {
    background-color: #38bdb0; /* Slightly darker turquoise for hover */
}

    </style>
</head>
<body>
    <!-- Menu de navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">Ma Santé</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="http://127.0.0.1:8000/">Accueil <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about">Environ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#Départements">Départements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#doctors">Médecins</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <img src="https://www.departement18.fr/local/cache-gd2/3f/9bc82b43a6e22b4976ecafcf2bb40c.png?1711721014" alt="Image descriptive" class="header-image">
            <h3 class="form-title">Réserver un rendez-vous</h3>
            <h5 class="text-success">Dr. {{$doctor->nom}} {{$doctor->prenom}}</h5>
            <form action="{{ route('demande_reservation', $doctor->id) }}" method="POST" id="form">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="form6Example1" class="form-label">Nom</label>
                            <input type="text" id="form6Example1" class="form-control" name="nom" value="{{ old('nom') }}" />
                            @error('nom')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="form6Example2" class="form-label">Prénom</label>
                            <input type="text" id="form6Example2" class="form-control" name="prenom" value="{{ old('prenom') }}" />
                            @error('prenom')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="form6Example3" class="form-label">Adresse</label>
                    <input type="text" id="form6Example3" class="form-control" name="address" value="{{ old('address') }}" />
                    @error('address')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="form6Example4" class="form-label">Email</label>
                    <input type="email" id="form6Example4" class="form-control" name="email" value="{{ old('email') }}" />
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="form6Example5" class="form-label">Téléphone</label>
                    <input type="number" id="form6Example5" class="form-control" name="phone" value="{{ old('phone') }}" />
                    @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jour" class="form-label">Jour</label>
                            <select name="jour" id="jour" class="form-control custom-select">
                                @foreach($jours as $jourOption)
                                    <option value="/contact/{{$doctor->id}}/{{ $jourOption }}" {{ $jourselected == $jourOption ? 'selected' : '' }}>
                                        {{ $jourOption ?? 'non disponible'}}
                                    </option>
                                @endforeach
                            </select>
                            @error('jour')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="heure" class="form-label">Heure</label>
                            <select name="heure" id="heure" class="form-control custom-select">
                                @foreach((array)$timeIntervals ?? ['none'] as $timeInterval)
                                    <option value="{{ $timeInterval }}">{{ $timeInterval ?? 'non disponible' }}</option>
                                @endforeach
                            </select>
                            @error('heure')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-custom btn-lg btn-block">Réserver</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1CmrxMRARb6aLqgBO7yyAxTOQE2AKb9GfXnKx9lE6NEexsnKJ0P8E0dGfiXb3uZX" crossorigin="anonymous"></script>
</body>
</html>
