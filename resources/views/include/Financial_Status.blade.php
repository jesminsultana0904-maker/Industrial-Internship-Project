<style>
    .container {
        position: relative;
        padding-top: 30px;
        padding-left: 80px;
    }

    .containerform {
        position: relative;
        padding-left: 30px;
    }

    .containerbtn {
        position: relative;
        padding-top: 50px;
        padding-left: 200px;
    }
</style>


<body>

    <form id="applicant-form" action="{{ url('financial') }}" method="post">
        @csrf
        <div class="card">

            <!--title-->
            <div class="card-header">
                    <h3>Financial Status</h3>
                    <input type="email" placeholder="" name="email" value="{{$user_email}}" class="form-control" readonly reuired>
            </div>

            <div class="containerform" style="margin-top:20px">
                <h6>
                    <span style="color:red">*</span>This section is not mandatory for Class &#8547;<br>
                    <span style="color:red">*</span>All amounts in lakh e.g. 12,34,567 should be written as 12.35

                </h6>
            </div>

            <div class="card-body">

                <!--form body-->
              <form action="{{route('financial')}}" method="post">
                <div class="containerform">
                    <div class="form-group">

                        <div class="row">
                            <div class="col-sm-12">
                                <div style="display: flex; align-items: center; margin-bottom: 10px; margin-top: 20px;">
                                    <label style="margin-right: 50px;">Financial Years</label>
                                    <label style="margin-left: 180px;">Turnover (in Lakhs)</label>
                                </div>
                            </div>
                        </div>


                        <div class="row mb-3">
                            <label for="" class="col-sm-2 col-form-label">2022-23</label>
                            <div class="col-sm-3">
                                <input type="text" name="year1" id="turnover-1" class="turnover-input form-control"
                                    style="margin-left: 140px" placeholder="Enter amount">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="" class="col-sm-2 col-form-label">2021-22</label>
                            <div class="col-sm-3">
                                <input type="text" name="year2" id="turnover-2" class="turnover-input form-control"
                                    style="margin-left: 140px" placeholder="Enter amount">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="" class="col-sm-2 col-form-label">2020-21</label>
                            <div class="col-sm-3">
                                <input type="text" name="year3" id="turnover-3" class="turnover-input form-control"
                                    style="margin-left: 140px" placeholder="Enter amount">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="" class="col-sm-2 col-form-label">2019-20</label>
                            <div class="col-sm-3">
                                <input type="text" name="year4" id="turnover-4" class="turnover-input form-control"
                                    style="margin-left: 140px" placeholder="Enter amount">
                            </div>
                        </div>


                        <div class="row mb-3">
                            <label for="" class="col-sm-2 col-form-label">2018-19</label>
                            <div class="col-sm-3">
                                <input type="text" name="year5" id="turnover-5" class="turnover-input form-control"
                                    style="margin-left: 140px" placeholder="Enter amount">
                            </div>
                        </div>


                        <br>

                        <div class="row">
                            <div class="col-sm-4">
                                <br><label>Average of Best Three Turnover</label>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-4">
                                <input type="text" name="avg" id="result"
                                    class="form-control" placeholder="Average" readonly>
                            </div>
                            <div class="col-sm-4">
                                <button onclick="calculateAverage(event)" class="btn btn-primary btn-block;"
                                    style="background-color: green; border-color: green;">Calculate</button>
                            </div>
                        </div>
                    </div>
                </div>
              </form>






                <div class="card-footer">
                       
                        <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38"><a href="#app" data-toggle="tab" style="color: white;">previous</a></button>
                        <button type="submit" class="btn btn-primary" style="background: #d31a38; border:#d31a38; margin-left: 29rem;">submit & proceed</button>
                        <button type="button" class="btn btn-primary" style="background: #d31a38; border:#d31a38; margin-left: 29rem;"><a href="#project" data-toggle="tab" style="color: white;">next</a></button>
                </div>

            </div>


            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

            <script>
                function submitForm() {
                    const form = document.getElementById('applicant-form');
                    form.submit();
                }




                function calculateAverage(event) {
                    event.preventDefault(); // Prevent form submission and page refresh

                    const turnovers = [];

                    for (let i = 1; i <= 5; i++) {
                        const turnoverInput = document.getElementById(`turnover-${i}`);
                        const turnoverValue = Number(turnoverInput.value.trim());
                        turnovers.push(turnoverValue);
                    }

                    // Sort the turnovers in descending order
                    const sortedTurnovers = turnovers.sort((a, b) => b - a);

                    // Get the best three turnovers
                    const bestThreeTurnovers = sortedTurnovers.slice(0, 3);

                    // Calculate the average of the best three turnovers
                    const average = bestThreeTurnovers.reduce((sum, turnover) => sum + turnover, 0) / bestThreeTurnovers.length;

                    // Display the average on the page
                    const resultElement = document.getElementById('result');
                    resultElement.value = average.toFixed(2) + ' Lakhs';
                }
            </script>


        </div>

    </form>
</body>
