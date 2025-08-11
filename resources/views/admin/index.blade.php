<!DOCTYPE html>
<html>
  <head>
        @include('admin.css')
  </head>
  <body>
      @include('admin.header')

      @include('admin.sidbar')



      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

            <!-- Body Section -->
            @include('admin.body')

          </div>
    </div>
    </div>

    <!-- JavaScript files-->
     @include('admin.js')
  </body>
</html>
