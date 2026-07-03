<style>
.sidebar {
    width: 300px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: #C95F9E;
    padding: 40px 25px;
    color: white;
}

.content {
    margin-left: 320px;
    padding: 40px;
}

.profile-box {
    background: white;
    color: #333;
    padding: 20px;
    border-radius: 15px;
    margin-top: 30px;
    margin-bottom: 40px;
}

.profile-box h5 {
    margin-bottom: 10px;
    font-weight: bold;
}

.profile-box p {
    margin-bottom: 5px;
    font-size: 14px;
}

.btn-logout {
    background-color: #D16BA5;
    color: white;
    border: none;
    border-radius: 25px;
    padding: 10px 30px;
    font-weight: 600;
    width: 180px;
    margin-top: 20px;
    cursor: pointer; /* Menambahkan pointer aktif saat hover */
    transition: background 0.3s;
}

.btn-logout:hover {
    background-color: #b84f8b; /* Efek sedikit gelap saat di-hover */
}
</style>

<div class="sidebar">
    <h2>Digital Library</h2>

    <div class="profile-box">
        <h5>{{ Auth::user()->name }}</h5>
        <p>{{ Auth::user()->email }}</p>
        <small>User</small>
    </div>

    <form action="{{ route('logout') }}" method="POST" style="padding: 15px;">
        @csrf
        <button type="submit" style="width:100%; background:none; border:none; color:#e04343; text-align:left; font-size:16px; cursor:pointer;">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </form>
</div>