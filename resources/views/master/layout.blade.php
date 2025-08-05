<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>Piktou & Ranny Wedding</title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- Nucleo Icons -->
  <link href="{{ asset('theme/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('theme/css/nucleo-svg.css') }}" rel="stylesheet" />
  <!-- Popper -->
  <script src="https://unpkg.com/@popperjs/core@2"></script>
  <!-- Main Styling -->
  <link href="{{ asset('theme/css/argon-dashboard-tailwind.css') }}" rel="stylesheet" />

  <style>
    /* Custom mobile styles */
    @media (max-width: 640px) {
      aside[aria-expanded="false"] {
        max-width: 100vw;
        left: 0;
        top: 0;
        border-radius: 0;
        box-shadow: none;
      }

      main {
        margin-left: 0 !important;
        border-radius: 0 !important;
      }

      nav[navbar-main] {
        margin: 0 !important;
        border-radius: 0 !important;
      }

      .min-h-75 {
        min-height: 40px !important;
      }

      .px-4,
      .sm\:px-6 {
        padding-left: 1rem !important;
        padding-right: 1rem !important;
      }

      .py-4,
      .sm\:py-6 {
        padding-top: 1rem !important;
        padding-bottom: 1rem !important;
      }

      .rounded-2xl,
      .rounded-xl {
        border-radius: 0.75rem !important;
      }

      .max-w-64 {
        max-width: 100vw !important;
      }
    }
  </style>
</head>

<body class="m-0 font-sans text-base antialiased font-normal dark:bg-slate-900 leading-default bg-gray-50 text-slate-500">
  <div class="absolute w-full bg-blue-500 dark:hidden min-h-75 sm:min-h-75"></div>
  <!-- sidenav  -->
  <aside class="fixed inset-y-0 flex-wrap items-center justify-between block w-full p-0 my-4 overflow-y-auto antialiased transition-transform duration-200 -translate-x-full bg-white border-0 shadow-xl dark:shadow-none dark:bg-slate-850 max-w-64 ease-nav-brand z-990 xl:ml-6 rounded-2xl xl:left-0 xl:translate-x-0 sm:max-w-full sm:rounded-none sm:my-0 sm:static sm:translate-x-0" aria-expanded="false">
    <div class="h-19">
      <i class="absolute top-0 right-0 p-4 opacity-50 cursor-pointer fas fa-times dark:text-white text-slate-400 xl:hidden" sidenav-close></i>
      <a class="block px-8 py-6 m-0 text-sm whitespace-nowrap dark:text-white text-slate-700" href="{{route('guests.index')}}">
        <span class="ml-3 font-semibold transition-all duration-200 ease-nav-brand">Piktou & Ranny Wedding</span>
      </a>
    </div>

    <hr class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent dark:bg-gradient-to-r dark:from-transparent dark:via-white dark:to-transparent" />

    <div class="items-center block w-auto max-h-screen overflow-auto h-sidenav grow basis-full">
      <ul class="flex flex-col pl-0 mb-0">
        <li class="mt-0.5 w-full">
          <a class="py-2.7 dark:text-white dark:opacity-80 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-slate-700 transition-colors" href="{{ route('guests.index') }}">
            <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
              <i class="relative top-0 text-sm leading-normal text-blue-500 ni ni-tv-2"></i>
            </div>
            <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Guest</span>
          </a>
        </li>

        <li class="mt-0.5 w-full">
          <a class=" dark:text-white dark:opacity-80 py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors" href="{{ route('received.index') }}">
            <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center fill-current stroke-0 text-center xl:p-2.5">
              <i class="relative top-0 text-sm leading-normal text-emerald-500 ni ni-credit-card"></i>
            </div>
            <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Received Money POS</span>
          </a>
        </li>

      </ul>
    </div>
  </aside>

  <!-- end sidenav -->

  <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl sm:ml-0 sm:rounded-none">
    <!-- Navbar -->
    <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mx-6 transition-all ease-in shadow-none duration-250 rounded-2xl lg:flex-nowrap lg:justify-start sm:mx-0 sm:rounded-none" navbar-main navbar-scroll="false">
      <div class="flex items-center justify-between w-full px-4 py-1 mx-auto flex-wrap-inherit sm:px-2 sm:py-1">

        <div class="flex items-center mt-2 grow sm:mt-0 sm:mr-2 md:mr-0 lg:flex lg:basis-auto">
          <div class="flex items-center md:ml-auto md:pr-4 sm:ml-0 sm:pr-0">
            <div class="relative flex flex-wrap items-stretch w-full transition-all rounded-lg ease">
              <span class="text-sm ease leading-5.6 absolute z-50 -ml-px flex h-full items-center whitespace-nowrap rounded-lg rounded-tr-none rounded-br-none border border-r-0 border-transparent bg-transparent py-2 px-2.5 text-center font-normal text-slate-500 transition-all">
                <i class="fas fa-search"></i>
              </span>
            </div>
          </div>
          <ul class="flex flex-row justify-end pl-0 mb-0 list-none md-max:w-full sm:flex-col sm:space-y-2">
            <li class="flex items-center">
              <a href="{{ route('guests.logout') }}" class="block px-0 py-2 text-sm font-semibold transition-all ease-nav-brand">
                <i class="fa fa-user sm:mr-1"></i>
                <span class="hidden sm:inline">Sign Out</span>
              </a>
            </li>
            <li class="flex items-center pl-4 xl:hidden">
              <a href="javascript:;" class="block p-0 text-sm text-white transition-all ease-nav-brand" sidenav-trigger>
                <div class="w-4.5 overflow-hidden">
                  <i class="ease mb-0.75 relative block h-0.5 rounded-sm bg-white transition-all"></i>
                  <i class="ease mb-0.75 relative block h-0.5 rounded-sm bg-white transition-all"></i>
                  <i class="ease relative block h-0.5 rounded-sm bg-white transition-all"></i>
                </div>
              </a>
            </li>
            <li class="flex items-center px-4 sm:px-2">
              <a href="javascript:;" class="p-0 text-sm text-white transition-all ease-nav-brand">
                <i fixed-plugin-button-nav class="cursor-pointer fa fa-cog"></i>
                <!-- fixed-plugin-button-nav  -->
              </a>
            </li>

          </ul>
        </div>
      </div>
    </nav>

    <!-- end Navbar -->

    <!-- cards -->
    @yield('content')
    <div class="w-full px-4 py-4 mx-auto sm:px-2 sm:py-2"></div>
    </div>
    <!-- end cards -->
  </main>
</body>
<footer class="pt-4 sm:pt-2">
  <div class="w-full px-4 mx-auto sm:px-2">
    <div class="flex flex-wrap items-center -mx-2 justify-center lg:justify-between sm:flex-col sm:space-y-2">
      <div class="w-full max-w-full px-2 mt-0 mb-4 shrink-0 text-center lg:mb-0 lg:w-1/2 lg:flex-none lg:text-left sm:w-full sm:text-center">
        <div class="text-xs sm:text-sm leading-normal text-slate-500 dark:text-white">
          ©
          <script>
            document.write(new Date().getFullYear() + ",");
          </script>
          made with <i class="fa fa-heart text-red-500"></i> by
          <a href="https://peter-ith-portfolio.vip/" class="font-semibold text-blue-500 dark:text-white underline" target="_blank">Ith Peter</a>.
        </div>
      </div>
    </div>
  </div>
</footer>
<!-- plugin for charts  -->
<script src="{{ asset('theme/js/plugins/chartjs.min.js') }}"></script>
<!-- plugin for scrollbar  -->
<script src="{{ asset('theme/js/plugins/perfect-scrollbar.min.js') }}"></script>
<!-- main script file  -->
<script src="{{ asset('theme/js/argon-dashboard-tailwind.js?v=1.0.1') }}"></script>

</html>