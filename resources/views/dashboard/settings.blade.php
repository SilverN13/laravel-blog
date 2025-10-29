@extends('dashboard.layouts.layout')

@section('body')
    <!-- Breadcrumb -->
    <ol class="breadcrumb">
        <li class="breadcrumb-item">خانه</li>
        <li class="breadcrumb-item"><a href="#">مدیریت</a>
        </li>
        <li class="breadcrumb-item active">داشبرد</li>

        <!-- Breadcrumb Menu-->

        <div class="container-fluid">

            <div class="animated fadeIn">
                <form action="{{ route('dashboard.settings.update', $setting) }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="row">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="row">
                        <div class="card-block">
                            <div class="card-header">
                                <strong>{{ __('word.settings') }}</strong>
                            </div>
                            <div class="card-block">

                                <div class="form-group col-md-6">
                                    <label>{{ __('words.logo') }}</label>
                                    <img src="{{ asset($setting->logo) }}" alt="" height="50">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>{{ __('words.favicon') }}</label>
                                    <img src="{{ asset($setting->favicon) }}" alt="" height="50">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>{{ __('words.logo') }}</label>
                                    <input type="file" name="logo" class="form-control" placeholder="Enter Email..">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{ __('words.favicon') }}</label>
                                    <input type="file" name="favicon" class="form-control"
                                        placeholder="{{ __('words.favicon') }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{ __('words.facebook') }}</label>
                                    <input type="text" name="facebook" class="form-control"
                                        placeholder="{{ __('words.facebook') }}" value="{{ $setting->facebook }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{ __('words.instagram') }}</label>
                                    <input type="text" name="instagram" class="form-control"
                                        placeholder="{{ __('words.instagram') }}" value="{{ $setting->instagram }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{ __('words.phone') }}</label>
                                    <input type="text" name="phone" class="form-control"
                                        placeholder="{{ __('words.phone') }}" value="{{ $setting->phone }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>{{ __('words.email') }}</label>
                                    <input type="text" name="email" class="form-control"
                                        placeholder="{{ __('words.email') }}" value="{{ $setting->email }}">
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <strong>{{ __('words.translations') }}</strong>
                                </div>
                                <div class="card-block">

                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        @foreach (config('app.lang') as $key => $lang)
                                            <li class="nav-item">
                                                <a class="nav-link @if ($loop->index == 0) active @endif"
                                                    id="home-tab" data-toggle="tab" href="#{{ $key }}"
                                                    role="tab" aria-controls="home"
                                                    aria-selected="true">{{ $lang }}</a>
                                            </li>
                                        @endforeach

                                    </ul>

                                    <div class="tab-content" id="myTabContent">
                                        @foreach (config('app.lang') as $key => $lang)
                                            <div class="tab-pane fade @if ($loop->index == 0) show active in @endif"
                                                id="{{ $key }}" role="tabpanel"> <br>
                                                <div class="form-group mt-2 col-md-12">
                                                    <label>{{ __('word.email') }}</label>
                                                    <input type="text" name="{{ $key }} [title]"
                                                        value="{{ $setting->translate($key)->title }}" class="form-control"
                                                        placeholder="{{ __('word.title') }}">
                                                </div>

                                                <div class="form-group mt-2 col-md-12">
                                                    <label>{{ __('word.address') }}</label>
                                                    <input type="text" name="{{ $key }}[address]"
                                                        value="{{ $setting->translate($key)->address }}"
                                                        class="form-control" placeholder="{{ __('word.address') }}">
                                                </div>

                                                <div class="form-group col-md-12">
                                                    <label>{{ __('word.content') }}</label>
                                                    <textarea name="{{ $key }}[content]" class="form-control" cols="30" rows="10"
                                                        placeholder="{{ __('word.content') }}">{{ $setting->translate($key)->content }}</textarea>
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-dot-circle-o"></i>
                                        Submit</button>
                                    <button type="reset" class="btn btn-sm btn-danger"><i class="fa fa-ban"></i>
                                        Reset</button>
                                </div>

                            </div>




                </form>
            </div>

        </div>
    @endsection
