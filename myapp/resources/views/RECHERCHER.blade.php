<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .user-card-full {
            overflow: hidden;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 30px;
        }
        .user-profile {
            border-radius: 15px 0 0 15px;
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            color: white;
            padding: 30px;
        }
        .user-profile img {
            border-radius: 50%;
            width: 100px;
            margin-bottom: 20px;
        }
        .user-profile h6 a {
            color: white;
            text-decoration: none;
        }
        .user-profile h6 a:hover {
            text-decoration: underline;
        }
        .user-info {
            padding: 30px;
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
        .social-link a {
            font-size: 20px;
            margin-right: 10px;
            color: #555;
        }
        .social-link a:hover {
            color: #007bff;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card user-card-full">
                <div class="row g-0">
                    <div class="col-md-4 user-profile text-center">
                        <img src="https://img.icons8.com/bubbles/100/000000/user.png" alt="User-Profile-Image">
                        <h6 class="f-w-600"><a href="#">John Doe</a></h6>
                        <p>Web Designer</p>
                    </div>
                    <div class="col-md-8">
                        <div class="user-info">
                            <h5 class="card-title">Rechercher</h5>
                            <form method="post" action="{{ route('rd') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="departements" class="form-label">Département</label>
                                    <select name="departements" id="departements" class="form-select">
                                        <option value="" disabled selected>Select a department</option>
                                        @foreach($deparetements as $deparetement)
                                            <option value="{{ $deparetement->id }}">{{ $deparetement->libelle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="city" class="form-label">City</label>
                                    <select name="city" id="city" class="form-select">
                                        <option value="" disabled selected>Select a city</option>
                                        @foreach($villes as $ville)
                                            <option value="{{ $ville->id }}">{{ $ville->libelle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-custom">Rechercher</button>
                            </form>
                            <ul class="social-link list-unstyled mt-4">
                                <li><a href="#" title="Facebook"><i class="fab fa-facebook"></i></a></li>
                                <li><a href="#" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#" title="Instagram"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>
