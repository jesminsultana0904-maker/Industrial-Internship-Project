@include('include.header_link')
@include('include.header')
@include('include.sidebar')
<br><br>
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/updoc_style.css')}}">
@foreach($up_doc as $u)
<form action="{{url('updateDoc/'.$u->id) }}" method="post" enctype="multipart/form-data" style="margin-left: 18rem; margin-right: 2rem;">
    @if(session()->has('success'))
        <div class="alert alert-success">
            <p>{{ session()->get('success') }}</p>
        </div>
    @endif
{!! csrf_field() !!}
<div class="tab">

    <h3>UPLOAD DOCUMENTS</h3>
    <br>
    <table>
        <tr>
            <td>PAN card</td>
            <td>
                <input type="file" id="uploadBtn" name="pan" required>
                <p>{{$u->pan}}</p>
            </td>
        </tr>
        <tr>
            <td>Certificate of Registration of Company/Partnership Firm/Society/NGO etc.:</td>
            <td>
                <input type="file" id="uploadBtn" name="cer_reg_com" value="" required>
                <p>{{$u->cer_reg_com}}</p>
            </td>
        </tr>
        <tr>
            <td>GST Registration Certificate:</td>
            <td>
                <input type="file" id="uploadBtn" name="gst_cer" required>
                <p>{{$u->gst_cer}}</p>
            </td>
        </tr>
        <tr>
            <td>Contractor License:</td>
            <td>
                <input type="file" id="uploadBtn" name="con_li" required>
                <p>{{$u->con_li}}</p>
            </td>
        </tr>
        <tr>
            <td>Supervisor License:</td>
            <td>
                <input type="file" id="uploadBtn" name="sup_li" required>
                <p>{{$u->sup_li}}</p>
            </td>
        </tr>
        <tr>
            <td>Labour License:</td>
            <td>
                <input type="file" id="uploadBtn" name="lab_li" required>
                <p>{{$u->lab_li}}</p>
            </td>
        </tr>
        <tr>
            <td>Passport size photograph:</td>
            <td>
                <input type="file" id="uploadBtn" name="pass_photo" required>
                <p>{{$u->pass_photo}}</p>
            </td>
        </tr>
        <tr>
            <td>Police Verification Report in absence of Passport/commercial driving license:</td>
            <td>
                <input type="file" id="uploadBtn" name="pol_ver_report" required>
                <p>{{$u->pol_ver_report}}</p>
            </td>
        </tr>
        <tr>
            <td>Bank Solvency Certificate:</td>
            <td>
                <input type="file" id="uploadBtn" name="bank_sol_cer" required>
                <p>{{$u->bank_sol_cer}}</p>
            </td>
        </tr>
        <tr>
            <td>Caste Certificate, if applicable. Caste certificate should be applicable in case of individuals only:</td>
            <td>
                <input type="file" id="uploadBtn" name="cast_cer" required>
                <p>{{$u->cast_cer}}</p>
            </td>
        </tr>
        <tr>
            <td>Academic Qualification Certificate of the Applicant:</td>
            <td>
                <input type="file" id="uploadBtn" name="aca_cer" required>
                <p>{{$u->aca_cer}}</p>
            </td>
        </tr>
        <tr>
            <td>Partnership Deed (In case of Partnership Firm only):</td>
            <td>
                <input type="file" id="uploadBtn" name="part_deed" required>
                <p>{{$u->part_deed}}</p>
            </td>
        </tr>
        <tr>
            <td>Up to date Income Tax Clearance certificate:</td>
            <td>
                <input type="file" id="uploadBtn" name="income_cer" required>
                <p>{{$u->income_cer}}</p>
            </td>
        </tr>
        <tr>
            <td>Work order demonstrating experience of work of specified value (Rs 1000 Lakh for Class I(A) ) in the last 5 years. Completion certificate should be submitted along with work order:</td>
            <td>
                <input type="file" id="uploadBtn" name="com_certificate" required>
                <p>{{$u->com_certificate}}</p>
            </td>
        </tr>
        <tr>
            <td>Declaration with certificate of key personnel:</td>
            <td>
                <input type="file" id="uploadBtn" name="dec_cer" required>
                <p>{{$u->dec_cer}}</p>
            </td>
        </tr>
        <tr>
            <td>Registration under EPF (Employee Provident Fund):</td>
            <td>
                <input type="file" id="uploadBtn" name="reg_epf" required>
                <p>{{$u->reg_epf}}</p>
            </td>
        </tr>
        <tr>
            <td>Machineries (specified categories) : Either owned or lease/hired (Key personnel and major tools & machineries to be included):</td>
            <td>
                <input type="file" id="uploadBtn" name="machinery" required>
                <p>{{$u->machinery}}</p>
            </td>
        </tr>
    </table><br><br>
@endforeach

    <div class="card-footer">
        <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38; ">Save changes</button>
    </div>
  

</div>
</form>


@include('include.footer_link')
@include('include.footer')
