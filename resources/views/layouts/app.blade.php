<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins';
            background: #FFF7FB;
        }

        .content {
            margin-left: 270px;
            padding: 40px;
        }
    </style>
</head>
<body>

@include('user.partials.sidebar')

<div class="content">
    @yield('content')
</div>

</body>
</html>