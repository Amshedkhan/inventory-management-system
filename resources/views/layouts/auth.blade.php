<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inventory Management System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen space-y-6 flex flex-col lg:flex-row items-center bg-gradient-to-r from-[#01B1E2] to-[#008DED] font-sans p-8">


    @yield('content')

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
      @if (session('Loginerror'))
          
      <script>
          Toast.fire({
                icon: 'warning',
                title: 'The provided credentials are incorrect.',
            });
      </script>
     @endif

     @if(session('message'))
     <script>
        Toast.fire({
              icon: 'success',
              title: '{{session('message')}}',
          });
    </script>
     @endif
</body>
</html>