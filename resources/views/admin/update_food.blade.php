<!DOCTYPE html>
<html>
  <head>
        <base href="/public">
        @include('admin.css')
         <style>
            label
            {
                display: inline-block;
                width: 200px;
                color:white;
            }
            .div_deg
            {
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

           <!-- body -->
           <h1>Update Food </h1>
            <form action="{{ url('update_food/'. $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                   <div class="div_deg">
                     <label for="">Food Title</label>
                     <input type="text" name="title" value="{{ $data->title }}" required>

                   </div>

                    <div class="div_deg">
                     <label for="">Food details</label>
                     <textarea name="details"  cols="20" rows="3"  required></textarea>

                   </div>

                    <div class="div_deg">
                     <label for="">Food Price</label>
                     <input type="text" name="price" value="{{ $data->price }}" required>

                   </div>

                    <div class="div_deg">
                     <label for=""> Current Image </label>
                     <img width="150" src="food_img/{{ $data->img }}" alt="">

                   </div>

                   <div class="div_deg">
                     <label for=""> Change Image </label>
                     <input type="file" name="img"  required>

                   </div>

                   <div class="div_deg">
                     <input type="submit" value="Update Food" class="btn btn-warning">

                   </div>
            </form>



          </div>
    </div>
    <!-- JavaScript files-->
     @include('admin.js')
  </body>
</html>
