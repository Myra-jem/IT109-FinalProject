<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')

    <style type="text/css">
        .center 
        {
            text-align: center;
            margin: auto;
            width: 80%;
            border: 1px solid black;
            margin-top: 60px;
        }

        th 
        {
            background-color: green;
            text-align: center;
            color: white;
            font-size: 20px;
            font-weight: bold;
            padding: 10px;
            border: 1px solid black;
        }

        td
        {
            background-color: white;
            color: black;
            border: 1px solid black;
            border-top: 1px solid black;
        }
    </style> 
  </head>
  <body>
    @include('admin.header')
    <div class="d-flex align-items-stretch">
        <!-- Sidebar Navigation-->
        @include('admin.sidebar')
        <!-- Sidebar Navigation end-->

        <div class="page-content">
            <div class="page-header">
                <div class="container-fluid">
                    <table class="center">
                        <tr>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Book Title</th>
                            <th>Quantity</th>
                            <th>Borrow Status</th>
                            <th>Book Image</th> 
                            <th>Change Status</th> 
                        </tr>

                        @foreach($data as $data)
                        <tr>
                            <td>{{$data->user->name}}</td>
                            <td>{{$data->user->email}}</td>
                            <td>{{$data->user->phone}}</td>
                            <td>{{$data->book->title}}</td>
                            <td>{{$data->book->quantity}}</td>
                            <td>
                                @if($data->status == 'Approved')
                                    <span style="color: green;">{{$data->status}}</span>
                                @endif

                                @if($data->status == 'Returned')
                                    <span style="color: darkblue;">{{$data->status}}</span>
                                @endif

                                @if($data->status == 'Rejected')
                                    <span style="color: red;">{{$data->status}}</span>
                                @endif

                                @if($data->status == 'Applied')
                                    <span style="color: black;">{{$data->status}}</span>
                                @endif
                            </td>
                            <td>
                                <img style="height:150px; width: 100px; margin: auto" src="book/{{$data->book->book_img}}">
                            </td>

                            <td>
                                <a class= "btn btn-warning" href="{{url('approve_book',$data->id)}}"> Approved</a>
                                <a class= "btn btn-danger" href="{{url('reject_book',$data->id)}}"> Rejected</a>
                                <a class= "btn btn-info" href="{{url('return_book',$data->id)}}"> Returned</a>
                            </td>

                        </tr>
                        @endforeach
                    </table>




                </div>
            </div>
        </div>

        @include('admin.footer')
    </div>
  </body>
</html>