<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Inicio</title>

    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#4f46e5">

    <style>
        *{
            padding: 0;
            margin: 0;
        }

        body{
            background: black;
            color: white;
        }

        #header{
            display: flex;
            flex-direction: column;

            align-items: center;
            justify-content: center;

            padding-top: 10px;
        }
    </style>
</head>
<body>
    <header id="header">
        <h1>Bienvenido a mi web</h1>
    </header>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('Service Worker registrado con éxito', reg))
                    .catch(err => console.error('Error al registrar el Service Worker', err));
            });
        }
    </script>
</body>
</html>