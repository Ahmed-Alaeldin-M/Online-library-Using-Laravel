<?php

namespace App\Http\Controllers;
use App\Models\Book as BK;
use App\Models\User as Ur;
use Illuminate\Http\Request;
use Nette\Utils\Image;

class BookController extends Controller
{
    public function index(){
        $books = BK::latest()->Paginate(12);
    return view('Books.index',
["Books"=>$books]
);
    }
    
    public function show(BK $Book){
        return view('Books.SingleBook',
    [
        'Book'=>$Book,
    ]);
    }
    public function create(){
        return view('Books.create');
    }
    public function store(){
        $validated = request()->validate(
            [
                "title" => ['required','min:4'],
                "author"=>['required','min:4'],
                'publication_year'=>['required','Date'],
                'price'=>['required','numeric'],
                'ImgPath' => 'image|mimes:jpg,jpeg,png,gif|max:2048', // validation
            ]
            );
        if (request()->hasFile('ImgPath')) {
        $fileName = time() . '_' . request()->file('ImgPath')->getClientOriginalName();

        request()->file('ImgPath')->move(public_path('uploads'), $fileName);

       
        $validated['ImgPath'] = 'uploads/' . $fileName;
    }
    Bk::create($validated);

    return redirect()->route('Books.index')->with('success', 'Book added successfully!');
    }
    public function update(Bk $Book){
        
        $validated = request()->validate(
            [
                "title" => ['required','min:4'],
                "author"=>['required','min:4'],
                'publication_year'=>['required','Date'],
                'price'=>['required','numeric'],
                
            ]
            );
        if (request()->hasFile('ImgPath')) {
        $fileName = time() . '_' . request()->file('ImgPath')->getClientOriginalName();

        request()->file('ImgPath')->move(public_path('uploads'), $fileName);

       
        $validated['ImgPath'] = 'uploads/' . $fileName;
    }
    $Book->update($validated);
    return redirect('/Books/'.$Book->id);
}
    public function edit(BK $Book){
        return view('Books.edit',['book'=>$Book]);
    }
    
    public function destroy(Bk $Book){
        $Book->delete();
        return redirect('Books');
    }
    public function search(Request $request){
        $search = $request->input('search');

    $Books = Bk::query()
        ->when($search, function ($query, $search) {
            $query->where('title', 'LIKE', '%' . $search . '%');
        })
        ->paginate(10)
        ->withQueryString();

    return view('Books.index', [
        "Books" => $Books
    ]);
    }
}
