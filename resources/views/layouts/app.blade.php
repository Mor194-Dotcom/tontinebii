<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>TontineBii</title>

    <!-- Nunito font -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- SB Admin CSS -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Exemple graphique cotisations
    const ctx = document.getElementById('cotisationsChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai'],
            datasets: [{
                label: 'Cotisations',
                data: [1200, 1500, 1800, 2000, 2500],
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
            }]
        }
    });

    // Exemple graphique pie
    const ctxPie = document.getElementById('tontinesPieChart');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: ['Actives', 'Clôturées', 'En attente'],
            datasets: [{
                data: [12, 5, 3],
                backgroundColor: ['#1cc88a', '#e74a3b', '#f6c23e'],
            }]
        }
    });
</script>


<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        {{-- Sidebar --}}
        @include('partials.sidebar')

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                {{-- Topbar --}}
                @include('partials.topbar')

                <!-- Page Content -->
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            {{-- Footer --}}
            @include('partials.footer')

        </div>
    </div>

    <!-- SB Admin JS -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
</body>

</html>
