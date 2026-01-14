@include('include.header_link')
@include('include.header')
@include('include.sidebar')

                <!-- SELECT2 EXAMPLE -->
<div class="card card-default" style="margin-left: 16rem; top: 2rem;">
    <div class="card-header">
        <h2 class="card-title">Firm/Company Profile</h2>
    </div>
            <!-- /.card-header -->
    <form action="{{url('update/'.$user[0]->id) }}" method="post">
    {!! csrf_field() !!}
    <div class="card-body">
    <div class="row">
    <div class="col-md-6">
        <div class="form-group">
        <label>category of registration</label>
        <input class="form-control" style="width: 100%;" name="category" value="{{$user[0]->category}}" readonly required>
        </div>
        <!-- /.form-group -->
        <div class="form-group">
        <label>class of registration </label> 
        <input class="form-control" style="width: 100%;" name="reg_class" value="{{$user[0]->reg_class}}" readonly required>
        </div>
        <!-- /.form-group -->
    </div>
    <!-- /.col -->

    <div class="col-md-6">
        <div class="form-group">
        <label>Firm/Company Name</label>
        <input type="text" onKeyUp="chText()" onKeyDown="chText()" id="aliasEntry" name="com_name" placeholder="Name" value="{{$user[0]->com_name}}" class="form-control"  required>
        </div>
        <!-- /.form-group -->
        <div class="form-group">
        <label>Date of Establishment</label>
        <input type="text" placeholder="date" class="form-control" name="esta_date" value="{{$user[0]->esta_date}}" readonly required>
        </div>
        <!-- /.form-group -->
    </div>

    <div class="col-md-6">
        <div class="form-group">
        <label>Address Line 1 </label>
        <input type="address" placeholder="Address" class="form-control" name="add_lin1" value="{{$user[0]->add_lin1}}" required>
        </div>
        <!-- /.form-group -->
        <div class="form-group">
        <label>Address Line 2 </label>
        <input type="address" placeholder="Address" class="form-control" name="add_line2" value="{{$user[0]->add_line2}}" required>
        </div>
        <!-- /.form-group -->
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>State</label>
            <input class="form-control" style="width: 100%;" name="state" value="{{$user[0]->state}}" required>
        </div>
        <!-- /.form-group -->
        <div class="form-group">
            <label>District</label>
            <input class="form-control" style="width: 100%;" name="district" value="{{$user[0]->district}}" required>
        </div>
        <!-- /.form-group -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>PIN Code * </label>
        <input type="text" inputmode="numeric" maxlength="6" placeholder="Enter PIN no." class="form-control" value="{{$user[0]->pin_code}}" name="pin_code" readonly required>
        </div>
        <!-- /.form-group -->
        </div>
        <!-- /.col -->
        <div class="col-12 col-sm-6">
        <div class="form-group">
            <label>Jurisdiction of Establishment</label>
            <div class="select2-purple">
            <input name="juri_esta" class="form-control" style="width: 100%;" value="{{$user[0]->juri_esta}}" readonly required>
            </div>
        </div>
        <!-- /.form-group -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
    
    <div class="row">
        <div class="col-12 col-sm-6">
            <div class="form-group">
            <label>Contact No(Include STD code for Landline No) * </label>
            <input type="text" inputmode="numeric" pattern="[1-9]{10}" title="invalid number." maxlength="10" id="phone" placeholder="contact no." value="{{$user[0]->contact}}" class="form-control" name="contact" readonly required>
            </div>
            <!-- /.form-group -->
            <div class="form-group">
            <label>E-mail *</label>
            <input type="email" placeholder="Email Address" class="form-control" name="email" value="{{$user_email}}" readonly required>
            </div>
            <!-- /.form-group -->
        </div>

        <div class="col-12 col-sm-6">
            <div class="form-group">
            <label>PAN</label>
            <input type="text" id="pan_no" maxlength="10" pattern="[a-zA-Z]{5}[0-9]{4}[a-zA-Z]{1}" title="Please enter valid PAN number. E.g. AAAAA9999A" placeholder="Enter PAN no." value="{{$user[0]->pan}}" class="form-control" name="pan" readonly required>
            </div>
            <!-- /.form-group -->
            <div class="form-group">
            <label>GSTIN *</label>
            <input type="text" id="textGSTIN" maxlength="15" pattern="^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$" title="Please enter valid PAN number. E.g. 11AAAAA9999A1Z2" placeholder="Enter GSTIN" value="{{$user[0]->gstin}}" class="form-control" name="gstin" readonly required>
            </div>
            <!-- /.form-group -->
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Contractor License No *</label>
        <input type="text" onKeyUp="chnum()" onKeyDown="chnumt()" id="Entry" placeholder="Enter contract License no." class="form-control" name="con_license_no" value="{{$user[0]->con_license_no}}" readonly required>
        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Contractor License Issue date *</label>
        <input type="date" placeholder="Enter Contract Licsense issue date" class="form-control" name="con_license_issue_date" value="{{$user[0]->con_license_issue_date}}" readonly required>
        </div>
        <!-- /.form-group -->
        </div>
    </div>
    
    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Contractor License Valid Upto *</label>
        <input type="date" placeholder="Enter Contract Licsense issue date" class="form-control" name="con_li_val" value="{{$user[0]->con_li_val}}" readonly required>
        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Contractor License Issued By</label>
        <input type="text" onKeyUp="chCon()" onKeyDown="chCon()" id="con_li" placeholder="Enter Contractor License Issue Authority" value="{{$user[0]->con_li_iss_by}}" class="form-control" name="con_li_iss_by" required>
        </div>
        <!-- /.form-group -->
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Supervisor License No *</label>
        <input type="text" onKeyUp="chSupli()" onKeyDown="chSupli()" id="supEntry" placeholder="Enter Supervisor License no." value="{{$user[0]->sup_li_no}}" class="form-control" name="sup_li_no" readonly required>
        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Supervisor License Issue Date *</label>
        <input type="date" placeholder="Enter Supervisor License issue date" class="form-control" name="sup_li_issue_date" value="{{$user[0]->sup_li_issue_date}}" readonly required>
        </div>
        <!-- /.form-group -->
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Supervisor License Valid Upto *</label>
        <input type="date" placeholder="Enter Contract Licsense issue date" class="form-control" name="sup_li_val_upto" value="{{$user[0]->sup_li_val_upto}}" readonly required>
        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Supervisor License Issued By</label>
        <input type="text" onKeyUp="chSup()" onKeyDown="chSup()" id="sup_li" placeholder="Enter Supervisor License Issue Authority" value="{{$user[0]->sup_li_issued_by}}" class="form-control" name="sup_li_issued_by" required>
        </div>
        <!-- /.form-group -->
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Labour License No.</label>
        <input type="text" onKeyUp="chLabli()" onKeyDown="chLabli()" id="labEntry" placeholder="Enter Labour License no." class="form-control" value="{{$user[0]->lab_li_no}}" name="lab_li_no" readonly required>
        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Labour License Issue Date *</label>
        <input type="date" placeholder="Enter Labour License issue date" class="form-control" name="lab_li_issue_date" value="{{$user[0]->lab_li_issue_date}}" readonly required>
        </div>
        <!-- /.form-group -->
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Labour License Valid Upto *</label>
        <input type="date" placeholder="Enter Contract Licsense issue date" class="form-control" name="lab_li_val_upto" value="{{$user[0]->lab_li_val_upto}}" readonly required>
        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <label>Labour License Issued By *</label>
        <input type="text" onKeyUp="chLab()" onKeyDown="chLab()" id="lab_li" placeholder="Enter Labour License Issue Authority" class="form-control" value="{{$user[0]->lab_li_issued_by}}" name="lab_li_issued_by" required>
        </div>
        <!-- /.form-group -->
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" value="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38">Save Changes</button>
    </div>
    </form>
</div>

<script>
    function chText()
    {
        var str=document.getElementById("aliasEntry");
        var regex=/[^a-z- ]/gi;
        str.value=str.value.replace(regex ,"");
    }
    
    function chSup()
    {
        var str=document.getElementById("sup_li");
        var regex=/[^a-z- ]/gi;
        str.value=str.value.replace(regex ,"");
    }

    function chCon()
    {
        var str=document.getElementById("con_li");
        var regex=/[^a-z- ]/gi;
        str.value=str.value.replace(regex ,"");
    }

    function chLab()
    {
        var str=document.getElementById("lab_li");
        var regex=/[^a-z- ]/gi;
        str.value=str.value.replace(regex ,"");
    }

    function chnum()
    {
    var str=document.getElementById("Entry");
    var regex=/[^0-9-/]/gi;
    str.value=str.value.replace(regex ,"");
    }
    function chSupli()
    {
    var str=document.getElementById("supEntry");
    var regex=/[^0-9-/]/gi;
    str.value=str.value.replace(regex ,"");
    }
    function chLabli()
    {
    var str=document.getElementById("labEntry");
    var regex=/[^0-9-/]/gi;
    str.value=str.value.replace(regex ,"");
    }
</script>


<div  style="margin-left: -16rem;">
@include('include.footer_link')
@include('include.footer')
</div>