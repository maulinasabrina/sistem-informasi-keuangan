<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Sistem Keuangan - CV Sejahtera Kemasan</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.html">DASHBOARD</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">

                    <div class="nav">
                            <a class="nav-link" href="/dashboard">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Home
                            </a>

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Transaksi
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="/penjualan">Penjualan</a>
                                    <a class="nav-link" href="/pembelian">Pembelian</a>                
                                </nav>
                            </div>

                            <a class="nav-link collapsed" href="/bahan-baku">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Stok Bahan
                                <div class="sb-sidenav-collapse-arrow"></div>
                            </a>
                           
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <!-- resources/views/layouts/app.blade.php -->

                        @if(Auth::check())
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-danger">LOGOUT</button>
                            </form>
                        @endif

                    </div>
                </nav>
            </div>


            <!-- MAIN SECTION -->
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Sistem Keuangan </h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">CV Sejahtera Kemasan</li>
                        </ol>
                            
                        <div class="row">
                           

                            <div class="col-xl-4 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-header">
                                      Total Jatuh Tempo Penjualan Terdekat
                                    </div>
                                    <div class="card-body">
                                        <div class="card-heading d-flex justify-content-between">
                                            <h3 class="card-title">Rp. {{$harga}},-</h3>
                                            <button type="button" class="btn btn-dark"> {{$tanggal}}</button>
                                        </div>        
                                      <p class="card-text">{{$name}}</p>        
                                      <a href="/penjualan" class="btn btn-light">Lihat Detail</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-header">
                                      Total Penjualan Bulan Ini
                                    </div>
                                    <div class="card-body">
                                        <div class="card-heading d-flex justify-content-between">
                                            <h5 class="card-title">Bulan Ini</h5>                            
                                        </div>        
                                      <p class="card-text">Rp. {{$totalPenjualan}},-</p>        
                                      <a href="/penjualan" class="btn btn-light">Lihat Keseluruhan Data</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-header">
                                      Stok Bahan Baku Akan Habis (kurang dari 100KG)
                                    </div>
                                    <div class="card-body">
                                        <div class="card-heading d-flex justify-content-between">
                                            <h4 class="card-title">{{$stok_warning}}</h4>
                                        </div>        
                                      <p class="card-text">jenis bahan kosong</p>        
                                      <a href="/bahan-baku" class="btn btn-light">Lihat Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                             
                                           
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</html>
