<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Page</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('style/style.css') }}" rel="stylesheet">
</head>

<body>
    <header class=" text-center">
        <h2>My Application</h2>
    </header>
    <div class="card login-card">
        <div class="card-body">
            <h4 class="card-title text-center mb-4">Create</h4>
            <form action="{{ route('insertcontain') }}" method="post">@csrf
                <div class="mb-3"><label for="email" class="form-label">Email address</label><input type="email"
                        class="form-control" id="email" placeholder="Enter email" required></div>
                <div class="mb-3"><label for="password" class="form-label">Password</label><input type="password"
                        class="form-control" id="password" placeholder="Password" required></div>
                <div class="d-grid"><button type="submit" class="btn btn-primary">Login</button></div>
                <div class="text-center mt-3"><small>Don't have an account? <a href="#">Register here</a></small>
                </div>
            </form>
        </div>
    </div>
    <footer class="text-center">
        <p class="mb-0">&copy;
            2025 My Application. All rights reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
</body>

</html>