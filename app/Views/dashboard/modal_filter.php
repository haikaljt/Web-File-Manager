<!-- Bootstrap modal -->
<div class="modal fade" id="modal_form_filter" role="dialog" data-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title">Project Form</h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="#" id="form_filter" class="form-horizontal" enctype="multipart/form-data">
          <input type="hidden" value="" name="id" />
          <input type="hidden" value="" name="method" />
          <input type="hidden" value="" name="id_parent" />
          <input type="hidden" value="" name="type" />
          <div class="card-body">
            <div class="form-group mb-3">
              <label class="form-label fs-14 text-dark" for="filter_category">Kategori</label>
              <select class="form-control" name="filter_category" id="filter_category">
                <option value="" selected disabled>Pilih Kategori</option>
                <?php foreach ($kategori as $row) : ?>
                  <option value="<?= $row->category ?>"><?= $row->category ?></option>
                <?php endforeach; ?>
              </select>
              <small class="help-block"></small>
            </div>
            <div class="form-group mb-3">
              <label class="form-label fs-14 text-dark" for="filter_type_file">Jenis File</label>
              <select class="form-control" name="filter_type_file" id="filter_type_file">
                <option value="" selected disabled>Pilih Tipe</option>  
                <?php foreach ($type_file as $row) : ?>
                  <option value="<?= $row->type_file ?>"><?= $row->type_file ?></option>
                <?php endforeach; ?>
              </select>
              <small class="help-block"></small>
            </div>
            <div class="form-group mb-3">
              <label class="form-label fs-14 text-dark" for="filter_periode">Periode</label>
              <input type="date" class="form-control" name="filter_periode" id="filter_periode" placeholder="Periode">
              <small class="help-block"></small>
            </div>
            <div class="form-group mb-3">
              <label class="form-label fs-14 text-dark" for="filter_user_created">Owner</label>
              <input type="text" class="form-control" name="filter_user_created" id="filter_user_created" placeholder="Owner">
              <small class="help-block"></small>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
        <button type="button" onclick="clear_filter()" class="btn btn-outline-danger"><i class="fas fa-filter mr-1"></i> Clear Filter</button>
        <button type="button" onclick="filter()" class="btn btn-danger"><i class="fas fa-filter mr-1"></i> Filter</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- End Bootstrap modal -->