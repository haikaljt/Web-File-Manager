<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="btn-group mb-3">
                <button type="button" class="btn btn-danger btn-info" onclick="filtered_by()" title="Filtered by" style="font-size: 13px;">Filtered by</button>
            </div>
        </div>



        <div class="col-lg-12">
            <div class="mt-4">
                <!-- Tab navigation -->
                <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="custom-content-below-home-tab" data-toggle="pill" href="#custom-content-below-home" role="tab" aria-controls="custom-content-below-home" aria-selected="true"><i class="fas fa-grip-vertical text-red"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="custom-content-below-profile-tab" data-toggle="pill" href="#custom-content-below-profile" role="tab" aria-controls="custom-content-below-profile" aria-selected="false"><i class="fas fa-list text-red"></i></a>
                    </li>
                </ul>
                <!-- Tab content -->
                <div class="tab-content" id="custom-content-below-tabContent">
                    <div class="tab-pane fade show active" id="custom-content-below-home" role="tabpanel" aria-labelledby="custom-content-below-home-tab">

                        <div class="row" style="margin-bottom: 10px; margin-left: 2px; margin-top: 25px;">
                            <div class="col-lg-12">
                                <form action="#">
                                    <div class="input-group">
                                        <span class="input-group-append" style="width: 200px; position:relative">
                                            <input class="form-control rounded-3" type="search" value="" id="searchInput" placeholder="Search">
                                            <button class="btn  ms-n10 rounded-0 rounded-end" type="button" id="search" onclick="searchFile()" style="position: absolute; right:0;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search text-dark">
                                                    <circle cx="11" cy="11" r="8"></circle>
                                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                                </svg>
                                            </button>
                                        </span>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="mt-4 mb-6">
                            <div class="py-6">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="page-data"></div>
                                        <nav aria-label="Page navigation example">
                                            <ul class="pagination">
                                                <li onclick="prePage()" class="page-item page-list">
                                                    <a class="page-link text-danger" href="#" aria-label="Previous">
                                                        <span aria-hidden="true">Previous</span>
                                                        <span class="sr-only">Previous</span>
                                                    </a>
                                                </li>
                                                <li onclick="nextPage()" class="page-item">
                                                    <a class="page-link text-danger" href="#" aria-label="Next">
                                                        <span aria-hidden="true">Next</span>
                                                        <span class="sr-only">Next</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="custom-content-below-profile" role="tabpanel" aria-labelledby="custom-content-below-profile-tab">

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <div class="btn-group mb-3">
                                                    <button type="button" class="btn btn-danger btn-info" onclick="add_file()" style="font-size: 13px;" data-toggle="dropdown"><i class="fas fa-solid fa-plus mr-2"></i>Add File</button>
                                                </div>
                                            </div>
                                        </div>
                                        <table id="tabel_data" class="table table-bordered table-striped table-hover">
                                            <thead>
                                                <tr class="bg-red">
                                                    <th>Nama</th>
                                                    <th>Keterangan</th>
                                                    <th>Kategori</th>
                                                    <th>Periode</th>
                                                    <th>Divisi</th>
                                                    <th>Departemen</th>
                                                    <th>Owner</th>
                                                    <th><i class="fas fa-cog"></i></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="text" value="0" name="parent_id" id="parent_id" style="display: none;" />
                <input type="text" value="0" name="parent_id_before" id="parent_id_before" style="display: none;" />
            </div>
        </div>
    </div>
</div>

<?= $modal_filter ?>
<?= $modal_file ?>
<?= $this->endSection(); ?>