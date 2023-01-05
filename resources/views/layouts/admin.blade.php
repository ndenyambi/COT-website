<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>COT | Admin</title>
    <link rel="stylesheet" href="/css/bootstrap.css">
    <link rel="stylesheet" href="/css/admin.css">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @include('components.favicons')
</head>

<body>

    <!-- Alerts -->
    @include('components.alerts')

    @yield('content')


    <script src="/js/jquery.min.js"></script>
    <script src="/js/bootstrap.bundle.min.js"></script>
    <script src="/js/all.js"></script>
    <script src="/js/admin/main.js"></script>
    <script src="/js/admin/skill.js"></script>
    <script src="/js/admin/book-publication.js"></script>
    <script src="/js/admin/admin.js"></script>
    <script src="{{ asset('ckeditor/build/ckeditor.js') }}"></script>
    @include('components.ckeditor')
</body>

</html>
