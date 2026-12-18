<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<div>
    <h1>Bonjour {{$contact->name}}</h1>
    <span>Voici votre lien d'invitation pour le jiri de {{$jiri->name_project}}</span>
    <a class="bg-[#385A87] p-4 text-white rounded-[8px] cursor-pointer hover:bg-white
        hover:text-[#385A87] hover:border-1 hover:border-[#385A87]"
       href="{{ route('jiri-evaluator', ['token' => $token])}}">
        Accéder au jiri
    </a>
</div>
</body>
</html>
