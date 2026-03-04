
<style>
    
.onoffswitch {
    position: relative; width: 90px;
    -webkit-user-select:none; -moz-user-select:none; -ms-user-select: none;
}
.onoffswitch-checkbox {
    display: none;
}
.onoffswitch-label {
    display: block; overflow: hidden; cursor: pointer;
    border: 2px solid #999999; border-radius: 20px;
}
.onoffswitch-inner {
    display: block; width: 200%; margin-left: -100%;
    transition: margin 0.3s ease-in 0s;
}
.onoffswitch-inner:before, .onoffswitch-inner:after {
    display: block; float: left; width: 50%; height: 30px; padding: 0; line-height: 30px;
    font-size: 14px; color: white; font-family: Trebuchet, Arial, sans-serif; font-weight: bold;
    box-sizing: border-box;
}
.onoffswitch-inner:before {
    content: "ON";
    padding-left: 10px;
    background-color: #34A7C1; color: #FFFFFF;
}
.onoffswitch-inner:after {
    content: "OFF";
    padding-right: 10px;
    background-color: #EEEEEE; color: #999999;
    text-align: right;
}
.onoffswitch-switch {
    display: block; width: 18px; margin: 6px;
    background: #FFFFFF;
    position: absolute; top: 0; bottom: 0;
    right: 56px;
    border: 2px solid #999999; border-radius: 20px;
    transition: all 0.3s ease-in 0s; 
}
.onoffswitch-checkbox:checked + .onoffswitch-label .onoffswitch-inner {
    margin-left: 0;
}
.onoffswitch-checkbox:checked + .onoffswitch-label .onoffswitch-switch {
    right: 0px; 
}

</style>

<div class="modal fade" id="patient_details" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-full" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Patient Details</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body p-4" id="result">

                <div class="form-group">
                    <label>Edit Patient Data</label>
                <div class="onoffswitch">
                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="myonoffswitch">
                    <label class="onoffswitch-label" for="myonoffswitch">
                        <span class="onoffswitch-inner"></span>
                        <span class="onoffswitch-switch"></span>
                    </label>
                </div>
                    
                </div>
                        <input type="hidden" id="patient_id">

                      <div class="row">
                            <div class="col-md-4">
                                Last Name (Apelyido)<input type="text" class="form-control" id="d_lname" disabled>
                            </div>
                            <div class="col-md-3">
                                First Name (Pangalan)<input type="text" class="form-control" id="d_fname" disabled>
                            </div>
                            <div class="col-md-3">
                                Middle Name (Gitna)<input type="text" class="form-control" id="d_middle" disabled>
                            </div>
                            <div class="col-md-2">
                                Suffix (<i>ex.</i> Jr. Sr.)<input type="text" class="form-control" id="d_suffix" disabled>
                            </div>
                      </div><hr>
                      <div class="row">
                            <div class="col-md-3">
                                Gender <select class="form-control" id="d_gender" disabled>
                                    <option>Male</option>
                                    <option>Female</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                Birthdate (Kapanganakan)<input type="date" class="form-control" id="d_bday" disabled>
                            </div>
                            <div class="col-md-3">
                                Birthplace<input type="text" class="form-control" id="d_birthplace" disabled>
                            </div>
                            <div class="col-md-3">
                                Contact Number<input type="number" class="form-control" id="d_contact" disabled>
                            </div>
                      </div><hr>
                      <div class="row">
                            <div class="col-md-3">
                                Resident Address<input type="text" class="form-control" id="d_address" disabled>
                            </div>
                            <div class="col-md-3">
                                Educational Attainment <select class="form-control" id="d_education" disabled>
                                    <option>No Formal Education</option>
                                    <option>High School</option>
                                    <option>College</option>
                                    <option>Elementary</option>
                                    <option>Vocational</option>
                                    <option>Post Graduate</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                Employment Status<select class="form-control" id="d_employment" disabled>
                                    <option>Student</option>
                                    <option>Employed</option>
                                    <option>Unemployed</option>
                                    <option>Unknown</option>
                                    <option>Retired</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                Family Member<select class="form-control" id="d_famember" disabled>
                                    <option>Father</option>
                                    <option>Mother</option>
                                    <option>Son</option>
                                    <option>Daughter</option>
                                    <option>Others</option>
                                </select>
                            </div>      
                      </div><hr>
                      <div class="row">
                            <div class="col-md-3">
                                Civil Status <select class="form-control" id="d_civil" disabled>
                                    <option>Single</option>
                                    <option>Married</option>
                                    <option>Annuled</option>
                                    <option>Widow</option>
                                    <option>Seperated</option>
                                    <option>Co-Habitation</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                Spouse Name<input type="text" class="form-control" placeholder="Activate if married" id="d_spause" disabled>
                            </div> 
                            <div class="col-md-4">
                                Maiden Name (for married women)<input type="text" class="form-control" placeholder="Activate if married" id="d_maiden" disabled>
                            </div>      
                      </div><hr>
                      <div class="row">
                            <div class="col-md-2">
                                DSWD NHTS? <select class="form-control" id="d_dswd" disabled>
                                    <option>Yes</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                Facility Household No.<input type="text" class="form-control"  placeholder="" id="d_facility" disabled>
                            </div> 
                            <div class="col-md-2">
                                4Ps Member? <select class="form-control" id="d_member" disabled>
                                    <option>Yes</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                Household No.<input type="text" class="form-control" placeholder="" id="d_household" disabled>
                            </div>      
                      </div><hr>
                      <div class="row">
                            <div class="col-md-2">
                                PhilHealth Member<select class="form-control" id="d_philhealth_member" disabled>
                                    <option>Yes</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                Status Type <select class="form-control" id="d_status" disabled>
                                    <option>Member</option>
                                    <option>Dependent</option>
                                </select>           
                            </div> 
                            <div class="col-md-2">
                            PhilHealth No.<input type="text" class="form-control"  placeholder="" id="d_philhealth_no" disabled>
                            </div>
                            <div class="col-md-3">
                                If Member, Indicate Category <select class="form-control" id="d_category" disabled>
                                    <option>FE-Private</option>
                                    <option>FE-Government</option>
                                    <option>IE</option>
                                    <option>Others</option>
                                </select>  
                            </div>
                            <div class="col-md-3">
                                Primary Care Benefit Member? <select class="form-control" id="d_care_benefits" disabled>
                                    <option>Yes</option>
                                    <option>No</option>
                                </select>           
                            </div>          
                      </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="updata_btn">Update</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>


     //GLOBAL VARIABLE

    var d_lname = document.getElementById('d_lname');
    var d_fname = document.getElementById('d_fname');
    var d_middle = document.getElementById('d_middle');
    var d_suffix = document.getElementById('d_suffix');
    var d_gender = document.getElementById('d_gender');

    var d_bday = document.getElementById('d_bday');
    var d_birthplace = document.getElementById('d_birthplace');
    var d_contact = document.getElementById('d_contact');
    var d_address = document.getElementById('d_address');
    var d_education = document.getElementById('d_education');

    var d_employment = document.getElementById('d_employment');
    var d_famember = document.getElementById('d_famember');
    var d_civil = document.getElementById('d_civil');
    var d_spause = document.getElementById('d_spause');
    var d_maiden = document.getElementById('d_maiden');

    var d_dswd = document.getElementById('d_dswd');
    var d_facility = document.getElementById('d_facility');
    var d_member = document.getElementById('d_member');
    var d_household = document.getElementById('d_household');
    var d_philhealth_member = document.getElementById('d_philhealth_member');

    var d_status = document.getElementById('d_status');
    var d_philhealth_no = document.getElementById('d_philhealth_no');
    var d_category = document.getElementById('d_category');
    var d_care_benefits = document.getElementById('d_care_benefits');
      var dp_id = document.getElementById('patient_id');

 
     var cb = document.getElementById('myonoffswitch');
     cb.addEventListener('click', checking);

     function checking(){
                if (cb.checked == true) {
                     
                     // document.getElementById('update_patient').style.visibility = "";
                     //$('#updata_btn').hide();

                    d_lname.disabled = false; 
                    d_fname.disabled = false;  
                    d_middle.disabled = false;  
                    d_suffix.disabled = false;  
                    d_gender.disabled = false;  
                    d_bday.disabled = false;  
                    d_birthplace.disabled = false; 
                    d_contact.disabled = false;  
                    d_address.disabled = false;  
                    d_education.disabled = false;  
                    d_employment.disabled = false;  
                    d_famember.disabled = false;  
                    d_civil.disabled = false;  
                    d_spause.disabled = false;  
                    d_maiden.disabled = false;  
                    d_dswd.disabled = false;  
                    d_facility.disabled = false;  
                    d_member.disabled = false; 
                    d_household.disabled = false; 
                    d_philhealth_member.disabled = false;  
                    d_status.disabled = false;  
                    d_philhealth_no.disabled = false; 
                    d_category.disabled = false;  
                    d_care_benefits.disabled = false;  

                }else{

                   // document.getElementById('update_patient').style.visibility = "hidden";
                   // $('#update_patient').hide();
                    d_lname.disabled = true; 
                    d_fname.disabled = true;  
                    d_middle.disabled = true;  
                    d_suffix.disabled = true;  
                    d_gender.disabled = true;  
                    d_bday.disabled = true;  
                    d_birthplace.disabled = true; 
                    d_contact.disabled = true;  
                    d_address.disabled = true;  
                    d_education.disabled = true;  
                    d_employment.disabled = true;  
                    d_famember.disabled = true;  
                    d_civil.disabled = true;  
                    d_spause.disabled = true;  
                    d_maiden.disabled = true;  
                    d_dswd.disabled = true;  
                    d_facility.disabled = true;  
                    d_member.disabled = true; 
                    d_household.disabled = true; 
                    d_philhealth_member.disabled = true;  
                    d_status.disabled = true;  
                    d_philhealth_no.disabled = true; 
                    d_category.disabled = true;  
                    d_care_benefits.disabled = true;  

                }
     }

document.getElementById('updata_btn').addEventListener('click', edit, false);
  
         function edit(){
                
          
                    $.ajax({

                        url: '../objects/ajaxFetch.php',
                        method: 'post',
                        dataType: 'text',
                        data: {
                            key: 'update_data',
                            d_id: dp_id.value,
                            d_lname: d_lname.value,
                            d_fname: d_fname.value, 
                            d_middle: d_middle.value,
                            d_suffix: d_suffix.value,
                            d_gender: d_gender.value,
                            d_bday: d_bday.value,
                            d_birthplace: d_birthplace.value,
                            d_contact: d_contact.value,
                            d_address: d_address.value,
                            d_education: d_education.value,
                            d_employment: d_employment.value,
                            d_famember: d_famember.value,
                            d_civil: d_civil.value,
                            d_spause: d_spause.value,
                            d_maiden: d_maiden.value, 
                            d_dswd:  d_dswd.value,
                            d_facility:  d_facility.value,
                            d_member: d_member.value,
                            d_household: d_household.value,
                            d_philhealth_member: d_philhealth_member.value,
                            d_status: d_status.value,
                            d_philhealth_no: d_philhealth_no.value,
                            d_category: d_category.value,
                            d_care_benefits: d_care_benefits.value,

                        }, success: function(response){
                          
                            alert(response);
                        }

                    });
            
         }

        function delete_patient(row_id){

                if (confirm('Are you sure?')) {

                    $.ajax({

                        url: '../objects/ajaxFetch.php',
                        method: 'post',
                        dataType: 'text',
                        data: {
                            key: 'delete_patient',
                            row_id: row_id
                        }, success: function(response){
                            $("#details_name_"+row_id).parent().remove();
                            alert(response);
                        }

                    });

                   }

        } 
    
</script>