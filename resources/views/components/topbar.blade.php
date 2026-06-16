<div class="top-bar">
    <input type="text" placeholder="Type here...">
    <div class="user-menu">
        <span style="color: #666; font-size: 0.875rem;">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt"></i> Sign Out</button>
        </form>
    </div>
</div>
