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
            <!-- KASI BUTTON LOGOUT -->

            <!-- MAIN SECTION -->
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Penjualan</h1>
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
                                            <h3 class="card-title">Rp. harga,-</h3>
                                            <button type="button" class="btn btn-dark"> tanggal</button>
                                        </div>        
                                      <p class="card-text">namaPerusahaan</p>        
                                      <!-- <a href="/penjualan" class="btn btn-light">Lihat Detail</a> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-header">
                                      Total Jatuh Tempo Penjualan Yang Belum Dibayar
                                    </div>
                                    <div class="card-body">
                                        <div class="card-heading d-flex justify-content-between">
                                            <h4 class="card-title">10</h4>
                                        </div>        
                                      <p class="card-text">penjualan belum terbayar</p>        
                                      <!-- <a href="#" class="btn btn-light">Lihat Detail</a> -->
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
                                      <p class="card-text">Rp.totalPenjualan,-</p>        
                                      
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- TABEL -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-penjualan">Tambah Data Penjualan</a>                     
                            </div>
                            
                            <div class="card-body" id="iframe">

                                <table id="datatablesSimple">
                                    <div class="tab-content" id="ex1-content">
                                    
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Nomor Nota</th>
                                            <th>Nama Pembeli </th>
                                            <th>Jatuh Tempo </th>
                                            <th>Total </th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($data as $dt)
                                        <tr>
                                            <td>{{ $dt->created_at }}</td>
                                            <td>{{ $dt['nomor_nota'] }}</td>
                                            <td>{{ $dt['nama'] }}</td>
                                            <td>{{ $dt['jatuh_tempo'] }}</td>
                                            <td>Rp. {{ $dt['harga_total'] }}</td>
                                            <td><button type="button" class="btn btn-outline-danger">{{$dt['status'] }}</button></td>
                                            <td>
                                         
                                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal-{{ $dt->id }} " data-id="{{ $dt-> id}}" >Detail</button>
                                                <button type="button" name="edit" class="btn btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#edit-{{ $dt-> id}}">
                                                    Edit
                                                </button>
                                                <a href="/hapus-jual/{{ $dt->id }}">
                                                    <button type="button" name="delete" class="btn btn-danger">
                                                        Hapus
                                                    </button>
                                                </a>
                                                
                                            </td>
                                        </tr>
                                    @endforeach
                                        <tr>                                          
                                            <td> TOTAL</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>{{'Rp. ' . $total_penjualan }}</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                                                                                                                   
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                     <!-- MODAL TAMBAH -->
                            <div class="modal fade" id="add-penjualan" tabindex="-1" aria-labelledby="add-penjualan" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Tambah Data Penjualan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            
                                    <!-- MODAL BODY -->
                                            <div class="modal-body">
                                                <form action="/tambah" method="POST">   
                                                @csrf 
                                                    <div class="form-group mt-4">
                                                        <label>Nomor Nota</label>
                                                        <br />
                                                        <input type="text" id="nomor_nota" class="form-control" name="nomor_nota" />
                                                    </div>

                                                    <div class="form-group mt-4">
                                                        <label>Nama Pembeli</label>
                                                        <br />
                                                        <input type="text" id="nama" class="form-control" name="nama" />
                                                    </div>


                                                    <div class="form-group mt-4">
                                                        <label>Jatuh Tempo</label>
                                                        <br />
                                                        <input type="date" id="jatuh_tempo" class="form-control" name="jatuh_tempo" />
                                                    </div>

                                                    <div class="form-group mt-4">
                                                        <label>Nama Barang</label>
                                                        <br />
                                                        <input type="text" id="nama_barang" class="form-control" name="nama_barang" />
                                                    </div>
                                                    
                                                    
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
                                                        <label>Jumlah Bahan Terpakai (kg)</label>
                                                        <br />
                                                        <input type="text" id="bahan_terpakai" class="form-control" name="bahan_terpakai" />
                                                    </div>


                                                    <div class="form-group mt-4">
                                                        <label>Harga Satuan</label>
                                                        <br />
                                                        <input type="text" id="harga" class="form-control" name="harga" />
                                                    </div>

                                                    <div class="form-group mt-4">
                                                        <label>QTY</label>
                                                        <br />
                                                        <input type="text" id="qty" class="form-control" name="qty" />
                                                    </div>

                                                    <div class="form-group mt-4">
                                                        <label>Status</label>
                                                        <br />
                                                        <input type="text" id="status" class="form-control" name="status"  />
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
                        
                            <!-- MODAL DETAIL -->
                            @foreach ($data as $dt)
                            <div class="modal fade" id="modal-{{ $dt->id }}" tabindex="-1" aria-labelledby="add-obat" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">

                                         
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Detail Data Penjualan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>

                                            <!-- Modal Body -->
                                            <div class="modal-body">
                                            <table table class="table table-bordered">
                               
                                                    
                                                    <thead>
                                                        <tr>
                                                            <th>Tanggal</th>
                                                            <th>Nomor Nota</th>
                                                            <th>Nama Pembeli</th>
                                                            <th>Jatuh Tempo </th>
                                                            <th>Nama Barang </th>
                                                            <th>QTY </th>
                                                            <th>Nama Bahan </th>
                                                            <th>Jumlah Bahan Terpakai (KG)</th>
                                                            <th>Harga Satuan </th>
                                                            <th>Total </th>
                                                            <th>Status</th>
                                                        
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                    
                                                            <td>{{ $dt->created_at }}</td>
                                                            <td>{{ $dt['nomor_nota'] }}</td>
                                                            <td>{{ $dt['nama'] }}</td>
                                                            <td>{{ $dt['jatuh_tempo'] }}</td>
                                                            <td>{{ $dt['nama_barang'] }}</td>
                                                            <td>{{ $dt['qty'] }}</td>
                                                            <td>{{ $dt['penjualan']['nama_bahan'] }}</td>
                                                            <td>{{ $dt['bahan_terpakai'] }}</td>
                                                            <td>{{ $dt['harga'] }}</td>
                                                            <td>Rp. {{ $dt['harga_total'] }}</td>
                                                            <td><button type="button" class="btn btn-outline-danger">{{ $dt['status'] }}</button></td>  
                                                        </tr>
                                                      
                                                                                                                          
                                                    </tbody>
                                                </table>



                                            </div>

                                            <!-- Modal Footer -->
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Close
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        
                        <!-- MODAL TAMBAH -->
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
                                                        <label>Nomor Nota</label>
                                                        <br />
                                                        <input type="text" id="nomor_nota" class="form-control" name="nomor_nota" value="{{ $dt-> nomor_nota}}" />
                                                    </div>

                                                    <div class="form-group mt-4">
                                                        <label>Nama Pembeli</label>
                                                        <br />
                                                        <input type="text" id="nama" class="form-control" name="nama" value="{{ $dt-> nama}}"/>
                                                    </div>


                                                    <div class="form-group mt-4">
                                                        <label>Jatuh Tempo</label>
                                                        <br />
                                                        <input type="date" id="jatuh_tempo" class="form-control" name="jatuh_tempo" value="{{ $dt-> jatuh_tempo}}"/>
                                                    </div>

                                                    <div class="form-group mt-4">
                                                        <label>Nama Barang</label>
                                                        <br />
                                                        <input type="text" id="nama_barang" class="form-control" name="nama_barang" value="{{ $dt-> nama_barang}}" />
                                                    </div>
                                                    
                                                    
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
                                                        <label>Jumlah Bahan Terpakai (kg)</label>
                                                        <br />
                                                        <input type="text" id="bahan_terpakai" class="form-control" name="bahan_terpakai" value="{{ $dt-> bahan_terpakai}}" />
                                                    </div>


                                                    <div class="form-group mt-4">
                                                        <label>Harga Satuan</label>
                                                        <br />
                                                        <input type="text" id="harga" class="form-control" name="harga" value="{{ $dt-> harga}}" />
                                                    </div>

                                                    <div class="form-group mt-4">
                                                        <label>QTY</label>
                                                        <br />
                                                        <input type="text" id="qty" class="form-control" name="qty" value="{{ $dt-> harga}}" />
                                                    </div>

                                                    <div class="form-group mt-4">
                                                        <label>Status</label>
                                                        <br />
                                                        <input type="text" id="status" class="form-control" name="status"  value="{{ $dt-> status}}" />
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
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    </body>
</html>
