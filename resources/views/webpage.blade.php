
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Website | Home</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #172033;
        }

        .navbar {
            background: #fff;
            padding: 18px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,.05);
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            color: #2563eb;
        }

        .nav-link {
            font-weight: 600;
            color: #475569;
            margin: 0 10px;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        .hero {
            padding: 65px 0;
        }

        .hero-content {
            padding: 35px 0;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 58px);
            font-weight: 800;
            line-height: 1.15;
            color: #172554;
        }

        .hero p {
            font-size: 17px;
            color: #64748b;
            line-height: 1.8;
        }

        .primary-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 13px 27px;
            border-radius: 8px;
            font-weight: 600;
        }

        .primary-btn:hover {
            background: #1d4ed8;
            color: white;
        }

        .hero-image img {
            height: 420px;
            width: 100%;
            object-fit: cover;
            border-radius: 22px;
        }

        .section-card {
            background: white;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 5px 25px rgba(0,0,0,.05);
        }

        .date-btn {
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #334155;
            padding: 9px 17px;
            border-radius: 8px;
            font-weight: 500;
        }

        .date-btn:hover,
        .date-btn.active {
            background: #2563eb;
            color: white;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        footer {
            background: #172554;
            color: white;
            padding: 25px 0;
            margin-top: 70px;
        }
    </style>
</head>

<body>
    <nav class="navbar md:navbar-expand bg-1">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" aria-hidden="true"></span>
    </button>
    <dialog class="drawer drawer-end" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
      <div class="drawer-header">
        <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
      </div>
      <div class="drawer-body mb-2 md:mb-0">
        <ul class="nav navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Link</a>
          </li>
          <li class="nav-item">
            <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
              Menu
            </button>
            <div class="menu">
              <a class="menu-item" href="#">Action</a>
              <a class="menu-item" href="#">Another action</a>
              <hr class="menu-divider">
              <a class="menu-item" href="#">Something else here</a>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link disabled" aria-disabled="true">Disabled</a>
          </li>
        </ul>
        <form class="hstack gap-2" role="search">
          <input class="form-control" type="search" placeholder="Search" aria-label="Search"/>
          <button class="btn-solid btn-icon theme-secondary" type="submit">
            <svg class="bi" width="16" height="16"><use href="#search" /></svg>
          </button>
        </form>
      </div>
    </dialog>
  </div>
</nav>

   <!-- CAROUSEL -->
            <div class="col-lg-6">
                <div id="mainCarousel"
                    class="carousel slide hero-image"
                    data-bs-ride="carousel">

                    <div class="carousel-indicators">
                        <button data-bs-target="#mainCarousel"
                            data-bs-slide-to="0" class="active"></button>
                        <button data-bs-target="#mainCarousel"
                            data-bs-slide-to="1"></button>
                        <button data-bs-target="#mainCarousel"
                            data-bs-slide-to="2"></button>
                    </div>

                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72"
                                alt="Modern office">
                        </div>

                        <div class="carousel-item">
                            <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2"
                                alt="Creative workspace">
                        </div>

                        <div class="carousel-item">
                            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c"
                                alt="Professional workspace">
                        </div>
                    </div>

                    <button class="carousel-control-prev"
                        type="button" data-bs-target="#mainCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>

                    <button class="carousel-control-next"
                        type="button" data-bs-target="#mainCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- SERVICES -->
<section class="py-5" id="services">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Services</h2>
            <p class="text-secondary">
                Professional solutions for your business.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="section-card h-100">
                    <h4 class="fw-bold">Web Design</h4>
                    <p class="text-secondary mb-0">
                        Modern and responsive website designs
                        for your business.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="section-card h-100">
                    <h4 class="fw-bold">Development</h4>
                    <p class="text-secondary mb-0">
                        Powerful web applications built with
                        modern technologies.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="section-card h-100">
                    <h4 class="fw-bold">Marketing</h4>
                    <p class="text-secondary mb-0">
                        Grow your online presence with
                        professional strategies.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DATE FILTER -->
<section class="py-4">
    <div class="container">
        <div class="section-card">
            <h4 class="fw-bold mb-2">Report Date Filter</h4>
            <p class="text-secondary">
                Select a date range to view your reports.
            </p>

            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Start Date</label>
                    <input type="date" class="form-control" id="startDate">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">End Date</label>
                    <input type="date" class="form-control" id="endDate">
                </div>

                <div class="col-md-4">
                    <button class="btn primary-btn w-100" id="applyFilter">
                        Apply Filter
                    </button>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button class="date-btn" data-days="0">Today</button>
                <button class="date-btn" data-days="7">Last 7 Days</button>
                <button class="date-btn" data-days="30">Last 30 Days</button>
            </div>

            <p id="filterResult" class="text-primary mt-3 mb-0"></p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer id="contact">
    <div class="container text-center">
        <h4 class="fw-bold">WebStudio.</h4>
        <p class="mb-0"> 2026 WebStudio. All Rights Reserved.</p>
    </div>
</footer>

<script>
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    const result = document.getElementById('filterResult');

    function formatDate(date) {
        return date.toISOString().split('T')[0];
    }

    document.querySelectorAll('[data-days]').forEach(button => {
        button.addEventListener('click', function () {
            const days = Number(this.dataset.days);
            const end = new Date();
            const start = new Date();

            start.setDate(start.getDate() - days);

            startDate.value = formatDate(start);
            endDate.value = formatDate(end);

            document.querySelectorAll('.date-btn')
                .forEach(btn => btn.classList.remove('active'));

            this.classList.add('active');
        });
    });

    document.getElementById('applyFilter').addEventListener('click', () => {
        if (!startDate.value || !endDate.value) {
            result.textContent = 'Please select both dates.';
            return;
        }

        if (startDate.value > endDate.value) {
            result.textContent = 'Start date cannot be after end date.';
            return;
        }

        result.textContent =
            `Selected: ${startDate.value} to ${endDate.value}`;
    });
</script>

</body>
</html>
