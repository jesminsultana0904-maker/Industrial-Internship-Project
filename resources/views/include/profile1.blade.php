<!-- SELECT2 EXAMPLE -->
          <div class="card card-default">
              <div class="card-header">
                <h2 class="card-title">Firm/Company Profile</h2>

              </div>
                       <!-- /.card-header -->
              <form action="{{route('profile')}}" method="post">
              {!! csrf_field() !!}
              <div class="card-body">
              <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>category of registration:</label>
                  <select class="form-control select2" style="width: 100%;" name="category[]" required>
                    <option value="selected">Select category</option>
                    <option value="individual/proprietorship">individual/proprietorship</option>
                    <option value="partnership">partnership</option>
                    <option value="private limited">private limited</option>
                    <option value="public limited">public limited</option>
                    <option value="cooperative society">cooperative society</option>
                    <option value="NGO">NGO</option>
                    <option value="other">other</option>
                  </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>class of registration: </label> 
                  <select class="form-control select2" style="width: 100%;" name="reg_class[]" required>
                    <option selected="selected">Select</option>
                    <option value="Class I(A)">Class I(A)</option>
                    <option value="class I(B)">class I(B)</option>
                    <option value="class I(C)">class I(C)</option>
                    <option value="class II">class II</option>
                    <option value="class III">class III</option>
                    <option value="class IV">class IV</option>
                  </select>
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->

              <div class="col-md-6">
                <div class="form-group">
                <label>Firm/Company Name:</label>
                <input type="text" onKeyUp="chText()" onKeyDown="chText()" id="aliasEntry" placeholder="Name" class="form-control" name="com_name" required>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                <label>Date of Establishment:</label>
                <input type="date" placeholder="date" class="form-control" name="esta_date" required>
                </div>
                <!-- /.form-group -->
              </div>

              <div class="col-md-6">
                <div class="form-group">
                <label>Address Line 1: </label>
                <input type="address" placeholder="Address" class="form-control" name="add_lin1" required>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                <label>Address Line 2: </label>
                <input type="address" placeholder="Address" class="form-control" name="add_line2" required>
                </div>
                <!-- /.form-group -->
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>State:</label>
                  <select class="form-control select2" data-placeholder="Select a State" style="width: 100%;" name="state[]" required>
                    <option value="selected">Select</option>
                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                    <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                    <option value="Assam">Assam</option>
                    <option value="Bihar">Bihar</option>
                    <option value="Chattisghar">Chattisghar</option>
                    <option value="Goa">Goa</option>
                    <option value="Gujrat">Gujrat</option>
                  </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>District:</label>
                  <select class="form-control select2" style="width: 100%;" name="district[]" required>
                    <option value="selected">Select</option>
                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                    <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                    <option value="Assam">Assam</option>
                    <option value="Bihar">Bihar</option>
                    <option value="Chattisghar">Chattisghar</option>
                    <option value="Goa">Goa</option>
                    <option value="Gujrat">Gujrat</option>
                  </select>
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->

            <div class="row">
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>PIN Code *: </label>
                <input type="text" inputmode="numeric" maxlength="6" placeholder="Enter PIN no." class="form-control" name="pin_code" required>
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
              <div class="col-12 col-sm-6">
                <div class="form-group">
                  <label>Jurisdiction of Establishment:</label>
                  <div class="select2-purple">
                    <select name="juri_esta[]" class="form-control select2" data-placeholder="Select a State" data-dropdown-css-class="select2-purple" style="width: 100%;" required>
                    <option value="selected">Select</option>
                    <option value="Guwahati EC-I">Guwahati EC-I</option>
                    <option value="Guwahati EC-II">Guwahati EC-II</option>
                    <option value="Rangia EC">Rangia EC</option>
                    <option value="Kokrajhar EC">Kokrajhar EC</option>
                    <option value="Bongaigaon EC">Bongaigaon EC</option>
                    <option value="Mangaldoi EC">Mangaldoi EC</option>
                    <option value="Tejpur EC">Tejpur EC</option>
                    </select>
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
                <label>Contact No(Include STD code for Landline No) *: </label>
                <input type="text" inputmode="numeric" pattern="[1-9]{10}" title="invalid number."maxlength="10" id="phone" placeholder="contact no." class="form-control" name="contact" required>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                <label>E-mail *:</label>
                <input type="email" placeholder="Email Address" class="form-control" name="email" value="{{$user_email}}" readonly required>
                </div>
                <!-- /.form-group -->
              </div>

              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>PAN:</label>
                <input type="text" id="pan_no" maxlength="10" pattern="[a-zA-Z]{5}[0-9]{4}[a-zA-Z]{1}" title="Please enter valid PAN number. E.g. AAAAA9999A" placeholder="Enter PAN no." class="form-control" name="pan" required>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                <label>GSTIN *:</label>
                <input type="text" id="textGSTIN" maxlength="15" pattern="^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$" title="Please enter valid PAN number. E.g. 11AAAAA9999A1Z2" placeholder="Enter GSTIN" class="form-control" name="gstin" required>
                </div>
                <!-- /.form-group -->
              </div>
            </div>

            <div class="row">
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Contractor License No *:</label>
                <input type="text" onKeyUp="chnum()" onKeyDown="chnumt()" id="Entry" placeholder="Enter contract License no." class="form-control" name="con_license_no" required>
                </div>
                <!-- /.form-group -->
              </div>
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Contractor License Issue date *:</label>
                <input type="date" placeholder="Enter Contract Licsense issue date" class="form-control" name="con_license_issue_date" required>
                </div>
                <!-- /.form-group -->
              </div>
            </div>
            
            <div class="row">
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Contractor License Valid Upto *:</label>
                <input type="date" placeholder="Enter Contract Licsense issue date" class="form-control" name="con_li_val" required>
                </div>
                <!-- /.form-group -->
              </div>
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Contractor License Issued By:</label>
                <input type="text" onKeyUp="chCon()" onKeyDown="chCon()" id="con_li" placeholder="Enter Contractor License Issue Authority" class="form-control" name="con_li_iss_by" required>
                </div>
                <!-- /.form-group -->
              </div>
            </div>

            <div class="row">
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Supervisor License No *:</label>
                <input type="text" onKeyUp="chSupli()" onKeyDown="chSupli()" id="supEntry" placeholder="Enter Supervisor License no." class="form-control" name="sup_li_no" required>
                </div>
                <!-- /.form-group -->
              </div>
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Supervisor License Issue Date *:</label>
                <input type="date" placeholder="Enter Supervisor License issue date" class="form-control" name="sup_li_issue_date" required>
                </div>
                <!-- /.form-group -->
              </div>
            </div>

            <div class="row">
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Supervisor License Valid Upto *:</label>
                <input type="date" placeholder="Enter Contract Licsense issue date" class="form-control" name="sup_li_val_upto" required>
                </div>
                <!-- /.form-group -->
              </div>
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Supervisor License Issued By:</label>
                <input type="text" onKeyUp="chSup()" onKeyDown="chSup()" id="sup_li" placeholder="Enter Supervisor License Issue Authority" class="form-control" name="sup_li_issued_by" required>
                </div>
                <!-- /.form-group -->
              </div>
            </div>

            <div class="row">
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Labour License No.:</label>
                <input type="text" onKeyUp="chLabli()" onKeyDown="chLabli()" id="labEntry" placeholder="Enter Labour License no." class="form-control" name="lab_li_no" required>
                </div>
                <!-- /.form-group -->
              </div>
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Labour License Issue Date *:</label>
                <input type="date" placeholder="Enter Labour License issue date" class="form-control" name="lab_li_issue_date" required>
                </div>
                <!-- /.form-group -->
              </div>
            </div>

            <div class="row">
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Labour License Valid Upto *:</label>
                <input type="date" placeholder="Enter Contract Licsense issue date" class="form-control" name="lab_li_val_upto" required>
                </div>
                <!-- /.form-group -->
              </div>
              <div class="col-12 col-sm-6">
                <div class="form-group">
                <label>Labour License Issued By *:</label>
                <input type="text" onKeyUp="chLab()" onKeyDown="chLab()" id="lab_li" placeholder="Enter Labour License Issue Authority" class="form-control" name="lab_li_issued_by" required>
                </div>
                <!-- /.form-group -->
              </div>
            </div>

            <div class="card-footer">
                <button type="submit" value="submit" class="p btn btn-primary" style="background: #d31a38; border:#d31a38">Submit</button>
                <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38; margin-left: 68rem;"><a href="#app" data-toggle="tab" style="color: white;">next</a></button>
            </div>

          </div>
          </form>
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
