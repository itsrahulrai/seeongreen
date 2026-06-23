<x-app-layout>
    <div class="py-4 bg-light">
        <div class="container-fluid">
            <div class="row min-vh-100">

                <!-- Sidebar -->

                @include('admin-sidebar')

                <!-- Main content -->
                <main class="col-12 col-md-9 col-lg-10 p-4">
                    <h4 class="mb-4 text-dark fw-bold">Welcome, {{ Auth::user()->name }}!</h4>

                    <div class="row g-4">
                        <!-- Categories Card -->
                        <div class="col-12 col-md-6 col-lg-4">
                          <div class="card dashboard-card card-categories shadow-sm rounded-3 h-100 border-0">
                                <div class="card-body text-center">
                                    <div class="icon-circle categories-icon mb-3">
                                        <i class="bi bi-folder-fill fs-3"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark">Categories</h5>
                                    <p class="text-muted mb-3"><span class="counter">{{ \App\Models\Category::count() }}</span> total</p>
                                    <div class="d-flex flex-column gap-2">
                                        <a href="{{route('categories.index')}}" class="btn btn-outline-gold btn-sm">View All</a>
                                        <a href="{{route('categories.create')}}" class="btn btn-gold btn-sm">Add New</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                          <!-- Blogs Card -->
                        <div class="col-12 col-md-6 col-lg-4">
                           <div class="card dashboard-card card-blogs shadow-sm rounded-3 h-100 border-0">
                                <div class="card-body text-center">
                                    <div class="icon-circle blogs-icon mb-3">
                                        <i class="bi bi-journal-richtext fs-3"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark">Blogs</h5>
                                    <p class="text-muted mb-3"><span class="counter">{{ \App\Models\Blog::count() }}</span> total</p>
                                    <div class="d-flex flex-column gap-2">
                                        <a href="{{route('admin.blogs.index')}}" class="btn btn-outline-gold btn-sm">View All</a>
                                        <a href="{{route('admin.blogs.create')}}" class="btn btn-gold btn-sm">Add New</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Pages Card -->

                        <div class="col-12 col-md-6 col-lg-4">
                          <div class="card dashboard-card card-pages shadow-sm rounded-3 h-100 border-0">
                                <div class="card-body text-center">
                                    <div class="icon-circle testimonials-icon mb-3">
                                        <i class="bi bi-chat-left-quote fs-3"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark">Pages</h5>
                                    <p class="text-muted mb-3"><span class="counter">{{ \App\Models\Page::count() }}</span> total</p>
                                    <div class="d-flex flex-column gap-2">
                                        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-gold btn-sm">View All</a>
                                        <a href="{{ route('admin.pages.create') }}" class="btn btn-gold btn-sm">Add New</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>

<style>
 /* Dashboard Background */
body {
    background: #f4f9ff;
}

/* Cards */
.dashboard-card {
    background: rgba(255,255,255,0.95);
    border: none !important;
    border-radius: 20px;
    overflow: hidden;
    position: relative;
    transition: .4s;
}

.dashboard-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
}

/* Individual Card Colors */
.card-categories::before {
    background: linear-gradient(90deg,#0A5BD8,#4A90FF);
}

.card-blogs::before {
    background: linear-gradient(90deg,#22A447,#57D879);
}

.card-pages::before {
    background: linear-gradient(90deg,#F5B400,#FFD44D);
}

.dashboard-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,.08);
}

/* Icon Circle */
.icon-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    color: #fff;
    transition: .4s;
}

.categories-icon {
    background: linear-gradient(135deg,#0A5BD8,#4A90FF);
}

.blogs-icon {
    background: linear-gradient(135deg,#22A447,#57D879);
}

.testimonials-icon {
    background: linear-gradient(135deg,#F5B400,#FFD44D);
}

.dashboard-card:hover .icon-circle {
    transform: scale(1.1) rotate(10deg);
}

/* Heading */
.dashboard-card h5 {
    color: #1E293B;
    font-weight: 700;
}

/* Counter */
.counter {
    font-size: 2rem;
    font-weight: 700;
    color: #0A5BD8;
}

/* Text */
.text-muted {
    color: #64748B !important;
}

/* Buttons */
.btn-gold {
    background: linear-gradient(90deg,#0A5BD8,#22A447);
    border: none;
    color: #fff !important;
    border-radius: 12px;
    padding: 10px 20px;
    font-weight: 600;
    transition: .3s;
}

.btn-gold:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(10,91,216,.2);
}

/* Outline Button */
.btn-outline-gold {
    border: 2px solid #0A5BD8;
    color: #0A5BD8;
    background: #fff;
    border-radius: 12px;
    padding: 10px 20px;
    font-weight: 600;
    transition: .3s;
}

.btn-outline-gold:hover {
    background: #0A5BD8;
    color: #fff !important;
}

/* Welcome Text */
h4 {
    font-weight: 700;
    color: #1E3A8A;
}

/* Responsive */
@media(max-width:768px){

    .dashboard-card{
        margin-bottom:20px;
    }

    .icon-circle{
        width:65px;
        height:65px;
    }

    .counter{
        font-size:1.6rem;
    }
}
</style>

<script>
    // Simple counter animation
    document.querySelectorAll('.counter').forEach(counter => {
        const updateCount = () => {
            const target = +counter.innerText;
            let count = 0;
            const increment = target / 50;
            const update = () => {
                count += increment;
                if (count < target) {
                    counter.innerText = Math.floor(count);
                    requestAnimationFrame(update);
                } else {
                    counter.innerText = target;
                }
            };
            update();
        };
        updateCount();
    });
</script>