<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function redirectToHello() {
            window.location.href = "/pages/hello";
        }
    </script>
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="display-4 text-center mb-5">Welcome!</h1>
        <div class="text-center">
            <p class="lead">Click the button below to proceed.</p>
            <button onclick="redirectToHello()" class="btn btn-primary">Go to Hello</button>
        </div>
    </div>
</body>
</html>