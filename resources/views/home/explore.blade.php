<!DOCTYPE html>
<html lang="en">

  <head>
    @include('home.css')
  </head>

    <body>

        @include('home.header')

        <div class="currently-market">
            <div class="container">
            <div class="row">
                <div class="col-lg-6">
                <div class="section-heading">
                    <div class="line-dec"></div>
                    <h2><em>Items</em> Currently In The Library.</h2>
                </div>
                </div>

                <div class="col-lg-6">
                <div class="filters">
                    <ul>
                    <li data-filter="*"  class="active">All Books</li>
                    <li data-filter=".msc">Popular</li>
                    <li data-filter=".dig">Latest</li>
                    
                    </ul>
                </div>
                </div>
                <form action="{{url('search')}}" method="get">
                    @csrf 
                    <div class="row" style="margin: 30px">
                        
                            <div class="col-md-8">
                                <input class="form-control" type="search" name="search" placeholder="Search for book title, Author">
                            </div>

                            <div class="col-md-4">
                                <input class="btn btn-primary" type="submit" value="search">
                            </div>
                    
                    </div>
                </form>
                <div class="col-lg-12">
                <div class="row grid">

                    @foreach($data as $data)
                    <div class="col-lg-6 currently-market-item all msc">
                    <div class="item">
                        <div class="left-image">
                        <img src="book/{{$data->book_img}}" alt="" style="border-radius: 15px; min-width: 190px;">
                        </div>
                        <div class="right-content">
                        <h4>{{$data->title}}</h4>
                        <span class="author">
                            <h6>{{$data->author_name}}</h6>
                        </span>

                        <div class="line-dec"></div>
                        <span class="bid">
                            Current Available<br><strong>{{$data->quantity}}</strong><br> 
                        </span>
                        <br>
                        <div class="">
                            <a class="btn btn-primary" href="{{url('borrow_books',$data->id)}}">Borrow Book</a>
                        </div>
                        </div>
                    </div>
                    </div>
                    @endforeach

                </div>
                </div>
            </div>
            </div>
  </div>

        @include('home.footer')

  </body>
</html>