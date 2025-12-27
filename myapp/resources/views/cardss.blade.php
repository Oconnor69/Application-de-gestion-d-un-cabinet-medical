<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY CARDS</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        #doc {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-10px);
        }
        .card .img {
            margin-top: -40px;
        }
        .card .btn {
            margin-top: 10px;
        }
        .btn-outline-dark {
            color: #343a40;
            border-color: #343a40;
        }
        .btn-outline-dark:hover {
            background-color: #343a40;
            color: #fff;
        }
        .stars {
            color: #ffd700;
        }
        #BUTTONBOOK {
            background-color: #007bff;
            color: white;
        }
        #BUTTONBOOK:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body oncontextmenu="return false" class="snippet-body">
    <div class="container mt-5 mb-5">
        <div class="d-flex justify-content-between mb-3">
            <span id="doc">Doctors</span>
        </div>
        <div class="row g-3">
            @foreach($doctordepart as $doc)
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <div class="img mb-3">
                            <img class="img-fluid rounded-circle border border-secondary" src="{{ asset($doc->profileimage) }}" alt="Profile Image" width="100" height="100"/>
                        </div>
                        <h5 class="mb-1">{{ $doc->nom }} {{ $doc->prenom }}</h5>
                        <h6 class="text-muted"><small>{{ $doc->adresse }}</small></h6>
                        <div class="d-grid gap-2 d-md-block">
                            <button type="button" class="btn btn-outline-dark btn-sm" id="follow">+ Twitter</button>
                            <a class="btn btn-outline-dark btn-sm" id="profile" href="{{ route('show_dr', $doc->id) }}">Voir profil</a>
                        </div>
                        <div class="d-flex justify-content-center mt-3 mb-2">
                            <ul class="list-unstyled d-flex mb-0 stars">
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                            </ul>
                        </div>
                        <a href="{{ route('show_contact_page', $doc->id) }}" class="btn btn-block" id="BUTTONBOOK">
                            <i class="far fa-clock me-2"></i> Réserver maintenant
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.min.js"></script>
</body>
</html>
