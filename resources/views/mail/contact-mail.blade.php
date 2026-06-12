<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Grazie per averci contattato</title>
</head>
<body>
    <h1>Grazie per averci contattato, {{ $userData['name'] }}!</h1>
    <h2>Verrai ricontattato al più presto dal nostro team.</h2>
    <h3>Riepilogo del tuo messaggio:</h3>
    <p>{{ $userData['message'] }}</p>
</body>
</html>