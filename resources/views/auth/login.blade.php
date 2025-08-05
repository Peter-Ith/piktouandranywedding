<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Piktou & Rany Wedding - Login</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link
    href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Dancing+Script:wght@500&display=swap"
    rel="stylesheet">

  <style>
    /* Photo pop-up animation */
    @keyframes photoPopUp {
      0% {
        transform: scale(0.8);
        opacity: 0;
      }

      70% {
        transform: scale(1.05);
        opacity: 1;
      }

      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .photo-pop {
      animation: photoPopUp 2.2s ease-out forwards;
    }

    /* Text pop-up animation */
    @keyframes slowPopUp {
      0% {
        transform: scale(0.5);
        opacity: 0;
      }

      50% {
        transform: scale(1.1);
        opacity: 0.8;
      }

      80% {
        transform: scale(0.95);
        opacity: 1;
      }

      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .text-pop {
      animation: slowPopUp 2.5s ease-out forwards;
      animation-delay: 0.5s;
    }

    .name-font {
      font-family: 'Great Vibes', cursive;
    }

    .quote-font {
      font-family: 'Dancing Script', cursive;
    }
  </style>
</head>

<body class="bg-blue-50 font-sans">

  <main class="flex flex-row min-h-screen overflow-x-auto">

    <!-- Form side -->
    <section
      class="flex flex-col justify-center w-1/2 sm:w-2/5 lg:w-1/3 p-6 lg:p-12 bg-white shadow-xl min-w-[320px]">
      <div class="max-w-md mx-auto w-full">
        <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Sign In</h2>
        <p class="text-gray-500 mb-6">Join us for the celebration</p>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
          @csrf
          <input type="text" name="username" placeholder="Username" required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" />

          <input type="password" name="password" placeholder="Password" required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" />

          <button type="submit"
            class="w-full py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600 transition">
            Sign In
          </button>
        </form>
      </div>
    </section>

    <!-- Photo side -->
    <section
      class="relative flex w-1/2 sm:w-3/5 lg:w-2/3 items-center justify-center overflow-hidden h-64 sm:h-auto min-w-[300px]">
      <div class="absolute inset-0 bg-cover bg-center photo-pop"
        style="background-image: url('{{ asset('photo.jpg') }}');"></div>
      <div class="absolute inset-0 bg-blue-900 bg-opacity-40"></div>
      <div class="relative z-10 text-center px-6 text-pop">
        <h3 class="name-font text-4xl sm:text-5xl lg:text-7xl font-bold text-white drop-shadow-2xl mb-4">
          Piktou & Ranny
        </h3>
        <p class="quote-font text-lg sm:text-xl lg:text-3xl text-blue-200 italic drop-shadow-md">
          "Celebrating love, togetherness, and a new beginning."
        </p>
      </div>
    </section>

  </main>

</body>

</html>
