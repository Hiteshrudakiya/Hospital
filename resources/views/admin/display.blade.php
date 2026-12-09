
<!DOCTYPE html>
<html lang="en">
  <head>
   @include('admin.css')
  </head>
  <body>
    <div class="container-scroller">
      
      <!-- partial:partials/_sidebar.html -->
     @include('admin.sidebar')
      <!-- partial -->
      @include('admin.navbar')
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <div align="center" style="padding-top: 100px;">

                <table>
                    <tr style="background-color: black;">

                        <th style="padding: 10px;">Doctor Name</th>
                        <th style="padding: 10px;"> Phone</th>
                       
                       
                    </tr>
                    @foreach ($data as $doctor)
                        
                    
                    <tr align="center" style="background-color: skyblue;">
                        <td>{{$doctor->name}}</td>
                        <td>{{$doctor->email}}</td>
                        
                        <td><a onclick="return confirm('Are You Sure Delete This')" class="btn btn-danger" href="{{url('delete',$doctor->id)}}">Delete</a></td>
                        
                        

                    </tr>
                    @endforeach
            </div>
        </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    @include('admin.script')
  </body>
</html>