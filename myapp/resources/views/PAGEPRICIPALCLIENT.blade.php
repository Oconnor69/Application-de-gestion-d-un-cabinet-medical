<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de recherche</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-title {
            text-align: center;
            color: #343a40;
        }
        .form-label {
            color: #495057;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .carousel-item img {
            width: 200px;
            height: 300px;
            object-fit: cover;
        }
        .form-container {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-image {
            display: block;
            margin: 0 auto 20px;
            max-width: 100%;
            height: 300px;
        }
    </style>
</head>
<body>

<div class="container mt-4 form-container">
    <form method="post" action="{{ route('rd') }}" id="searchForm" class="search-form">
        @csrf
        <h1 class="form-title mb-4" id="RR">CHERCHER DOCTORE</h1>
        <img src="recherc.jpg" alt="Image descriptive" class="form-image">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="departements" class="form-label">Département :</label>
                    <select name="departements" id="departements" class="form-select">
                        <option value="" disabled selected>Sélectionnez un département</option>
                        @foreach($deparetements as $departement)
                            <option value="{{ $departement->id }}">{{ $departement->libelle }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="city" class="form-label">Ville :</label>
                    <select name="city" id="city" class="form-select">
                        <option value="" disabled selected>Sélectionnez une ville</option>
                        @foreach($villes as $ville)
                            <option value="{{ $ville->id }}">{{ $ville->libelle }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha384-5V5E4rjHvoU3jRq4o8Qjg4M5jdKoZE+F0qP947FPi81wlRb3lAYL/7AQVzE+KLZO" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js" integrity="sha384-ByZ5/vhQIJa4I1oXwa2zgE2t6KrjQfcfsUJFzHYFMDIaXHYd"></script>
<script src="https://stackpath.bootstrap.com/bootstrap/5.0.0-alpha1/js/bootstrap.min.js"></script>

</body>
</html>
