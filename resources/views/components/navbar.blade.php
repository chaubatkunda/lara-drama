<nav class="flex justify-center">
    <ul class="flex px-[10px] py-[9px] bg-black/70 backdrop-blur-2xl w-fit gap-2 rounded-full mt-8 fixed bottom-[22px]">
        <x-nav-item route="home" icon="assets/icons/home.svg" activeIcon="assets/icons/home-active.svg"
                    :active="request()->routeIs('home')"
                    label="Home"/>
        <x-nav-item route="home" icon="assets/icons/bell.svg" activeIcon="assets/icons/bell-active.svg" label="Home"/>
        <x-nav-item route="home" icon="assets/icons/bookmark.svg" activeIcon="assets/icons/bookmark-active.svg"
                    label="Home"/>
        <x-nav-item route="profile.index" icon="assets/icons/user.svg" :active="request()->routeIs('profile.index')"
                    activeIcon="assets/icons/profile-active.svg"
                    label="Profile"/>

        {{--        <li>--}}
        {{--            <a href="" class="flex flex-col items-center bg-light/[14%] rounded-full p-[13px]">--}}
        {{--                <img class="w-6 h-6 scale-125" src="{{asset('assets/icons/bell.svg')}}" alt="Notification Icon"/>--}}
        {{--            </a>--}}
        {{--        </li>--}}
        {{--        <li>--}}
        {{--            <a href="#" class="flex flex-col items-center bg-light/[14%] rounded-full p-[13px]">--}}
        {{--                <img class="w-6 h-6" src="{{asset('assets/icons/bookmark.svg')}}" alt="Bookmark Icon"/>--}}
        {{--            </a>--}}
        {{--        </li>--}}
      
    </ul>
</nav>
