<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Blog;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactAdminMail;
use App\Mail\ContactUserMail;
use Carbon\Carbon;

class DTSController extends Controller
{
    // Home Page Controller
    public function index(){
        return view('home',['active'=>'Home']);
    }

    // Contact Page Controller
    public function contact(){
        $services = Service::all();
        return view('contact',['active'=>'Contact Us','services'=>$services]);
    }

    // blog Page Controller
    public function blog(){
        $blog = Blog::all();
        return view('blog',['active'=>'Blog','blog'=>$blog]);
    }

    // about Page Controller
    public function about(){
        return view('about',['active'=>'About']);
    }

    public function services(){
        $services = Service::all();
        return view('services',['active'=>'Services','services'=>$services]);
    }

    public function getAblog($id){
        $blog = Blog::all();
        $blogDetails = Blog::findorFail($id);
        $remainingBlog = Blog::where('id','!=',$id)->get();
        unset($remainingBlog[$id]);
        return view('blogdetails',["blog"=>$blogDetails, "related"=>$remainingBlog]);
    }

    public function getAservice($id){
        $service = Service::findorFail($id);
        return view('servicedetails', ['service'=>$service]);
    }

    public function contactUs(Request $request){

        $validated = $request->validate([
            'name'=>'required',
            'email'=>'required',
            'company'=>'required',
            'service'=>'required',
            'phone'=>'required',
            'comments'=>'required',
            'mode'=>'required',
            'slotdate'=>'required',
            'slottime'=>'required',
        ]);
        Contact::create($validated);
        Mail::to('mslistofficial@gmail.com')->send(new ContactAdminMail($validated));
        Mail::to($validated['email'])->send(new ContactUserMail($validated));
        
        return back()->with('success', 'Thank You For Contacting Us!');
    }
}
