<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Websiteku ❤')</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >
</head>

<body style="background-color: blue;">
    {{-- Navbar dimulai --}}
    <nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-primary" href="#">Websiteku</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link active" aria-current="page" href="#">Beranda</a>
                    <a class="nav-link" href="/fitur">Fitur</a>
                    <a class="nav-link" href="#">Harga</a>
                    <a class="nav-link disabled" aria-disabled="true">Tentang Kami</a>
                </div>
            </div>
        </div>
    </nav>
    {{-- Navbar berakhir --}}

    {{-- Konten utama --}}
    <main class="container my-4">
        @yield('content')
    </main>
    {{-- Konten berakhir --}}

    {{-- Footer dimulai --}}
    <footer class="bg-light border-top py-3 mt-5">
        <div class="container text-center">
            <h5 class="fw-bold">Websiteku</h5>
            <p class="mb-1">© 2025 Websiteku. Semua hak dilindungi.</p>
            <a href="#" class="btn btn-primary btn-sm mt-2">Hubungi Kami</a>
        </div>
    </footer>
    {{-- Footer berakhir --}}

    <!-- Bootstrap JS Bundle -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous">
    </script>
</body>
</html>
