<!-- Sidebar -->
<nav class="col-12 col-md-3 col-lg-2 offcanvas-md offcanvas-start sidebar vh-100 p-0" id="sidebarOffcanvas">

    <div class="offcanvas-header d-md-none border-bottom" style="background-color:#ffffff;">
        <h5 class="offcanvas-title text-dark">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="d-flex flex-column justify-content-between h-100" style="background-color:#ffffff;">

        <!-- Menu Items -->
        <ul class="nav flex-column mt-3 px-2 gap-2">

            <!-- Dashboard -->
            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                    class="nav-link d-flex align-items-center gap-2 sidebar-link 
                   {{ request()->routeIs('dashboard') ? 'active-link' : '' }}">
                    <i class="bi bi-speedometer2 fs-5"></i> Dashboard
                </a>
            </li>

            <!-- Add Category -->
            <li class="nav-item">
                <a href="{{ route('categories.create') }}"
                    class="nav-link d-flex align-items-center gap-2 sidebar-link 
                   {{ request()->routeIs('categories.create') ? 'active-link' : '' }}">
                    <i class="bi bi-grid fs-5"></i> Add Category
                </a>
            </li>

            <!-- All Category -->
            <li class="nav-item">
                <a href="{{ route('categories.index') }}"
                    class="nav-link d-flex align-items-center gap-2 sidebar-link 
                   {{ request()->routeIs('categories.index') ? 'active-link' : '' }}">
                    <i class="bi bi-list-ul fs-5"></i> All Category
                </a>
            </li>

            <!-- Add Blog -->
            <li class="nav-item">
                <a href="{{ route('admin.blogs.create') }}"
                    class="nav-link d-flex align-items-center gap-2 sidebar-link 
                   {{ request()->routeIs('admin.blogs.create') ? 'active-link' : '' }}">
                    <i class="bi bi-file-earmark-plus fs-5"></i> Add Blog
                </a>
            </li>

            <!-- All Blogs -->
            <li class="nav-item">
                <a href="{{ route('admin.blogs.index') }}"
                    class="nav-link d-flex align-items-center gap-2 sidebar-link 
                   {{ request()->routeIs('admin.blogs.index') ? 'active-link' : '' }}">
                    <i class="bi bi-journal-text fs-5"></i> All Blogs
                </a>
            </li>
            <!-- Pages -->
            <li class="nav-item">
                <a href="{{ route('admin.pages.index') }}"
                    class="nav-link d-flex align-items-center gap-2 sidebar-link 
                   {{ request()->routeIs('admin.pages.index') ? 'active-link' : '' }}">
                    <i class="bi bi-journal-text fs-5"></i> Pages
                </a>
            </li>

             <li class="nav-item">
                <a href="{{ route('admin.case-studies.index') }}"
                    class="nav-link d-flex align-items-center gap-2 sidebar-link 
                   {{ request()->routeIs('admin.pages.index') ? 'active-link' : '' }}">
                    <i class="bi bi-journal-text fs-5"></i> Case Study 
                </a>
            </li>




            <!-- Gallery -->
            <!-- <li class="nav-item">
                <a href="{{ route('admin.gallery.index') }}"
                   class="nav-link d-flex align-items-center gap-2 sidebar-link 
                   {{ request()->routeIs('admin.gallery.index') ? 'active-link' : '' }}">
                    <i class="bi bi-images fs-5"></i> Gallery
                </a>
            </li> -->



        </ul>

    </div>
</nav>


<link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root{
    --primary-blue:#0A5BD8;
    --primary-green:#22A447;
    --accent-yellow:#F5B400;
    --text-color:#1E3A8A;
    --sidebar-bg:#ffffff;
    --border-color:#E8ECF2;
}

/* Sidebar */
.sidebar{
    font-family:'Rubik',sans-serif;
    background:var(--sidebar-bg);
    border-right:1px solid var(--border-color);
    overflow-y:auto;
    transition:.3s;
}

/* Scrollbar */
.sidebar::-webkit-scrollbar{
    width:5px;
}

.sidebar::-webkit-scrollbar-thumb{
    background:var(--primary-blue);
    border-radius:20px;
}

/* Menu */
.sidebar .nav{
    gap:8px;
}

/* Links */
.sidebar-link{
    position:relative;
    display:flex;
    align-items:center;
    gap:12px;
    color:var(--text-color);
    padding:14px 18px;
    border-radius:14px;
    font-size:15px;
    font-weight:500;
    text-decoration:none;
    transition:all .35s ease;
}

/* Icons */
.sidebar-link i{
    color:var(--primary-blue);
    font-size:18px;
    transition:.3s;
}

/* Hover */
.sidebar-link:hover{
    background:linear-gradient(90deg,var(--primary-blue),var(--primary-green));
    color:#fff !important;
    transform:translateX(5px);
    box-shadow:0 10px 25px rgba(10,91,216,.18);
}

.sidebar-link:hover i{
    color:#fff;
    transform:translateX(3px);
}

/* Active */
.sidebar-link.active-link{
    background:linear-gradient(90deg,var(--primary-blue),var(--primary-green));
    color:#fff !important;
    font-weight:600;
    box-shadow:0 10px 25px rgba(10,91,216,.22);
}

.sidebar-link.active-link i{
    color:#fff;
}

/* Left Highlight */
.sidebar-link.active-link::before{
    content:"";
    position:absolute;
    left:0;
    top:8px;
    bottom:8px;
    width:4px;
    border-radius:20px;
    background:var(--accent-yellow);
}

/* Logo Area */
.logo-section{
    padding:20px 15px;
    border-bottom:1px solid #edf2f7;
    text-align:center;
}

.logo-section img{
    max-width:150px;
}

/* Logout Button */
.logout-btn{
    background:linear-gradient(90deg,var(--primary-blue),var(--primary-green));
    color:#fff !important;
    border:none;
    border-radius:14px;
    padding:12px;
    font-weight:600;
    transition:.3s;
}

.logout-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(10,91,216,.25);
}

/* Offcanvas Header */
.offcanvas-header{
    background:#fff;
    border-bottom:1px solid #edf2f7;
}

/* Mobile */
@media (max-width:767px){

    .sidebar{
        width:280px !important;
        height:100vh;
        overflow-y:auto;
    }

    .sidebar-link{
        padding:13px 16px;
        font-size:14px;
    }

    .sidebar-link i{
        font-size:17px;
    }

}

/* Tablet */
@media (min-width:768px) and (max-width:991px){

    .sidebar{
        width:260px;
    }

    .sidebar-link{
        padding:13px 16px;
        font-size:14px;
    }

}

/* Desktop */
@media (min-width:992px){

    .sidebar{
        width:260px;
    }

}

/* Smooth animation */
.nav-item{
    animation:fadeIn .4s ease;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(10px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* Nice card effect */
.sidebar-link{
    border:1px solid transparent;
}

.sidebar-link:hover,
.sidebar-link.active-link{
    border-color:rgba(255,255,255,.15);
}

/* Optional soft background */
body{
    background:#F5F9FF;
}
</style>
