
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/updoc_style.css')}}">

<form action="{{route('upload_doc')}}" method="post" enctype="multipart/form-data">
    @if(session()->has('success'))
        <div class="alert alert-success">
            <p>{{ session()->get('success') }}</p>
        </div>
    @endif
{!! csrf_field() !!}
<div class="tab">
    <h3>UPLOAD DOCUMENTS</h3>
    <input type="email" placeholder="" name="email" value="{{$user_email}}" class="form-control" readonly reuired>
    <br>
    <table>
        <tr>
            <td>PAN card</td>
            <td>
                <input type="file" id="uploadBtn" name="pan" required>
            </td>
        </tr>
        <tr>
            <td>Certificate of Registration of Company/Partnership Firm/Society/NGO etc.:</td>
            <td>
                <input type="file" id="uploadBtn" name="cer_reg_com" required>
            </td>
        </tr>
        <tr>
            <td>GST Registration Certificate:</td>
            <td>
                <input type="file" id="uploadBtn" name="gst_cer" required>
            </td>
        </tr>
        <tr>
            <td>Contractor License:</td>
            <td>
                <input type="file" id="uploadBtn" name="con_li" required>
            </td>
        </tr>
        <tr>
            <td>Supervisor License:</td>
            <td>
                <input type="file" id="uploadBtn" name="sup_li" required>
            </td>
        </tr>
        <tr>
            <td>Labour License:</td>
            <td>
                <input type="file" id="uploadBtn" name="lab_li" required>
            </td>
        </tr>
        <tr>
            <td>Passport size photograph:</td>
            <td>
                <input type="file" id="uploadBtn" name="pass_photo" required>
            </td>
        </tr>
        <tr>
            <td>Police Verification Report in absence of Passport/commercial driving license:</td>
            <td>
                <input type="file" id="uploadBtn" name="pol_ver_report" required>
            </td>
        </tr>
        <tr>
            <td>Bank Solvency Certificate:</td>
            <td>
                <input type="file" id="uploadBtn" name="bank_sol_cer" required>
            </td>
        </tr>
        <tr>
            <td>Caste Certificate, if applicable. Caste certificate should be applicable in case of individuals only:</td>
            <td>
                <input type="file" id="uploadBtn" name="cast_cer" required>
            </td>
        </tr>
        <tr>
            <td>Academic Qualification Certificate of the Applicant:</td>
            <td>
                <input type="file" id="uploadBtn" name="aca_cer" required>
            </td>
        </tr>
        <tr>
            <td>Partnership Deed (In case of Partnership Firm only):</td>
            <td>
                <input type="file" id="uploadBtn" name="part_deed" required>
            </td>
        </tr>
        <tr>
            <td>Up to date Income Tax Clearance certificate:</td>
            <td>
                <input type="file" id="uploadBtn" name="income_cer" required>
            </td>
        </tr>
        <tr>
            <td>Work order demonstrating experience of work of specified value (Rs 1000 Lakh for Class I(A) ) in the last 5 years. Completion certificate should be submitted along with work order:</td>
            <td>
                <input type="file" id="uploadBtn" name="com_certificate" required>
            </td>
        </tr>
        <tr>
            <td>Declaration with certificate of key personnel:</td>
            <td>
                <input type="file" id="uploadBtn" name="dec_cer" required>
            </td>
        </tr>
        <tr>
            <td>Registration under EPF (Employee Provident Fund):</td>
            <td>
                <input type="file" id="uploadBtn" name="reg_epf" required>
            </td>
        </tr>
        <tr>
            <td>Machineries (specified categories) : Either owned or lease/hired (Key personnel and major tools & machineries to be included):</td>
            <td>
                <input type="file" id="uploadBtn" name="machinery" required>
            </td>
        </tr>
    </table><br><br>

    <div class="card-footer">
        <button type="button" class="btn btn-primary" style="background: #d31a38; border:#d31a38"><a href="#project" data-toggle="tab" style="color: white;">previous</a></button>
        <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38; margin-left: 31rem;">submit & proceed</button>
        <button type="button" class="btn btn-primary" style="background: #d31a38; border:#d31a38; margin-left: 30rem;"><a href="#sales-chart" data-toggle="tab" style="color: white;">next</a></button>
    </div>
  

</div>
</form>