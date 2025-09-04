<nav class="hansa-nav" role="navigation">
    <div class="hansa-container">
        <div class="row">
            <div class="col-sm-2 col-xs-12">
                <div id="hansa-logo">
                    <img src="{{asset('frontend/images/logo.jpg')}}"></a></div>
            </div>

            <div class="col-xs-10">
                <ul>
                    <li>
                        <a href="{{ url('/update_profile/'. auth()->user()->token ) }}">
                            <span class="pcoded-mtext"> Profile </span>
                        </a>     
                    </li>
                    <li>
                        <a href="{{ url('/landingPage/open') }}">
                            <span class="pcoded-mtext"> My Surveys </span>
                        </a>     
                    </li>
                    <li>
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault();
                                           document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form> 

                    </li>

                    <li>

                        <span class="pcoded-mtext" style="color:#4978bc">{{strtoupper(auth()->user()->name)}} |</span>

                    </li>
                    <li>

                        <span class="pcoded-mtext" style="color:#4978bc">{{auth()->user()->email}}  |</span>

                    </li>
                    <li>

                        <span class="pcoded-mtext" style="color:#4978bc">{{auth()->user()->mobile}}  |</span>

                    </li>
                    <li>

                        <span class="pcoded-mtext" style="color:#4978bc">{{App\City::where('city_id',auth()->user()->city)->value('city_name')}}</span>

                    </li>
                </ul>
            </div>
        </div>

    </div>
</nav>