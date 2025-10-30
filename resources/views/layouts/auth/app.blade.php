<!doctype html>
<html lang="en">

<head>
    <title>{{ $title ?? 'Packing Palet' }}</title>
    @include('components.head')

</head>

<body class="auth-body-bg">
    {{ $slot }}
    @include('components.scripts')
    <script>
        // Custom scripts can be added here
        document.addEventListener("DOMContentLoaded", function() {
            toastr.options = {
                closeButton: true,
                progressBar: true,
                timeOut: 5000, // 5000 ms = 5 detik
                extendedTimeOut: 1000 // tambahan jika hover
            };
            // Your custom JavaScript code here
            @if (session()->has('message'))
                toastr.success("{{ session('message') }}");
            @endif

            @if (session()->has('no_permission'))
                toastr.error("{{ session('no_permission') }}");
            @endif

            Livewire.on('no_permission', (e) => {
                toastr.error(e.message);
            })
            Livewire.on('success', (e) => {
                toastr.success(e.message);
            })
            Livewire.on('error', (e) => {
                toastr.error(e.message);
            })
        });
    </script>
</body>

</html>