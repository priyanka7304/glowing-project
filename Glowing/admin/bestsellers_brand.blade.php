@extends('layout.admin')
@section('content')  
    

<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
    <!-- SweetAlert2 CSS (CDN) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- SweetAlert2 JS (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <body class="vertical-layout vertical-menu-modern boxicon-layout no-card-shadow 2-columns navbar-sticky footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- Start here Content -->
                    <!-- Scroll - horizontal and vertical table -->
                <section id="horizontal-vertical">
                    <div class="content-header row">
                        <div class="content-header-left col-12 mb-2 mt-1">
                        <div class="breadcrumbs-top">
                            <h5 class="content-header-title float-left pr-1 mb-0">View best seller brands</h5>
                            <div class="breadcrumb-wrapper d-none d-sm-block">
                            <ol class="breadcrumb p-0 mb-0 pl-1">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a>
                                </li>
                                <li class="breadcrumb-item active"><a href="{{ route('admin.bestsellers_brand') }}">View best seller brands</a>
                                </li>
                            </ol>
                            </div>
                        </div>
                        </div>
                    </div>
                   
                    <div class="row">
                        <div class="col-12">
                        <div class="card">
                            <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                <table class="table table-striped dataex-html5-selectors dataTable" id="myTable">
                                    <thead>
                                        <tr>
                                          <th>Brand</th>
                                          <th>Total Units Sold</th>
                                          <th>Total Sales</th>
                                          
                                          
                                        </tr>
                                      </thead>
                                      <tbody>
                                        @foreach($bestSellerBrands as $brand)
                                        <tr>
                                          <td class="py-1 line-ellipsis">
                                            <img src="{{ asset('storage/' . $brand->brand_logo) }}" alt="{{ $brand->bname }}" width="100">
                                            <span class="list-title">{{ $brand->bname }}</span>
                                          </td>
                                          <td class="py-1">
                                            <i class=" text-success align-middle mr-50"></i><span>{{ $brand->total_sold }}</span>
                                          </td>
                                          <td class="py-1">₹{{ $brand->total_revenue }}</td>
                                          
                                        </tr>
                                        @endforeach
                                      </tbody>
                                </table>
                                
                               
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </section>
        <!--/ Scroll - horizontal and vertical table -->

                <!-- End here Content -->

                </div>
            </div>
            </div>
        <!-- END: Content-->

            
   

        </div>
    </body>
         <script>
            $(document).ready(function() {
    /* Custom ordering */
    $('#myTable').dataTable({
        destroy: true,
        "aaSorting": [[1, "desc"]],
        "lengthMenu": [10, 25, 50, 100, 200, -1],
        dom: '<"dt-top-container"<l><"dt-center-in-div"B><f>r>t<ip>',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
    });

            });
    </script> 
    
</html>
    @endsection