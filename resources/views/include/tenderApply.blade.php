@include('include.header_link')
@include('include.header')
@include('include.sidebar')

<div class="card card-default" style="margin-left: 16rem; top: 2rem;">
    <div class="card-header">
    <h3 class="card-title">Apply Tender</h3>

    </div>
    <form action="{{route('tenderApplyShow')}}" method="post">
    <!-- /.card-header -->
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Application ID</label>
                    <input type="text" class="form-control" name="" placeholder="Enter Application ID">
                    
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                    <label>Tender ID</label>
                    <input type="text" class="form-control" name="" placeholder="">
                </div>
            <!-- /.form-group -->
            </div>
            <!-- /.col -->
            <div class="col-md-6">
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" class="form-control" name="" placeholder="">
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                    <label for="exampleInputFile">File input</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label><input type="file" class="custom-file-input" id="exampleInputFile">
                        
                      </div>
                      <div class="input-group-append">
                        <span class="input-group-text">Upload</span>
                      </div>
                    </div>
                </div>
            <!-- /.form-group -->
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38">Submit</button>
        </div>

        <!-- /.col -->
    </div>
    </form>
    <!-- /.row -->
    <!-- /.row -->
</div>
    <!-- /.card-body -->


@include('include.footer_link')
@include('include.footer')