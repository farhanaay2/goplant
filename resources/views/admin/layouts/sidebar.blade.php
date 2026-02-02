<div class="menu">
    <h3 style="padding:12px 20px; margin:0; font-size:16px;">
        Menu Admin
    </h3>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    

    <a href="{{ route('admin.encyclopedia.index') }}"
       class="{{ request()->routeIs('admin.encyclopedia.*') ? 'active' : '' }}">
        Ensiklopedia
    </a>

    <a href="{{ route('admin.posts.index') }}"
       class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
        Postingan
    </a>

    <a href="{{ route('admin.forums.index') }}"
       class="{{ request()->routeIs('admin.forums.*') ? 'active' : '' }}">
        Forum Diskusi
    </a>

    <a href="{{ route('admin.reminders.index') }}"
       class="{{ request()->routeIs('admin.reminders.*') ? 'active' : '' }}">
        Pengingat
    </a>
</div>
