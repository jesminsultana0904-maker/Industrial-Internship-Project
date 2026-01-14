

<style>
  .show-btn{
    padding: 10px 10px;
    font-size: 20px;
    font-weight: 500;
    color: white;

    cursor: pointer;
    background: #D21F3C;
}

.show-btn{
    position: absolute;
    border-color: #D21F3C;
    left: 7rem;
    transform: translate(-50%, -50%);
}

input[type="checkbox"]{
    display: none;
}

#show:checked ~ .container{
    display: block;
}

.container{
    display: none;
    width: 80%;
    border-radius: 10px;
   

}
.container{
    position: absolute;
    top: 450px;
    left: 40%;
    transform: translate(-50%, -50%)
}
.card-tools .close-btn{
    position: absolute;
    right: 20px;
    color: black;
    font-size: 40px;
    cursor: pointer;
    top: 20px;
}

.close-btn:hover{
    color: white;
}

table{
    box-shadow: rgb(0,0,0,0.1) 2px 8px 8px;
    width: 100%;
    text-align: left;   

}
</style>

<div class="maindiv">
<form>
{!! csrf_field() !!}
    <h3 style="text-align: left;">PROJECTS</h3>
    <hr class="h">
    <p>*This section is not mandatory for Class IV.</p>
    <p>*All amounts in lakh e.g.12,34,567 should be written as 12.35</p><br>
    <h4>New and Ongoing Projects Details</h4>
    <p>Balance Amount of Financial Limit(in Lakhs) :</p>
    <br><br>
    <div class="con">
        <table>
            <tr style="height: 40px;">
                <th>Project Description</th>
                <th>Details</th>
                <th>Remove</th>
            </tr>

          @foreach($proj as $row)
            <tr>
                <td>{{$row->wo_desc}}</td>
                <td>{{$row->st}}</td>
                <td><button type="button" class="btn btn-danger" style="height: 40px;"><a href="{{url('delete/'.$row->id)}}" style="color: white;">
                Remove</a></button></td>
            </tr>
            @endforeach
            
        </table><br>
    </div>
</form>
    <input type="checkbox" id="show">
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" style="background: #d31a38; border:#d31a38">
        Add Project
    </button><br><br><br><br><br></br>
    <!-- <label for="show" class="show-btn">Add Project</label><br><br><br><br><br></br> -->
    <div class="card-footer">
        <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38"><a href="#fs" data-toggle="tab" style="color: white;">previous</a></button>
        <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38; margin-left: 31rem;">submit & proceed</button>
        <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38; margin-left: 30rem;"><a href="#upload-doc" data-toggle="tab" style="color: white;">next</a></button>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">New and Ongoing Project</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form action="{{route('project')}}" method="post">
              {!! csrf_field() !!}
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                    <label>email:</label>
                    <input type="email" placeholder="" name="email" value="{{$user_email}}" class="form-control" readonly reuired>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Work Authority:</label>
                      <select class="form-control select2" name="wo_autho[]" style="width: 100%;">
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
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Work Order No:  </label>
                      <input type="number" placeholder="enter work order no." name="wo_order_no" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>Work Order Date:  </label>
                      <input type="date" placeholder="enter work order date" name="wo_or_date" class="form-control">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                    <label>Completion Date as per WO:</label>
                    <input type="date" placeholder="enter completion date" name="com_date" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                    <label>Contract Value(in Lakh) *:</label>
                    <input type="number" placeholder="enter contract value(IN LAKH)" name="con_value" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                    <label>Bill Submitted Amount(in Lakh):</label>
                    <input type="number" placeholder="enter bill submitted" name="bill_sub" class="form-control">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                    <label>Work Description:</label>
                    <input type="text" placeholder="enter work description" name="wo_desc" class="form-control">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Status:</label>
                      <select class="form-control select2" name="st[]" data-placeholder="Select a State" style="width: 100%;">
                        <option value="selected">Select</option>
                        <option value="Awarded">Awarded</option>
                        <option value="Work not started">Work not started</option>
                        <option value="Work in progredd">Work in progredd</option>
                        <option value="Target date extended">Target date extended</option>
                        <option value="Completed">Completed</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Actual Completion Date:</label>
                      <input type="date" name="ac_com_date" placeholder="Enter Actual Completion Date" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>Remarks:</label>
                      <input type="text" name="rem" placeholder="Enter Remarks" class="form-control">
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" value="submit" class="btn btn-primary">Submit</button>
                </div>

              </div>
            </form>

          </div>

        </div>
      </div>
    </div>
    

