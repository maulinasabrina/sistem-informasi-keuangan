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
                        <h1 class="mt-4">Pembelian</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">CV Sejahtera Kemasan</li>
                        </ol>


                        <!-- TABEL -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-pembelian">Tambah Pembelian</a>                                        
                            </div>
                            
                            
                            <div class="card-body">
                               
                                <table id="datatablesSimple">
                                    <div class="tab-content" id="ex1-content">
                                       
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Nama Bahan</th>
                                            <th>Jumlah Pembelian (pcs)</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                        
                                    @foreach ($data as $dt)
                                    <tr>
                                   
                                        <td scope="row">{{ $loop->iteration }}</td>                                       
                                        <td>{{ $dt->created_at }}</td>                                       
                                        <td>{{ $dt['bahan']['nama_bahan'] }}</td>
                                        <td>{{ $dt['jumlah_pembelian'] }}</td>
                                        <td>
                                                <button type="button" name="edit" class="btn btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#edit-{{ $dt-> id}}">
                                                    Edit
                                                </button>
                                                <a href="/hapus-beli/{{ $dt->id }}">
                                                    <button type="button" name="delete" class="btn btn-danger">
                                                        Hapus
                                                    </button>
                                                </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                                                                           
                                    </tbody>
                                </table>
                                
                            </div>
                        </div>
                    </div>

                       <!-- MODAL TAMBAH -->
                       <div class="modal fade" id="add-pembelian" tabindex="-1" aria-labelledby="add-pembelian" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Tambah Data Pembelian</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            
                                    <!-- MODAL BODY -->
                                            <div class="modal-body">
                                                <form action="/tambah-pembelian" method="POST">   
                                                    @csrf
                                                    <div class="form-group">
                                                        <label>Nama Bahan</label>
                                                        <br />
                                                        <select class="form-select" aria-label="nama_bahan" name="id_bahan">
                                                        @foreach ($dataBahan as $dd)
                                                        <option value={{ $dd->id }}>{{ $dd->nama_bahan }}</option>
                                                        @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="form-group mt-4">
                                                        <label>Jumlah Pembelian (KG)</label>
                                                        <br />
                                                        <input type="text" class="form-control" name="jumlah_pembelian" />
                                                    </div>
                                                   
                                            </div>

                                    <!-- MODAL FOOTER -->
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Close
                                                </button>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                                </form>
                                        </div>
                                    </div>
                            </div>

        
                        
                        <!-- MODAL EDIT -->
                        @foreach ($data as $dt)
                        <div class="modal fade" id="edit-{{ $dt->id}}" tabindex="-1" aria-labelledby="add-penjualan" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Edit Data Penjualan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            
                                    <!-- MODAL BODY -->
                                            <div class="modal-body">
                                                <form action="/edit" method="GET">   
                                                @csrf 
                                                    <div class="form-group mt-4">
                                                        <label>Nama Bahan</label>
                                                        <br />
                                                        <select class="form-select" aria-label="nama_bahan" name="id_bahan">
                                                        @foreach ($dataBahan as $dd)
                                                        <option value={{ $dd->id }}>{{ $dd->nama_bahan }}</option>
                                                        @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="form-group mt-4">
                                                        <label>Jumlah Pembelian</label>
                                                        <br />
                                                        <input type="text" id="jumlah_pembelian" class="form-control" name="jumlah_pembelian" value="{{ $dt-> jumlah_pembelian}}" />
                                                    </div>

                                                   
                                            </div>

                                    <!-- MODAL FOOTER -->
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Close
                                                </button>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                                </form>
                                        </div>
                                    </div>
                            </div>
                            @endforeach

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
