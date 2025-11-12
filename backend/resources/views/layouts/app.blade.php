<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Penjadwalan Homework</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5qG8zS7T5l7H2/c03t8Q3+Jz07X8l5Lz9tY7E9g2I8VbK8K8l6C5A9+N2i3R/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            display: flex;
            background-color: #f5f5f5;
        }

        .content {
            margin-left: 20%;
            margin-right: 10%;
            padding: 30px;
            width: calc(100% - 250px);
        }
    </style>

</head>

<body>
    <div class="sidebar">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="sidebar-logo">

        <a href="{{ route('dashboard') }}" class="nav-item">🏠 <span>Dashboard</span></a>
        <a href="{{ route('tugas') }}" class="nav-item">🗒️ <span>Tugas</span></a>
        <a href="{{ route('matakuliah') }}" class="nav-item">📚 <span>Matakuliah</span></a>
        <a href="{{ route('deadline') }}" class="nav-item">🕒 <span>Deadline</span></a>
        <a href="{{ route('profile') }}" class="nav-item">👤 <span>Profile</span></a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item logout">🚪 <span>Log out</span></button>
        </form>
    </div>
    <div class="content">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>