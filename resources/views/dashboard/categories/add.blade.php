@extends('dashboard.layouts.layout')

@section('body')
    <!-- Breadcrumb -->
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ __('word.add') }}</li>
        <li class="breadcrumb-item"><a href="#">{{ __('word.category') }}</a>
        </li>
        <li class="breadcrumb-item active">{{ trans('word.dashboard') }}</li>

        <!-- Breadcrumb Menu-->
        <li class="breadcrumb-menu">
            <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                <a class="btn btn-secondary" href="#"><i class="icon-speech"></i></a>
                <a class="btn btn-secondary" href="./"><i class="icon-graph"></i> &nbsp;
                    {{ trans('word.category') }}</a>
                <a class="btn btn-secondary" href="#"><i class="icon-settings"></i>&nbsp;</a>
            </div>
        </li>
    </ol>

    <div class="container-fluid">
        <div class="animated fadeIn">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <strong>Users</strong>
                        </div>
                        <div class="card-block">
                            <form action="{{ Route('dashboard.category.store') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                @method('POST')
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
                                    <div class="form-group col-md-12">
                                        <label>{{ trans('word.image') }}</label>
                                        <input type="file" name="image" class="form-control"
                                            placeholder="{{ trans('word.image') }}">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label>{{ trans('word.parent') }}</label>
                                        <select name="parent" id="" class="form-control">
                                            <option value="0"> Main </option>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}"> {{ $cat->title }} </option>
                                            @endforeach
                                        </select>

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
                                                        <label>{{ __('word.title') }}</label>
                                                        <input type="text" name="{{ $key }} [title]"
                                                            class="form-control" placeholder="{{ __('word.title') }}">
                                                    </div>



                                                    <div class="form-group col-md-12">
                                                        <label>{{ __('word.content') }}</label>
                                                        <textarea name="{{ $key }}[content]" class="form-control" cols="30" rows="10"
                                                            placeholder="{{ __('word.content') }}"></textarea>
                                                    </div>
                                                </div>
                                            @endforeach

                                        </div>
                                    </div>

                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-sm btn-primary"><i
                                                class="fa fa-dot-circle-o"></i>
                                            Submit</button>
                                        <button type="reset" class="btn btn-sm btn-danger"><i class="fa fa-ban"></i>
                                            Reset</button>
                                    </div>

                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
