<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>one-timePassword</title>

</head>
<body>



<form action="/check-code/{{$id}}" method="post">
    <h1>{{session('check-code')}}</h1>
    @CSRF
    <label for="code">کد</label>
    <input type="text"  name="code" id="code" >
    <button type="submit">ورود</button>

</form>
</body>
</html>
