<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 align="center">login</h1>
    <form  align="center" action="{{route('afficherclien')}}" method="get">
      email :<input type="text" name="email"><br/><br/>
      password :<input type="text" name="password"><br/><br/>
      <input type="submit" value="login">
</form>
</body>
</html>