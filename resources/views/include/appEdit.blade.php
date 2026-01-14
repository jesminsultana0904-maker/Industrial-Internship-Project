<!--header-link-->
@include('include.header_link')
@include('include.header')
@include('include.sidebar')
<br><br>

<style>
    .label-container {

        display: inline-block;
        align-items: center;
        margin-left: 30px;
    }

    .required-label::after {
        content: "*";
        color: red;
    }

    .custom-grid {
        display: grid;
        /* Adjust the number of columns as needed */
        
        /* Adjust this value to increase or decrease the gap */
    }

    .placeholder-border::placeholder {
        border-color: blue !important;
    }
</style>


    <!--card-->
    <div class="card" style="margin-left: 18rem; margin-right: 2rem;">

        <div class="card-header">
            <div class="col-sm-6">
                <h5>Applicants Detail</h5>
            </div>
        </div>

        <div class="container-fluid">
            <div class="card-body">

                <!---formBegins-->

                <form id="applicant-form" action="{{url('updateApp/'.$app[0]->id) }}" method="POST" class="row g-3 needs-validation"
                    novalidate>

                    @csrf




                    <!--form<form class="row g-3 needs-validation" novalidate>-->


                    <div class="col-sm-5">
                        <label for="validationCustom01" class="form-label" style="margin-top:50px">Applicants Name<span
                                style="color:red">*</span></label>
                        <input type="text" name="app_name" class="form-control" 
                            placeholder="Enter your Name" value="{{$app[0]->app_name}}" required>
                    </div>

                    <div class="col-sm-5">
                        <label for="validationCustom02" class="form-label" style="margin-top:50px">Educational
                            Qualification<span style="color:red">*</span></label>
                        <input type="text" name="ed_q" class="form-control" id="validationCustom02"
                            placeholder="Enter Educational Qualification" value="{{$app[0]->ed_q}}" required>
                    </div>

                    <div class="col-sm-3">
                        <label for="validationCustom03" name="gender" class="form-label">Gender<span
                                style="color:red">*</span></label>
                        <div class="input-group">
                        <input type="text" name="gender" class="form-control" id="validationCustom02"
                            placeholder="Enter Educational Qualification" value="{{$app[0]->gender}}" required>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <label for="validationCustom04" name="caste" class="form-label">Caste<span
                                style="color:red">*</span></label>
                        <div class="input-group">
                        <input type="text" name="caste" class="form-control" id="validationCustom02"
                            placeholder="Enter Educational Qualification" value="{{$app[0]->caste}}" required>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <label for="validationCustom05" class="form-label">Mobile Number<span
                                style="color:red">*</span></label>
                        <input type="text" name="mobile" class="form-control" id="validationCustom05"
                            placeholder="Enter 10 digit Mobile Number" value="{{$app[0]->mobile}}" required>
                    </div>

                    <div class="col-sm-5">
                        <label for="validationCustom06" name="email" class="form-label">Email<span
                                style="color:red">*</span></label>
                        <input type="text" class="form-control" id="validationCustom05"
                            placeholder="Enter Email Address" name="email" value="{{$user_email}}" readonly required>
                    </div>

                    <div class="col-sm-5">
                        <label for="validationCustom07" name="man_pow_st" class="form-label">Manpower Strength<span
                                style="color:red">*</span></label>
                        <input type="text" class="form-control" id="validationCustom05"
                            placeholder="Enter Manpower Strength" name="man_pow_st" value="{{$app[0]->man_pow_st}}" required>
                    </div>

                    <br><br><br>
                   
                        <h5><span style="margin-left:10px;"></span><strong>Details of Lead Team Members</strong></h5><br>
                        <br><br><br>
                        <div id="applicants-container">
                            <!-- Applicant Fields will be dynamically added here -->
                        </div><br>
                        <br>   
             

                        <div class=""><br><br>
                            
                            <button onclick="addApplicant(event)" class="btn btn-primary btn-block"
                                style="background-color: green; border-color: green; color:white;">
                                Add team members
                            </button>
                            
                        </div>


                    <!--button-->

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38;">save changes</button>
                    </div>

                </form>

            </div>


            <br>




            <script>
                function submitForm() {
                    const form = document.getElementById('applicant-form');
                    form.submit();
                }
                // script for adding lead team members

                let applicantCount = 0;

                function addApplicant(event) {
                    event.preventDefault(); // Prevent form submission and page refresh
                    applicantCount++;

                    const container = document.getElementById('applicants-container');

                    // Create a new div for the applicant
                    const applicantDiv = document.createElement('div');
                    applicantDiv.id = `applicant-${applicantCount}`;
                    applicantDiv.style.marginBottom = '20px';


                    // Create input fields for name, contact number, and email id
                    const nameLabel = createLabel(`name-label-${applicantCount}`, 'Name', true);
                    const nameInput = createInputField(`Lteam_name-${applicantCount}`, 'text', 'Enter Name');
                    nameInput.name = 'team_name';

                    const contactNumberLabel = createLabel(`contactNumber-label-${applicantCount}`, 'Contact Number', true);
                    const contactNumberInput = createInputField(`Lteam_no-${applicantCount}`, 'tel',
                        'Enter Contact Number');
                    contactNumberInput.name = 'team_no';

                    const emailLabel = createLabel(`email-label-${applicantCount}`, 'Email', false);
                    const emailInput = createInputField(`Lteam_email-${applicantCount}`, 'email', 'Enter Email Address');
                    emailInput.style.marginLeft = '10px';
                    emailInput.name = 'team_email';

                    // Create a remove button
                    const removeButton = document.createElement('button');
                    removeButton.innerHTML = '<span style="margin-right: 5px; color: white;">&#x2716;</span>Remove';
                    removeButton.textContent = 'REMOVE';
                    removeButton.style.marginLeft = '10px';
                    removeButton.classList.add('btn', 'btn-primary', 'btn-block', 'col-sm-1');
                    removeButton.style.backgroundColor = 'red';
                    removeButton.style.borderColor = 'red';
                    removeButton.classList.add('col-sm-1');
                    removeButton.onclick = () => removeApplicant(applicantDiv);

                    // Append the labels, input fields, and remove button to the applicant div
                    applicantDiv.appendChild(createLabelContainer(nameLabel, true));
                    applicantDiv.appendChild(nameInput);

                    applicantDiv.appendChild(createLabelContainer(contactNumberLabel, true));
                    applicantDiv.appendChild(contactNumberInput);

                    applicantDiv.appendChild(createLabelContainer(emailLabel, false));
                    applicantDiv.appendChild(emailInput);

                    applicantDiv.appendChild(removeButton);

                    // Append the applicant div to the container
                    container.appendChild(applicantDiv);
                }

                function createLabel(id, labelText, isRequired) {
                    const label = document.createElement('label');
                    label.htmlFor = id;
                    label.textContent = labelText;
                    if (isRequired) {
                        label.classList.add('required-label');
                    }
                    label.style.fontWeight = '';
                    return label;
                }

                function createLabelContainer(label, isRequired) {
                    const labelContainer = document.createElement('div');
                    labelContainer.classList.add('label-container');
                    labelContainer.appendChild(label);
                    if (isRequired) {
                        label.style.display = 'inline-block';
                        label.style.marginRight = '5px';
                    }
                    return labelContainer;
                }


                function createInputField(id, type, placeholder) {
                    const input = document.createElement('input');
                    input.id = id;
                    input.type = type;
                    input.placeholder = placeholder;
                    input.classList.add('form-control-sm'); // Add the 'form-control-sm' class
                    input.addEventListener('focus', function() {
                        this.classList.add('placeholder-border');
                    });

                    input.addEventListener('blur', function() {
                        this.classList.remove('placeholder-border');
                    });

                    return input;
                }

                function removeApplicant(applicantDiv) {
                    applicantDiv.parentNode.removeChild(applicantDiv);
                }



            </script>


        </div>

    </div>




</body>

@include('include.footer_link')
@include('include.footer')
