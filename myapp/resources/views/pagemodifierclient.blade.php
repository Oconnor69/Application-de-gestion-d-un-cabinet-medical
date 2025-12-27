<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css">
    <style>
        body {
  background: #87a8ae;
}

.form-control:focus {
  box-shadow: none;
  border-color: #BA68C8;
}

.profile-button {
  background: #87a8ae;
  color: black;
  box-shadow: none;
  border: none;
  color:black;
    font-size: 15px;
    font-weight: bold;
   
}

.profile-button:hover {
  background:black;
}

.profile-button:focus {
  background: black;
  box-shadow: none;
}

.profile-button:active {
  background: black;
  box-shadow: none;
}

.back:hover {
  color:white;
 
  cursor: pointer;
}
#btne{
 
  margin-left:270px ;
  color:black;
    font-size: 15px;
    font-weight: bold;
}
#all{
 
  color:black;
    font-size: 15px;
    font-weight: bold;
}
#cart{
  padding-left:50px ;
}
#btne{
    color: #87a8ae;
    background-color: transparent;
    border: none;
    padding: 0;
    font: inherit;
    cursor: pointer;
    outline: inherit;
    text-decoration: none;
        }

#btne:hover,
#btne:focus {
  color:black;
  text-decoration: none;
        }
    </style>
</head>
<body>
  <form   action="{{route('editclient.update',$client->id)}}" method="get"  >
  @method('patch')
  @csrf
  <input type="hidden" name="_method" value="PATCH">
 
<div class="container rounded bg-white mt-5" id="all">
        <div class="row">
            <div class="col-md-4 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5"><img src="https://img.icons8.com/bubbles/100/000000/user.png" class="img-radius" alt="User-Profile-Image"><span class="font-weight-bold">{{$client->nom}} {{$client->prenom}}</span></div>
            </div>
            <div class="col-md-8" id="cart">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex flex-row align-items-center back"><i class="fa fa-long-arrow-left mr-1 mb-1"></i>
                        <button type="submit" class="btn btn-primary profile-button" id="btne"  ></button>
                        </div>
                       
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6"><input type="text" class="form-control" name="nom" value="{{$client->nom}}" ></div>
                        <div class="col-md-6"><input type="text" class="form-control" value="{{$client->prenom}}" name="prenom" ></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6"><input type="text" class="form-control" name="email" value="{{$client->email}}" ></div>
                        <div class="col-md-6"><input type="text" class="form-control" value="{{$client->telephone}} " name="telephone" ></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6"><input type="text" class="form-control" name="adresse" value="{{$client->adresse}}" ></div>
                        <div class="col-md-6"><input type="text" class="form-control" value="{{$client->age}} " name="age" ></div>
                    </div><br/>
                    <div class="col-md-6 mx-auto">
                        <input type="text" class="form-control" name="password" value="{{$client->password}}" >
                    </div>
                    <div align="center" class="mt-5 text-right"><button class="btn btn-primary profile-button" type="submit">Sauvegarder Profile</button></div>
                </div>
            </div>
        </div>
    </div>
</form>
<script  src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js">
        function enableField(inputField) {
            inputField.disabled = !inputField.disabled;
        }
    </script>
</body>
</html>