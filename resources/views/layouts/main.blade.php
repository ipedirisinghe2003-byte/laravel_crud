<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Management</title>

    @include('libraries.styles')
</head>
<body class="d-flex flex-column min-vh-100">
    @include('components.nav')
    <main class="flex-grow-1">
        @yield('pageContent')
    </main>
    @include('components.footer')
    @include('libraries.scripts')
</body>
</html>
