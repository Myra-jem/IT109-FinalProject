<!DOCTYPE html>
<html lang="en">

    <head>
        @include('home.css')

        <style type="text/css">
            .table_deg
            {
                margin: auto;
                text-align: center;
                border: 1px solid black;
                margin-top: 100px;
            }

            th 
            {
                color: white;
                font-weight: bold;
                font-size: 30px;
                background-color: green;
                border: 1px solid black;
                padding: 20px
            }

            td
            {
                color: black;
                background-color: white;
                border: 1px solid black;
            }

            .book_img
            {
                height: 120px;
                width: 80px;
                margin: auto;
            }
        </style>
    </head>

    <body>

        @include('home.header')
        <div class="currently-market">
            <div class="container">
                <div class="row">
                    <table class="table_deg">
                        <tr>
                            <th>Book Name</th>
                            <th>Book Author</th>
                            <th>Book Status</th>
                            <th>Image</th>
                        </tr>

                        @foreach($data as $data)
                        <tr>
                            <td>{{$data->book->title}}</td>
                            <td>{{$data->book->author_name}}</td>
                            <td>{{$data->status}}</td>
                            <td>
                                <img class="book_img" src="book/{{$data->book->book_img}}">
                            </td> 

                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    

        @include('home.footer')

    </body>
</html>