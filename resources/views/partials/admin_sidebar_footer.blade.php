            <div class="sidebar__footer">
                <div class="sidebar__footer_main">
                    <span class="sidebar__footer_icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <span class="sidebar__footer_text sidebar__footer_text--email" title="{{ session('admin_email', 'Admin') }}">{{ session('admin_email', 'Admin') }}</span>
                </div>
                <form class="sidebar__logout" method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar__logout_btn" aria-label="Log out">Log out</button>
                </form>
            </div>
