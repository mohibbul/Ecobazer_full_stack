<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        #error{
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        #error img{
            width: 400px;
            max-width: 100%;

        }
    </style>
</head>
<body>
    <section id='error'>
        <img src="{{ asset('error_404.gif') }}" alt="">
    </section>
</body>
</html>
