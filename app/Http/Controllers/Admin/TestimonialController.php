<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{

    public function index()
    {
        $testimonials = Testimonial::all();
        return view('backEnd.testimonial.index',compact('testimonials'));
    }


    public function create()
    {
        return view('backEnd.testimonial.create');
    }


    public function store(Request $request)
    {
        $testimonial = new Testimonial();

        $testimonial->title = $request->title;

        $testimonial->link = $request->link;

        if($request->hasFile('image')){
            $file = $request->file('image');
            $name = time().".".$file->getClientOriginalExtension();
            $uploadPath = 'public/uploads/testimonial/';
            $file->move($uploadPath,$name);

            $testimonial->image = $uploadPath.$name;
        }
        $testimonial->save();

        Toastr::success('Testimonial added successfully.');

        return redirect()->route('testimonials.index');
    }


    public function show(Testimonial $testimonial)
    {
        //
    }


    public function edit(Testimonial $testimonial)
    {
        return view('backEnd.testimonial.edit',compact('testimonial'));
    }


    public function update(Request $request, Testimonial $testimonial)
    {

        $testimonial->title = $request->title;
        $testimonial->link = $request->link;
        if($request->hasFile('image')){

            if($testimonial->image && file_exists($testimonial->image)){

                unlink($testimonial->image);
            }
            $file = $request->file('image');
            $name = time().".".$file->getClientOriginalExtension();
            $uploadPath = 'public/uploads/testimonial/';
            $file->move($uploadPath,$name);

            $testimonial->image = $uploadPath.$name;
        }
        $testimonial->save();

        Toastr::success('Testimonial added successfully.');

        return redirect()->route('testimonials.index');
    }


    public function destroy(Testimonial $testimonial)
    {
        if($testimonial->image && file_exists($testimonial->image)){
            unlink($testimonial->image);
        }

        $testimonial->delete();

        Toastr::success('Testimonial deleted successfully.');

        return redirect()->route('testimonials.index');
    }
}
