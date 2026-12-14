<ul class="account-nav">

    <li>
        <a href="{{ route('user.index') }}" class="menu-link menu-link_us-s">
            <i class="fa fa-home me-2"></i>
            Dasbor
        </a>
    </li>

    <li>
        <a href="{{ route('user.orders') }}" class="menu-link menu-link_us-s">
            <i class="fa fa-shopping-bag me-2"></i>
            Pesanan Saya
        </a>
    </li>

    <li>
        <a href="{{ route('user.chat.index') }}" class="menu-link menu-link_us-s position-relative">
            <i class="fa fa-comments me-2"></i>
            Pesan
            @php($chatUnreadNav = \App\Models\Message::unreadCountFor(Auth::user()))
            <span class="badge rounded-pill float-end"
                data-chat-unread
                style="background:#D4AF37;color:#141414;font-size:10px;{{ $chatUnreadNav > 0 ? '' : 'display:none;' }}">
                {{ $chatUnreadNav > 99 ? '99+' : $chatUnreadNav }}
            </span>
        </a>
    </li>

    <li>
        <a href="{{ route('account.password.edit') }}" class="menu-link menu-link_us-s">
            <i class="fa fa-lock me-2"></i>
            Ubah Password
        </a>
    </li>

    <li>
        <form method="POST" action="{{ route('logout') }}" id="logout-form">
            @csrf

            <a href="{{ route('logout') }}"
               class="menu-link menu-link_us-s"
               onclick="event.preventDefault();document.getElementById('logout-form').submit();">

                <i class="fa fa-sign-out me-2"></i>
                Keluar

            </a>
        </form>
    </li>

</ul>
