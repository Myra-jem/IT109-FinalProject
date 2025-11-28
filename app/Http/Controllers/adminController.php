<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Borrow;

use Illuminate\Support\Facades\Auth;


class adminController extends Controller
{
    public function index()
    {
        if(Auth::id())
        {
            $user_type = Auth()->user()->usertype;

            if($user_type == 'admin')
            {
                return view('admin.index');
            }
            else if($user_type == 'user')
            {
                $data= Book::all();
                return view('home.index',compact('data'));
            }
            else
            {
                return redirect()->back();
            }
        }
    }

    public function category_page()
    {
        $data = Category::all();
        return view('admin.category', compact('data'));
    }

    public function add_category(Request $request)
    {
        $data = new Category;
        $data->cat_title = $request -> category;
        $data->save();
        return redirect()->back()->with('message', 'Category Added Successfully');
    }

    public function cat_delete($id)
    {
        $data= Category::find($id);
        $data->delete();
        
        return redirect()->back()->with('message', 'Category Deleted Successfully!');
    }

    public function edit_category($id)
    {
        $data = Category::find($id);
        return view('admin.edit_category', compact('data')); 

    }

    public function update_category(Request $request, $id)
    {
        $data = Category::find($id);
        $data->cat_title = $request->cat_name;
        $data->save();
        return redirect('/category_page')->with('message', 'Category Updated Successfully!');
    }

    public function add_book()
    {
        $data= Category::all();
        return view('admin.add_book', compact('data'));
    }

    public function store_book(Request $request)
    {
        $data =new Book;
        $data->title =$request->book_name;
        $data->author_name =$request->author_name;
        $data->description =$request->description;
        $data->quantity =$request->quantity;
        $data->category_id =$request->category;
        $book_image =$request->book_img;

        if($book_image)
        {
            $book_image_name = time().'.'.$book_image->getClientOriginalExtension();
            $request->book_img->move('book',$book_image_name);

            $data->book_img = $book_image_name;
        }
        $data->save();
        return redirect()->back();
    }

    public function show_book()
    {
        $book =book::all();
        return view('admin.show_book', compact('book'));
    }

    public function book_delete($id)
    {
        $data= book::find($id);
        $data->delete();
        
        return redirect()->back()->with('message', 'Book Deleted Successfully!');
    }

    public function edit_book($id)
    {
        $data= book::find($id);
        $category = Category::all();
        return view('admin.edit_book', compact('data', 'category'));
    }

    public function update_book(Request $request, $id)
    {
        $data= book::find($id);
        $data->title = $request->title;
        $data->author_name = $request->author_name;
        $data->quantity = $request->quantity;
        $data->description = $request->description;
        $data->category_id = $request->category;
        $book_image =$request->book_img;

        if($book_image)
        {
            $book_image_name = time().'.'.$book_image->getClientOriginalExtension();
            $request->book_img->move('book',$book_image_name);

            $data->book_img = $book_image_name;
        }

        $data->save();
        return redirect('/show_book')->with('message', 'Book Updated Successfully!');
    }

    public function borrow_request()
    {
        $data = Borrow::all();

        return view('admin.borrow_request', compact('data'));
    }

    public function approve_book($id)
    {
        $data = Borrow::find($id); 
        $status = $data->status;
        
        if($status == 'Approved')
        {
            return redirect()->back();
        }

        else
        {
            $data->status = 'Approved';
            $data->save();

            $bookId =$data->book_id;
            $book = Book::find($bookId);
            $book_qty = $book->quantity - '1';
            $book->quantity = $book_qty;
            $book->save();
        }
        
        return redirect()->back();
    }

    public function return_book($id)
    {
        $data = Borrow::find($id); 
        $status = $data->status;
        
        if($status == 'Returned')
        {
            return redirect()->back();
        }

        else
        {
            $data->status = 'Returned';
            $data->save();

            $bookId =$data->book_id;
            $book = Book::find($bookId);
            $book_qty = $book->quantity + '1';
            $book->quantity = $book_qty;
            $book->save();
        }
        
        return redirect()->back();
    }

    public function reject_book($id)
    {
        $data = Borrow::find($id);
        $data->status = "Rejected";
        $data->save();

        return redirect()->back();
    }
}

