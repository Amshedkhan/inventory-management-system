<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link rel="stylesheet" href="../common/style.css">
    <title>Inventory Management System</title>
    @stack('extended-css')
</head>
<body class="bg-white center bg-no-repeat bg-cover">

    @include('layouts.sidebar')
    @yield('content')

    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/noty/3.1.4/noty.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        window.Toast = Swal.mixin({
          toast: true,
          position: 'top-end',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
          onOpen: (toast) => {
              toast.addEventListener('mouseenter', Swal.stopTimer);
              toast.addEventListener('mouseleave', Swal.resumeTimer);
          },
      });

    </script>

    @if (session('initialSuccess'))
    <script>
    Toast.fire({
            icon: 'success',
            title: '{{session('initialSuccess')}}',
        });
    </script>
    @endif


    <script>
        function showSuccessMessage(text) {
            var notySuccess = new Noty({
                type: 'success',
                text: text,
                timeout: 3000
            });
            notySuccess.show();
            }
            function showErrorMessage(text) {
            var notySuccess = new Noty({
                type: 'error',
                text: text,
                timeout: 6000
            });
            notySuccess.show();
            }

    </script>
    @stack('extended-js')
</body>
</html>