<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-5 text-center">

        <h1 class="mb-3">Welcome 👋</h1>
        <p class="text-muted mb-4">
            Laravel User Form Demo Project
        </p>

        <!-- Buttons -->
        <div class="d-grid gap-3 col-6 mx-auto">

            <!-- User Form -->
            <a href="/user-form" class="btn btn-primary btn-lg">
                User Form
            </a>

            <!-- Show Form Data -->
            <a href="/user-data" class="btn btn-success btn-lg">
                Form Data
            </a>

        </div>

        <hr class="my-4">

        <!-- URL Info -->
        <div class="text-start">
            <p><strong>Home URL:</strong> http://127.0.0.1:8000/</p>
            <p><strong>User Form URL:</strong> http://127.0.0.1:8000/user-form</p>
            <p><strong>Show Data URL:</strong> http://127.0.0.1:8000/show-user-data</p>
        </div>

    </div>
</div>

</body>
</html>
