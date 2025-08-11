<!DOCTYPE html>
<html>
  <head>
        @include('admin.css')
        <style>
            table
            {
                border: 1px solid skyblue;
                margin: auto;
                width: 800px;
            }
            th
            {
                background: skyblue;
                color: white;
                padding: 10px;
                margin: 10px;
            }
            td
            {
                color: white;
                padding: 10px;
            }
        </style>
  </head>
  <body>
      @include('admin.header')

      @include('admin.sidbar')



      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

            <!-- Body -->
            <h1>All Foods </h1>
            <div>

                <table>
                    <tr>
                        <th>Food Title</th>
                        <th> Details</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Delete</th>
                        <th>Update</th>
                    </tr>
                    @foreach ( $data as $data )
                    <tr>
                        <td>{{ $data->title }}</td>
                        <td>{{ $data->details }}</td>
                        <td>{{$data->price}}</td>
                        <td>
                            <img src="food_img/{{ $data->img }}" width="150px">
                        </td>

                        <td>
                            <a class="btn btn-danger" onclick="return confirm('Are you sure want to delete this')"
                             href="{{ url('delete_food',$data->id) }}">Delete</a>
                        </td>
                        <td>
                            <a class="btn btn-warning"
                             href="{{ url('update_food',$data->id) }}">Update</a>
                        </td>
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
