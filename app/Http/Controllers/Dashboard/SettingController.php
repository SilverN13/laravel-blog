<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{

    public function index()
    {
        $setting = Setting::first();
        $this->authorize('view', $setting);
        return view('dashboard.settings');
    }

    public function update(Request $r, Setting $setting)
    {

        // Setting::create($r->all());
        // dd($r->all());
        $data = [
            'logo' => 'nullable | image | mimes:jpg,png,jpeg,gif,svg|max:2048',
            'favicon' => 'nullable | image | mimes:jpg,png,jpeg,gif,svg|max:2048',
            'facebook' => 'nullable | string',
            'instagram' => 'nullable | string',
            'phone' => 'nullable | numeric',
            'email' => 'nullable | email',
        ];
        foreach (config('app.lang') as $key => $value) {
            $data[$key . '*.title'] = 'nullable | string';
            $data[$key . '*.content'] = 'nullable | string';
            $data[$key . '*.address'] = 'nullable | string';
        }

        $valData = $r->validate($data);
        $setting->update($r->except(['logo', 'favicon', '_token']), $valData);

        if ($r->file('logo')) {
            $file = $r->file('logo');
            $fileName = Str::uuid() . $file->getClientOriginalName();
            $file->move(public_path('images'), $fileName);
            $path = 'images/' . $fileName;
            $setting->update(['logo' => $path]);
        }

        if ($r->file('favicon')) {
            $file = $r->file('favicon');
            $fileName = Str::uuid() . $file->getClientOriginalName();
            $file->move(public_path('images'), $fileName);
            $path = 'images/' . $fileName;
            $setting->update(['favicon' => $path]);
        }


        // dd($r->all());

        redirect()->route('dashboard.settings');
    }
}
