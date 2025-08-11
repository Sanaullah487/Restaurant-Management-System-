<!DOCTYPE html>
<html>
  <head>
        @include('admin.css')
        <style>
            table
            {
                border: 1px solid skyblue;
                margin:  auto;
                width: 100%;
                max-width: 1000px;
                margin-top: 100px;
            }
            th
            {
                background-color: skyblue;
                padding: 20px;
                text-align: center;
                color: white;
                font-weight: bold;
                font-size: 18px;
            }
            td
            {
                padding: 10px;
                text-align: center;
                color: white;
                font-weight: bold;
                font-size: 14px;
            }
        </style>
  </head>
  <body>
      @include('admin.header')

      @include('admin.sidbar')



      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

            <!-- Body Section -->
            <table>
                <tr>
                    <th>Phone Number</th>
                    <th>No. of Guest</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
                @foreach ($data as $data )
                <tr>
                    <td>{{ $data->phone }}</td>
                    <td>{{ $data->guest }}</td>
                    <td>{{ $data->date }}</td>
                    <td>{{ $data->time }}</td>
                </tr>

                @endforeach

            </table>

          </div>
    </div>
    </div>

    <!-- JavaScript files-->
     @include('admin.js')
  </body>
</html>
