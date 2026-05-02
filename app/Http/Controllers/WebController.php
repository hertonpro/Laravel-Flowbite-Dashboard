<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class WebController extends Controller
{
    public function home()
    {
        $path = public_path('build/assets/images/parteners');

        $logos = [];

        if (File::exists($path)) {
            $files = File::files($path);

            foreach ($files as $file) {
                $logos[] = asset('build/assets/images/parteners/' . $file->getFilename());
            }
        }

        return view('public.home', compact('logos'));
    }

    public function infra()
    {
        return view('public.infrastructure');
    }

    public function networks()
    {
        return view('public.networks');
    }

    public function phone()
    {
        return view('public.phone');
    }

    public function security()
    {
        return view('public.security');
    }

    public function cloud()
    {
        return view('public.cloud');
    }

    public function development()
    {
        return view('public.development');
    }

    public function about()
    {
        $path = public_path('build/assets/images/awards');

        $awards = [];

        if (File::exists($path)) {
            $files = File::files($path);

            foreach ($files as $file) {
                $awards[] = asset('build/assets/images/awards/' . $file->getFilename());
            }
        }

        return view('public.about', compact('awards'));
    }

    public function community()
    {
        return view('public.community');
    }

    public function contact()
    {
        return view('public.contact');
    }
}
