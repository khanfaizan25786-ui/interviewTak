<!DOCTYPE html>
<html lang="en">
    @include('layouts.head')
  <body>
    <div class="container-scroller">
      
    @include('layouts.header')
     
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
       @include('layouts.sidebar')
        <!-- partial -->
       @yield('content')
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    @include('layouts.foot')
  </body>
</html>