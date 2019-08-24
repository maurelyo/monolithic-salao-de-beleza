<header class="mn-header navbar-fixed">
    <nav class="blue-grey darken-4">
        <div class="nav-wrapper row">
            <section class="material-design-hamburger navigation-toggle">
                <a href="javascript:void(0)" data-activates="slide-out"
                   class="button-collapse show-on-large material-design-hamburger__icon">
                    <span class="material-design-hamburger__layer"></span>
                </a>
            </section>
            <div class="header-title col s3 m3 m-t-xxs">
                <span class="chapter-title">
                    <img class="hide-on-small-and-down" src="{{ asset('images/admin-logo.png') }}" alt="">
                    <img src="{{ asset('images/admin-text.min.png') }}" alt="">
                </span>
            </div>
            <form class="left search col s6 hide-on-small-and-down">
                <div class="input-field">
                    <input id="search" type="search" placeholder="Pesquisar" autocomplete="off">
                    <label for="search"><i class="material-icons search-icon">search</i></label>
                </div>
                <a href="javascript: void(0)" class="close-search"><i class="material-icons">close</i></a>
            </form>
            <ul class="right col s9 m3 nav-right-menu">
                <li><a href="javascript:void(0)" data-activates="chat-sidebar" class="chat-button show-on-large"><i class="material-icons icon-image-preview">more_horiz</i></a></li>

                <li class="hide-on-med-and-up"><a href="javascript:void(0)" class="search-toggle"><i
                                class="material-icons">search</i></a></li>  
            </form>
            <ul class="right col s9 m3 nav-center-menu">
                <li><a href="javascript:void(0)" data-activates="chat-sidebar" class="chat-button show-on-large"><i class="material-icons icon-image-preview">notifications</i></a></li>

                <li class="hide-on-med-and-up"><a href="javascript:void(0)" class="search-toggle"><i
                                class="material-icons">search</i></a></li>  
                                
            </ul>
        </div>
    </nav>
</header>    