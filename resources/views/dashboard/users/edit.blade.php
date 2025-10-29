@extends('dashboard.layouts.layout')

@section('body')
    <!-- Breadcrumb -->
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ $user->name }}</li>
        <li class="breadcrumb-item"><a href="#">{{ __('word.users') }}</a>
        </li>
        <li class="breadcrumb-item active">{{ trans('word.dashboard') }}</li>

        <!-- Breadcrumb Menu-->
        <li class="breadcrumb-menu">
            <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                <a class="btn btn-secondary" href="#"><i class="icon-speech"></i></a>
                <a class="btn btn-secondary" href="./"><i class="icon-graph"></i> &nbsp; {{ trans('word.users') }}</a>
                <a class="btn btn-secondary" href="#"><i class="icon-settings"></i>&nbsp;{{ $user->name }}</a>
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
                            <form action="{{ Route('dashboard.users.update', $user) }}" method="post">
                                @csrf
                                @method('PUT')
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
                                        <label>{{ trans('word.name') }}</label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="{{ trans('word.name') }}" value="{{ $user->name }}">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>{{ trans('word.email') }}</label>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="{{ trans('word.email') }}" value="{{ $user->email }}">
                                    </div>

                                    @can('viewAny', $user)
                                        <div class="form-group col-md-12">
                                            <label>{{ trans('word.status') }}</label>
                                            <select name="status" id="" class="form-control">
                                                <option value="" @if ($user->status == '') selected @endif>Not
                                                    Active
                                                </option>
                                                <option value="admin" @if ($user->status == 'admin') selected @endif>Admin
                                                </option>
                                                <option value="writer" @if ($user->status == 'writer') selected @endif>Writer
                                                </option>
                                            </select>

                                        </div>
                                    @endcan
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-dot-circle-o"></i>
                                        Submit</button>
                                    <button type="reset" class="btn btn-sm btn-danger"><i class="fa fa-ban"></i>
                                        Reset</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
