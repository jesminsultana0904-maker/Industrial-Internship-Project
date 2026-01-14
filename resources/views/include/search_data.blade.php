@include('include.header_link')
@include('include.header')
@include('include.sidebar')

                <!-- SELECT2 EXAMPLE -->
<div class="card card-default" style="margin-left: 16rem; top: 2rem;">
    <h1 class="card-title" style="color:#003c00; text-align: center;font-size: 2rem;"><b>Your Profile</b></h1></br>
    <div class="card-header">
        <h1 class="card-title" style="color:#FF0000;"><b>Firm/Company Profile</b></h1>
        @if(session()->has('status'))
        <div class="alert alert-success">
            <p>{{ session()->get('status') }}</p>
        </div>  
        @endif
    </div>
            <!-- /.card-header -->
    <form action="{{url('click_edit/'.$user[0]->id) }}" method="GET">
    {!! csrf_field() !!}
    <div class="card-body">
    <div class="row">
    <div class="col-md-6">
        <div class="form-group">
        <p><b>category of registration:</b> {{$user[0]->category}}</p>
        </div>
        <!-- /.form-group -->
        <div class="form-group">
        <p><b>class of registration:</b> {{$user[0]->reg_class}}</p>

        </div>
        <!-- /.form-group -->
    </div>
    <!-- /.col -->

    <div class="col-md-6">
        <div class="form-group">
        <p><b>Firm/Company Name:</b> {{$user[0]->com_name}}</p>

        </div>
        <!-- /.form-group -->
        <div class="form-group">
        <p><b>Date of Establishment:</b> {{$user[0]->esta_date}}</p>

        </div>
        <!-- /.form-group -->
    </div>

    <div class="col-md-6">
        <div class="form-group">
        <p><b>Address Line 1:</b> {{$user[0]->add_lin1}}</p>

        </div>
        <!-- /.form-group -->
        <div class="form-group">
        <p><b>Address Line 2:</b>{{$user[0]->add_line2}}</p>
        
        </div>
        <!-- /.form-group -->
    </div>

    <div class="col-md-6">
        <div class="form-group">
        <p><b>State:</b> {{$user[0]->state}}</p>

        </div>
        <!-- /.form-group -->
        <div class="form-group">
        <p><b>District:</b> {{$user[0]->district}}</p>

        </div>
        <!-- /.form-group -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>PIN Code :</b> {{$user[0]->pin_code}}</p>
        
        </div>
        <!-- /.form-group -->
        </div>
        <!-- /.col -->
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Jurisdiction of Establishment:</b> {{$user[0]->juri_esta}}</p>

        </div>
        <!-- /.form-group -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
    
    <div class="row">
        <div class="col-12 col-sm-6">
            <div class="form-group">
            <p><b>Contact No(Include STD code for Landline No):</b> {{$user[0]->contact}}</p>
            </div>
            <!-- /.form-group -->
            <div class="form-group">
            <p><b>E-mail:</b> {{$user_email}}</p>
            </div>
            <!-- /.form-group -->
        </div>

        <div class="col-12 col-sm-6">
            <div class="form-group">
            <p><b>PAN:</b> {{$user[0]->pan}}</p>
            </div>
            <!-- /.form-group -->
            <div class="form-group">
            <p><b>GSTIN:</b> {{$user[0]->gstin}}</p>
            </div>
            <!-- /.form-group -->
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Contractor License No :</b> {{$user[0]->con_license_no}}</p>
        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Contractor License Issue date:</b> {{$user[0]->con_license_issue_date}}</p>
        </div>
        <!-- /.form-group -->
        </div>
    </div>
    
    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Contractor License Valid Upto:</b> {{$user[0]->con_li_val}}</p>

        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Contractor License Issued By:</b> {{$user[0]->con_li_iss_by}}</p>
        </div>
        <!-- /.form-group -->
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Supervisor License No:</b> {{$user[0]->sup_li_no}}</p>
        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Supervisor License Issue Date:</b> {{$user[0]->sup_li_issue_date}}</p>
        </div>
        <!-- /.form-group -->
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Supervisor License Valid Upto:</b> {{$user[0]->sup_li_val_upto}}</p>

        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Supervisor License Issued By:</b> {{$user[0]->sup_li_issued_by}}</p>

        </div>
        <!-- /.form-group -->
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Labour License No.:</b> {{$user[0]->lab_li_no}}</p>

        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Labour License Issue Date:</b> {{$user[0]->lab_li_issue_date}}</p>

        </div>
        <!-- /.form-group -->
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Labour License Valid Upto:</b> {{$user[0]->lab_li_val_upto}}</p>
        
        </div>
        <!-- /.form-group -->
        </div>
        <div class="col-12 col-sm-6">
        <div class="form-group">
        <p><b>Labour License Issued By:</b>  {{$user[0]->lab_li_issued_by}}</p>
        </div>
        <!-- /.form-group -->
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" value="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38">Edit</button>
    </div>
    </form>
    <br><br>
    <!--Applicants Details-->
    <div class="card-header">
        <h1 class="card-title" style="color:#FF0000;"><b>Applicants Details</b></h1>

    </div>
    <form action="{{url('app_edit/'.$app[0]->id) }}" method="GET">
    {!! csrf_field() !!}
    <div class="card-body">
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                <p><b>Applicants Name:</b></p> <p>{{$app[0]->app_name}}</p>
                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Educational Qualification:</b></p> <p>{{$app[0]->ed_q}}</p>

                </div><br>
                
                <!-- /.form-group -->
            </div>
           <!-- /.col -->

            <div class="col-md-6">
                <div class="form-group">
                <p><b>Gender:</b></p> <p>{{$app[0]->gender}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Caste:</b></p> <p>{{$app[0]->caste}}</p>

                </div>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
                <div class="form-group">
                <p><b>Mobile Number:</b></p> <p>{{$app[0]->mobile}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Email:</b></p> <p>{{$app[0]->email}}</p>
                
                </div>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
                <div class="form-group">
                <p><b>Manpower Strength:</b></p> <p>{{$app[0]->man_pow_st}}</p>

                </div><br>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
            <br>
                <h5><strong><u>Details of Lead Team Members</u></strong></h5>
                <div class="form-group">
                <p><b>Name:</b></p> <p>{{$app[0]->team_name}}</p>

                </div>
                <div class="form-group">
                <p><b>Contact Number:</b></p> <p>{{$app[0]->team_no}}</p>

                </div><br>
                <!-- /.form-group -->
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <br><br>
                <p><b>Email:</b></p> <p>{{$app[0]->team_email}}</p>

                </div><br>
                <!-- /.form-group -->
            </div>
        </div>
           

        <!-- /.row -->
        <div class="card-footer">
            <button type="submit" value="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38">Edit</button>
        </div>
    </div>

    </form> 

    <!--Financial Status-->
    <div class="card-header">
    <h1 class="card-title" style="color:#FF0000;"><b>Financial Status</b></h1>

    </div>
    <form action="{{url('financial_edit/'.$finan[0]->id) }}" method="GET">
    {!! csrf_field() !!}
    <div class="card-body">
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                <p><b>2022-23:</b></p> <p>{{$finan[0]->year1}}</p>
                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>2021-22:</b></p> <p>{{$finan[0]->year2}}</p>

                </div><br>
                
                <!-- /.form-group -->
            </div>
           <!-- /.col -->

            <div class="col-md-6">
                <div class="form-group">
                <p><b>2020-21:</b></p> <p>{{$finan[0]->year3}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>2019-20:</b></p> <p>{{$finan[0]->year4}}</p>

                </div>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
                <div class="form-group">
                <p><b>2018-19:</b></p> <p>{{$finan[0]->year5}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Average of Best Three Turnover:</b></p> <p>{{$finan[0]->avg}}</p>
                
                </div>
                <!-- /.form-group -->
            </div>

            
        </div>
           

        <!-- /.row -->
        <div class="card-footer">
            <button type="submit" value="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38">Edit</button>
        </div>
    </div>

    </form> 

    <!-- documents -->
    <div class="card-header">
        <h1 class="card-title" style="color:#FF0000;"><b>Documents</b></h1>

    </div>
    @foreach($up_doc as $u)
    <form action="{{url('doc_edit/'.$u->id) }}" method="GET">
    {!! csrf_field() !!}
    <div class="card-body">
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                <p><b>PAN card:</b></p> <p>{{$u->pan}}</p>
                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Certificate of Registration of Company/Partnership Firm/Society/NGO etc.:</b></p> <p>{{$u->cer_reg_com}}</p>

                </div><br>
                
                <!-- /.form-group -->
            </div>
           <!-- /.col -->

            <div class="col-md-6">
                <div class="form-group">
                <p><b>GST Registration Certificate:</b></p> <p>{{$u->gst_cer}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Contractor License:</b></p> <p>{{$u->con_li}}</p>

                </div>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
                <div class="form-group">
                <p><b>Supervisor License:</b></p> <p>{{$u->sup_li}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Labour License:</b></p> <p>{{$u->lab_li}}</p>
                
                </div>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
                <div class="form-group">
                <p><b>Passport size photograph:</b></p> <p>{{$u->pass_photo}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Police Verification Report in absence of Passport/commercial driving license:</b></p> <p>{{$u->pol_ver_report}}</p>

                </div>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
                <div class="form-group">
                <p><b>Bank Solvency Certificate:</b></p> <p>{{$u->bank_sol_cer}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Caste Certificate, if applicable. Caste certificate should be applicable in case of individuals only:</b></p> <p>{{$u->cast_cer}}</p>

                </div>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
                <div class="form-group">
                <p><b>Academic Qualification Certificate of the Applicant:</b></p> <p>{{$u->aca_cer}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Partnership Deed (In case of Partnership Firm only):</b></p> <p>{{$u->part_deed}}</p>

                </div>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
                <div class="form-group">
                <p><b>Up to date Income Tax Clearance certificate:</b></p> <p>{{$u->income_cer}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Work order demonstrating experience of work of specified value (Rs 1000 Lakh for Class I(A) ) 
                    in the last 5 years. Completion certificate should be submitted along with work order:</b></p> 
                    <p>{{$u->com_certificate}}</p>

                </div>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
                <div class="form-group">
                <p><b>Declaration with certificate of key personnel:</b></p> <p>{{$u->dec_cer}}</p>

                </div><br>
                <!-- /.form-group -->
                <div class="form-group">
                <p><b>Registration under EPF (Employee Provident Fund):</b></p> <p>{{$u->reg_epf}}</p>

                </div>
                <!-- /.form-group -->
            </div>

            <div class="col-md-6">
                <div class="form-group">
                <p><b>Machineries (specified categories) : Either owned or lease/hired (Key personnel and major tools 
                    & machineries to be included):</b></p> <p>{{$u->machinery}}</p>

                </div><br>
                <!-- /.form-group -->
            </div>
            <!-- /.col -->
        </div>
        @endforeach
        <!-- /.row -->
        <div class="card-footer">
            <button type="submit" value="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38">Edit</button>
        </div>
    </div>

    </form> 
    
    
    
</div>


<div  style="margin-left: -16rem;">
@include('include.footer_link')
@include('include.footer')
</div>