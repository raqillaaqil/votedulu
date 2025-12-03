<div class="col-md-3 col-lg-2 d-md-block sidebar collapse bg-dark">
    <div class="position-sticky pt-3">
        <h5 class="text-white px-3">Sistem Voting</h5>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('user.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('user.polling-management') }}">
                    <i class="bi bi-bar-chart me-2"></i>
                    Polling Management
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('user.reset-password') }}">
                    <i class="bi bi-key me-2"></i>
                    Reset Password
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('user.profile') }}">
                    <i class="bi bi-person-circle me-2"></i>
                    Profil Saya
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </a>
            </li>
        </ul>
    </div>
</div>