<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img alt="logo icon" class="logo-icon" src="{{ asset('backend/assets/images/logo-icon.png') }}">
        </div>
        <div>
            <h4 class="logo-text">Dashboard</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a aria-expanded="false" class="has-arrow" href="{{ route('dashboard') }}">
                <div class="parent-icon"><i class="bx bx-home-circle"></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>

        </li>



        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-cart"></i>
                </div>
                <div class="menu-title">Header</div>
            </a>
            <ul>
                <li> <a href="{{ route('header.index') }}"><i class='bx bx-right-arrow-alt'></i>Header</a>
                </li>


            </ul>
        </li>
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-donate-blood"></i>
                </div>
                <div class="menu-title">Footer</div>
            </a>
            <ul>
                <li> <a href="{{ route('footer.bottom.index') }}"><i class='bx bx-right-arrow-alt'></i>Footer Bottom</a>
                </li>


            </ul>
        </li>
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-donate-blood"></i>
                </div>
                <div class="menu-title">Hero</div>
            </a>
            <ul>
                <li> <a href="{{ route('hero.view') }}"><i class='bx bx-right-arrow-alt'></i>Hero</a>
                </li>


            </ul>
        </li>
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-donate-blood"></i>
                </div>
                <div class="menu-title">Onhover</div>
            </a>
            <ul>
                <li> <a href="{{ route('onhover.view') }}"><i class='bx bx-right-arrow-alt'></i>Onhover</a>
                </li>


            </ul>
        </li>
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-donate-blood"></i>
                </div>
                <div class="menu-title">About</div>
            </a>
            <ul>
    <li> <a href="{{ route('about.index') }}"><i class='bx bx-right-arrow-alt'></i>About</a></li>
     <li> <a href="{{ route('banner.view') }}"><i class='bx bx-right-arrow-alt'></i>About Site slider</a>
                </li>
<li> <a href="{{ route('about.slider') }}"><i class='bx bx-right-arrow-alt'></i>AboutSlider</a></li>


            </ul>
        </li>

        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-donate-blood"></i>
                </div>
                <div class="menu-title">Service</div>
            </a>
            <ul>
                <li> <a href="{{ route('service.view') }}"><i class='bx bx-right-arrow-alt'></i>Service</a>
                </li>


            </ul>
        </li>

    </ul>
    <!--end navigation-->
</div>
