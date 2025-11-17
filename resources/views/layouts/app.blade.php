<!DOCTYPE html>
<html>
<head>
    <title>Exam Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
  <a class="navbar-brand" href="/">Exam Portal</a>

  <ul class="navbar-nav ms-auto">
    @auth
        @if(auth()->user()->role == 'admin')
            <li class="nav-item"><a href="/admin/forms" class="nav-link">Admin</a></li>
        @endif

        <li class="nav-item"><a href="/forms" class="nav-link">Forms</a></li>
        <li class="nav-item"><a href="/submissions" class="nav-link">My Submissions</a></li>
        <li class="nav-item"><a href="#" class="nav-link"
            onclick="document.getElementById('logoutForm').submit();">
            Logout
        </a></li>

        <form id="logoutForm" method="POST" action="/logout">
          @csrf
        </form>
    @else
        <li class="nav-item"><a href="/login" class="nav-link">Login</a></li>
        <li class="nav-item"><a href="/register" class="nav-link">Register</a></li>
    @endauth
  </ul>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
