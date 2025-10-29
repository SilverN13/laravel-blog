<div class="sidebar">
    <nav class="sidebar-nav">
        <ul class="nav">
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="icon-speedometer"></i> {{ __('word.dashboard') }}
                </a>
            </li>




            <li class="nav-item nav-dropdown">
                <a class="nav-link nav-dropdown-toggle" href="#"><i class="icon-puzzle"></i>
                    {{ __('word.categories') }}</a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item">
                         @can('view', $setting)
                        <a class="nav-link" href="{{ route('dashboard.category.create') }}"><i
                                class="icon-user-follow"></i>{{ __('word.add category') }}</a>
                            @endcan
                        <a class="nav-link" href="{{ route('dashboard.category.index') }}"><i class="icon-people"></i>
                            {{ __('word.categories') }}</a>

                    </li>
                </ul>
            </li>


            <li class="nav-item nav-dropdown">
                <a class="nav-link nav-dropdown-toggle" href="#"><i class="icon-puzzle"></i>
                    {{ __('word.posts') }}</a>
                <ul class="nav-dropdown-items">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard.posts.create') }}"><i
                                class="icon-user-follow"></i>{{ __('word.add post') }}</a>
                        <a class="nav-link" href="{{ route('dashboard.posts.index') }}"><i class="icon-people"></i>
                            {{ __('word.posts') }}</a>
                    </li>
                </ul>
            </li>

            @can('view', $setting)
                <li class="nav-item nav-dropdown">
                    <a class="nav-link nav-dropdown-toggle" href="#"><i class="icon-puzzle"></i>
                        {{ __('word.users') }}</a>
                    <ul class="nav-dropdown-items">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard.users.create') }}"><i
                                    class="icon-user-follow"></i>{{ __('word.add user') }}</a>
                            <a class="nav-link" href="{{ route('dashboard.users.index') }}"><i class="icon-people"></i>
                                {{ __('word.users') }}</a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.settings') }}"><i class="icon-people"></i>
                        {{ trans('word.settings') }}</a>
                </li>
            @endcan
        </ul>
    </nav>
</div>
