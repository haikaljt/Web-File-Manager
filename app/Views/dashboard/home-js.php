<script type="text/javascript">
    var save_method; //for save method string
    var table;
    var table_recent_file;
    var file;
    var param_id_parent;
    var param_searchinput;

    $(document).ready(function() {
        getDataFile();
        $('#searchInput').unbind().keyup(function() {
            getDataFile();
        });
    });

    function searchFile() {
        getDataFile();

    }

    $(document).ready(function() {

        FilePond.registerPlugin(
            FilePondPluginImagePreview,
            FilePondPluginImageExifOrientation,
            FilePondPluginFileValidateSize,
            FilePondPluginFileEncode,
            FilePondPluginImageEdit,
            FilePondPluginFileValidateType,
            FilePondPluginImageCrop,
            FilePondPluginImageResize,
            FilePondPluginImageTransform,
            FilePondPluginFilePoster
        );

        file = FilePond.create(
            document.querySelector('#file'), {
                labelIdle: `Drag & Drop your picture or <span class="filepond--label-action"> Browse </span>`,
                allowMultiple: false,
                instantUpload: false,
                allowProcess: false

            });

        table = $("#tabel_data").DataTable({
            "responsive": true,
            "autoWidth": false,
            "language": {
                "sEmptyTable": "Data Belum Ada"
            },
            "processing": true, //Feature control the processing indicator.
            "serverSide": true, //Feature control DataTables' server-side processing mode.
            "order": [], //Initial no order.

            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?php echo base_url('file_ajax_list') ?>",
                "type": "POST",
                "data": function(d) {
                    d.id_parent = $('#parent_id').val();
                    d.filter_category = $('#filter_category').val();
                    d.filter_type_file = $('#filter_type_file').val();
                    d.filter_periode = $('#filter_periode').val();
                    d.filter_user_created = $('#filter_user_created').val();
                }
            },
            //Set column definition initialisation properties.
            "columnDefs": [{
                    "targets": ["_all"],
                    "className": 'text-center',
                    "searchable": true
                },
                {
                    "targets": [-1], //last column
                    "render": function(data, type, row) {
                        return "<div class=\"d-inline mx-1\"><a class=\"btn btn-sm btn-warning\" href=\"javascript:void(0)\" title=\"Edit\" onclick=\"edit(" + row[7] + ")\"><i class=\"fas fa-edit\"></i></a></div><div class=\"d-inline mx-1\"><a class=\"btn btn-sm btn-danger\" href=\"javascript:void(0)\" title=\"Delete\"  onclick=\"deldata(" + row[7] + ")\"><i class=\"fas fa-trash\"></a></div>"
                    },
                    "orderable": false, //set not orderable
                    "searchable": false
                },
                {
                    "targets": [0], //last column
                    "render": function(data, type, row) {

                        var param_icon = "far fa-file";
                        if (row[8] === 'csv' || row[8] === 'xlsx' || row[8] === 'xls') {
                            param_icon = "far fa-file-excel text-dark";
                        } else if (row[8] === 'doc' || row[8] === 'docx') {
                            param_icon = "far fa-file-word text-dark";
                        } else if (row[8] === 'ppt' || row[8] === 'pptx') {
                            param_icon = "far fa-file-powerpoint text-dark";
                        } else if (row[8] === 'pdf') {
                            param_icon = "far fa-file-pdf text-dark";
                        }

                        return "<a class=\"text-dark\" href=\"javascript:void(0)\" title=\"download\" onclick=\"download_data(" + row[0] + ")\"><i class=\"" + param_icon + " mr-2\"></i> " + row[0] + "." + row[8] + "</a>";

                    }
                },
                {
                    "searchable": true,
                    "orderable": false,
                    "targets": 0
                }
            ],
        });

        $("input").change(function() {
            $(this).parent().parent().removeClass('has-error');
            $(this).next().empty();
            $(this).removeClass('is-invalid');
        });
        $("textarea").change(function() {
            $(this).parent().parent().removeClass('has-error');
            $(this).next().empty();
            $(this).removeClass('is-invalid');
        });
        $("select").change(function() {
            $(this).parent().parent().removeClass('has-error');
            $(this).next().empty();
            $(this).removeClass('is-invalid');
        });

        getDataFile();

    });

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });

    function reload_table() {
        table.ajax.reload(null, false); //reload datatable ajax 
    }


    function go_to(id) {
        if (id === 0) {
            $('#section_parent').hide();
        } else {
            $('#section_parent').show();
        }
        $('#parent_id').val(id);
        getDataFile(id);
        table.draw();
        console.log('parent ' + $('#parent_id').val())
    }

    function go_to_btn() {
        var params = $('#parent_id').val();

        $.ajax({
            url: "<?php echo site_url('dashboard/edit') ?>/" + params,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                if (data.id_parent === '0') {
                    $('#section_parent').hide();
                } else {
                    $('#section_parent').show();
                }

                $('#parent_id').val(data.id_parent);
                table.draw();
                getDataFile(data.id_parent);
                console.log('parent ' + $('#parent_id').val())
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }

    function download_data(id) {
        $.ajax({
            url: "<?php echo site_url('manage/edit') ?>/" + id,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                // Nama file yang akan diunduh
                var fileName = data.file; // Ubah sesuai nama file yang ada di direktori

                // Path ke file yang akan diunduh
                var filePath = "<?= base_url() ?>uploads/file/" + fileName; // Ubah sesuai path ke file di server

                // Membuat elemen <a> secara dinamis
                var link = $("<a>")
                    .attr("href", filePath)
                    .attr("download", fileName);

                // Menambahkan elemen <a> ke dalam DOM
                $("body").append(link);

                // Memicu klik pada elemen <a> untuk memulai unduhan
                link[0].click();

                // Menghapus elemen <a> dari DOM setelah selesai
                link.remove();

            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }

    function filtered_by() {
        $('#form')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string

        $('.section_file').show();

        $('#label_name').text('Nama File');
        $('[name="type"]').val('file');
        $('[name="id_parent"]').val($('#parent_id').val());
        $('[name="method"]').val('add');
        $('#modal_form_filter').modal('show'); // show bootstrap modal
        $('.modal-title').text('Filter'); // Set Title to Bootstrap modal title        
    }

    function filter() {
        table.draw();
        getDataFile();
        $('#modal_form_filter').modal('hide');
    }

    function clear_filter() {
        $('#form_filter')[0].reset(); // Reset the form
        table.draw();
        getDataFile();
        $('#modal_form_filter').modal('hide');
    }

    

    function add_file() {
        save_method = 'add';
        $('#form')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string

        $('.section_file').show();

        $('#label_name').text('Nama File');
        $('[name="type"]').val('file');
        $('[name="method"]').val('add');
        $('#modal_form_file').modal('show'); // show bootstrap modal
        $('.modal-title').text('Add File'); // Set Title to Bootstrap modal title        
    }

    function edit(id) {
        save_method = 'update';
        $('#form')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('.section_file').show();

        $('[name="method"]').val('edit');
        //Ajax Load data from ajax
        $.ajax({
            url: "<?php echo site_url('dashboard/edit') ?>/" + id,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $('[name="id"]').val(data.id);
                $('[name="nama"]').val(data.nama);
                $('[name="keterangan"]').val(data.keterangan);
                $('[name="periode"]').val(data.periode);
                $('[name="category"]').val(data.category);
                $('[name="divisi"]').val(data.divisi);
                $('[name="departemen"]').val(data.departemen);
                $('[name="user_created"]').val(data.user_created);
                

                if (data.file != null) {
                    file.setOptions({
                        filePosterMaxHeight: '200px',
                        onupdatefiles: () => {
                            document.querySelectorAll('.filepond--file-info-sub').forEach(element => {
                                element.style.display = 'none';
                            });
                        },
                        files: [{
                            // the server file reference
                            source: "<?= base_url() ?>uploads/file/" + data.file,
                            // set type to local to indicate an already uploaded file
                            options: {
                                type: "local",
                                // stub file information
                                file: {
                                    name: data.file,
                                    size: 2000000,
                                    type: "image/jpeg",
                                },
                                // pass poster property
                                metadata: {
                                    poster: "<?= base_url() ?>uploads/file/" + data.file,
                                },
                            },
                        }]
                    });
                }

                $('#modal_form_file').modal('show'); // Show file modal
                $('.modal-title').text('Ubah File'); // Set title to Bootstrap modal title for file

            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function save() {
        $('#btnSave').text('saving...'); // Change button text
        $('#btnSave').attr('disabled', true); // Disable button

        var url = "<?php echo site_url('/dashboard/save') ?>";
        var formdata = new FormData($('#form')[0]);

        // Append FilePond files into the form data
        pondFiles = file.getFiles();
        for (var i = 0; i < pondFiles.length; i++) {
            formdata.append('file', pondFiles[i].file);
        }

        $.ajax({
            url: url,
            type: "POST",
            data: formdata,
            dataType: "JSON",
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                var toastType = 'success';
                var toastTitle = '';

                if (data.status) {

                    if (save_method == 'add') {
                        toastTitle = 'Berhasil Disimpan!';
                    } else if (save_method == 'update') {
                        toastTitle = 'Berhasil Diubah!';
                    }

                    Swal.fire({
                        icon: toastType,
                        title: toastTitle,
                        text: data.message
                    });

                    reload_table();
                    getDataFile();
                    $('#modal_form_file').modal('hide');

                } else if (data.error) {
                    Toast.fire({
                        icon: 'error',
                        title: data.pesan
                    });
                } else {
                    $.each(data.errors, function(key, val) {
                        $('[name="' + key + '"]').addClass('is-invalid');
                        $('[name="' + key + '"]').closest('.kosong').append('<span></span>');
                        $('[name="' + key + '"]').next().text(val).addClass('invalid-feedback').removeClass('help-block');
                        if (val === '') {
                            $('[name="' + key + '"]').removeClass('is-invalid');
                            $('[name="' + key + '"]').closest('.kosong').append('<span></span>');
                            $('[name="' + key + '"]').next().text(val).removeClass('invalid-feedback').addClass('help-block');
                        }
                    });
                }
                $('#btnSave').text('Simpan'); // Change button text
                $('#btnSave').attr('disabled', false); // Enable button
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert(textStatus);
                Toast.fire({
                    icon: 'error',
                    title: 'Error!!.'
                });
                $('#btnSave').text('Simpan'); // Change button text
                $('#btnSave').attr('disabled', false); // Enable button
            }
        });
    }

    function reload_table() {
        table.ajax.reload(null, false); //reload datatable ajax 
    }


    //delete
    function deldata(id) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Apakah Anda Yakin Ingin Menghapus Ini ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus Ini!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: "<?php echo site_url('dashboard/delete'); ?>",
                    type: "POST",
                    data: "id=" + id,
                    cache: false,
                    dataType: 'json',
                    success: function(respone) {
                        if (respone.status == true) {
                            reload_table();
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil Dihapus!'
                            });
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Delete Error!!.'
                            });
                        }
                    }
                });
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal(
                    'Cancelled',
                    'Your imaginary file is safe :)',
                    'error'
                )
            }
        })
    }
    var currentPage = 0;
    let pages = "";
    let page_size = 8;
    let return_pages = "";

    function getDataFile(id) {
        $.ajax({
            url: "<?php echo site_url('dashboard/get_data_file') ?>",
            type: "POST",
            dataType: "JSON",
            data: {
                nama: $("#searchInput").val(),
                filter_category: $('#filter_category').val(),
                filter_type_file: $('#filter_type_file').val(),
                filter_periode: $('#filter_periode').val(),
                filter_user_created: $('#filter_user_created').val(),
            },
            success: function(data) {
                // Debugging
                DataFile = data.data;
                pages = paginate(DataFile, page_size);

                $(".list-item").html('');
                pageLi = "";
                pages.forEach((element, index) => {
                    index_name = parseInt(index + 1);
                    if (index != 0) {
                        pageLi += '<li onclick="pageChange(' + index + ')" id="page_' + index + '" class="page-item list-item" id="page_' + index + '"><a class="page-link" href="javascript:void(0)">' + index_name + '</a></li>';
                    } else {
                        pageLi += '<li onclick="pageChange(' + index + ')" id="page_' + index + '" class="page-item list-item active" id="page_' + index + '"><a class="page-link" href="javascript:void(0)">' + index_name + '</a></li>';
                    }
                });

                $(".page-list").after(pageLi);
                page = pages[currentPage];
                printRows(page);

                return_pages = pages;

                useNextLoad();

            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function useNextLoad() {
        currentPage = currentPage;
        pages = return_pages;

    }

    function nextPage(page) {
        useNextLoad();

        if (pages.length - 1 > currentPage)
            page = currentPage + 1;
        pageChange(page);
    }

    function prePage() {
        if (currentPage < pages.length && currentPage != 0)
            page = currentPage - 1;
        pageChange(page);

    }

    function pageChange(page) {
        useNextLoad();

        currentPage = page;
        $(".list-item").removeClass("active");
        $("#page_" + page).addClass("active");
        $(".page-data").html("");
        page = pages[page];
        printRows(page);

    }

    function printRows(arr) {
        $(".page-data").html('');

        arr.forEach(element => {

            var param_icon = "far fa-file";
            if (element.type_file === 'csv' || element.type_file === 'xlsx' || element.type_file === 'xls') {
                param_icon = "far fa-file-excel";
            } else if (element.type_file === 'ppt' || element.type_file === 'pptx') {
                param_icon = "far fa-file-powerpoint";
            } else if (element.type_file === 'pdf') {
                param_icon = "far fa-file-pdf";
            }

            html = '<div class="card mb-3">' +
                '<div class="card-body">' +
                '<div class="row">' +
                '<div class="col-md-2 d-flex align-items-center justify-content-center">' +
                '<div class="icon-shape icon-md bg-primary-soft rounded-2 text-center">' +
                '<i class="' + param_icon + ' fa-2x text-danger"></i>' +
                '</div>' +
                '</div>' +
                '<div class="col-md-10">' +
                '<a href="javascript:void(0)" title="download" onclick="download_data(' + element.id + ')">' +
                '<div class="text-dark" style="margin-bottom:-8px;"><strong><h5>' + element.nama + '.' + element.type_file + '</strong></h5></div>' +
                '</a>' +
                '<div class="text-dark">' + element.keterangan + '</div>' +
                '<div class="text-dark">' + element.category + '</div>' +
                '<div class="text-dark">' + element.periode + '</div>' +
                '<div class="text-dark">' + element.nama_created + '</div>' +
                '</div>' +
                '</div>' +
                '</div>' +
                '</div>';
            $(".page-data").append(html);
        });
    }


    function paginate(arr, size) {
        return arr.reduce((acc, val, i) => {
            let idx = Math.floor(i / size)
            let page = acc[idx] || (acc[idx] = [])
            page.push(val)
            return acc
        }, [])
    }
</script>