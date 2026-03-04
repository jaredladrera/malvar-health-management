

var reg = document.querySelector("#register")
if(reg){
  reg.addEventListener('click', register, false);
}


function register(){

    let uname = document.getElementById('uname');
    let pword = document.getElementById('pword');
    let full_name = document.getElementById('full_name');
    let address = document.getElementById('address');
    let contact = document.getElementById('contact');
    let gender = document.getElementById('gender');


    if (check(uname) && check(pword) && check(full_name) && check(address) && check(contact)) {


        $.ajax({

            url: 'objects/ajaxFetch.php',
            method: 'post',
            dataType: 'text',
            data: {
                key: 'register',
                uname: uname.value,
                pword: pword.value,
                full_name: full_name.value,
                address: address.value,
                contact: contact.value,
                gender: gender.value
            }, success: function(response){
                alert(response);
                window.location.href = 'index.php';
            }

        });

    }


}


var p_save = document.getElementById("p_save");
if(p_save){
  p_save.addEventListener('click', saving_patient, false);
}

function saving_patient(){

    var p_lname = document.getElementById('p_lname');
    var p_fname = document.getElementById('p_fname');
    var p_middle = document.getElementById('p_middle');
    var p_suffix = document.getElementById('p_suffix');
    var p_gender = document.getElementById('p_gender');

    var p_bday = document.getElementById('p_bday');
    var p_birthplace = document.getElementById('p_birthplace');
    var p_contact = document.getElementById('p_contact');
    var p_address = document.getElementById('p_address');
    var p_education = document.getElementById('p_education');

    var p_employment = document.getElementById('p_employment');
    var p_famember = document.getElementById('p_famember');
    var p_civil = document.getElementById('p_civil');
    var p_spause = document.getElementById('p_spause');
    var p_maiden = document.getElementById('p_maiden');

    var p_dswd = document.getElementById('p_dswd');
    var p_facility = document.getElementById('p_facility');
    var p_member = document.getElementById('p_member');
    var p_household = document.getElementById('p_household');
    var p_philhealth_member = document.getElementById('p_philhealth_member');

    var p_status = document.getElementById('p_status');
    var p_philhealth_no = document.getElementById('p_philhealth_no');
    var p_category = document.getElementById('p_category');
    var p_care_benefits = document.getElementById('p_care_benefits');

    // alert(p_status.value+ " - "+p_philhealth_no.value+" - "+p_category.value+" - "+p_care_benefits.value);


    if (check(p_lname) && check(p_fname) && check(p_middle) && check(p_suffix) && check(p_birthplace) && check(p_contact) && check(p_address) && check(p_facility) && check(p_household) && check(p_philhealth_no)) {


        $.ajax({

            url: '../objects/ajaxFetch.php',
            method: 'post',
            dataType: 'text',
            data: {
                key: 'add_patient',
                pfname: p_fname.value,
                plname: p_lname.value,
                pmiddle: p_middle.value,
                psuffix: p_suffix.value,
                pgender: p_gender.value,
                pbday: p_bday.value,
                pbirthplace: p_birthplace.value,
                pcontact: p_contact.value,
                paddress: p_address.value,
                peducation: p_education.value,
                pemployment: p_employment.value,
                pfamilymember: p_famember.value,
                pcivilstatus: p_civil.value,
                pspause: p_spause.value,
                pmaiden: p_maiden.value,    
                pdswd: p_dswd.value,
                pfacility: p_facility.value,
                pmember: p_member.value,
                phousehold: p_household.value,
                pphilhealthmember: p_philhealth_member.value,
                pphilhealthnumber: p_philhealth_no.value,
                pcategory: p_category.value,
                pcarebenefits: p_care_benefits.value,
                pstatus: p_status.value
            }, success: function(response){

                p_fname.value = "";
                p_lname.value = "";
                p_middle.value = "";
                p_suffix.value = "";
                p_gender.value = "Male";
                p_birthplace.value = "";
                p_contact.value = "";
                p_address.value = "";
                p_education.value = "";
                p_famember.value = "";
                p_spause.value = "";
                p_maiden.value = "";   
                p_facility.value = "";
                p_household.value = "";
                p_philhealth_no.value = "";

                 alert(response);
            }

        });
        
    }



}

  function displayUser(start, end){


    $.ajax({

      url: '../objects/ajaxFetch.php',
      method: 'post',
      dataType: 'text',  
      data: {
        key: 'getall_patient',
        start: start,
        end: end
      },success: function(response){

        if (response != 'full') {
              $('#tbl_patient').append(response);
                  start += end;
                  displayUser(start, end);
        }else{
          $('#p_table').DataTable();
        }
      }

    });

  }//End function


  // //GLOBAL VARIABLE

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
    var p_household = document.getElementById('d_household');
    var d_philhealth_member = document.getElementById('d_philhealth_member');

    var d_status = document.getElementById('d_status');
    var d_philhealth_no = document.getElementById('d_philhealth_no');
    var d_category = document.getElementById('d_category');
    var d_care_benefits = document.getElementById('d_care_benefits');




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
    var p_household = document.getElementById('d_household');
    var d_philhealth_member = document.getElementById('d_philhealth_member');

    var d_status = document.getElementById('d_status');
    var d_philhealth_no = document.getElementById('d_philhealth_no');
    var d_category = document.getElementById('d_category');
    var d_care_benefits = document.getElementById('d_care_benefits');

     var id_patient = document.getElementById('patient_id');


    function details(user_id){

         //document.getElementById('update_patient').style.visibility = "hidden";
          $('#update_patient').hide();
            $.ajax({

            url: '../objects/ajaxFetch.php',
            method: 'post',
            dataType: 'json',
            data: {
                key: 'patient_details',
                row_id: user_id
            },success: function(response){
                
                $("#patient_details").modal('show');

                id_patient.value = response.p_id,
                d_fname.value = response.name;
                d_lname.value = response.lname; 
                d_middle.value = response.mname; 
                d_suffix.value = response.suffix; 
                d_gender.value = response.gender; 
                d_bday.value = response.bday; 
                d_birthplace.value = response.bplace; 
                d_contact.value = response.contact; 
                d_address.value = response.resident; 
                d_education.value = response.education; 
                d_employment.value =response.emloyment; 
                d_famember.value = response.famember; 
                d_civil.value = response.civil; 
                d_spause.value = response.spause; 
                d_maiden.value = response.maiden;   
                d_dswd.value = response.dswd; 
                d_facility.value = response.fhn; 
                d_member.value = response.fpm; 
                d_household.value = response.hn; 
                d_philhealth_member.value = response.phm; 
                d_philhealth_no.value = response.phn; 
                d_category.value = response.ifmember; 
                d_care_benefits.value =response.pcb; 
                d_status.valu = response.status; 
            }

        });       
    }// end function



function login(){
    var username =  document.getElementById('log_username').value;
    var password = document.getElementById('log_password').value;

    if (username == '' || password == '') {


       $.ajax({

        url: 'objects/ajaxFetch.php',
        method: 'post',
        dataType: 'text',
        data: {
            key: 'invalid',
            username: username,
            password: password
        }, success: function(response){
            document.getElementById('login_status').innerHTML = response;    
        }

        });



    }else{

           $.ajax({

            url: 'objects/ajaxFetch.php',
            method: 'post',
            dataType: 'text',
            data: {
                key: 'login',
                username: username,
                password: password
            }, success: function(response){

                if (response == 'okay') {
                    window.location.href = 'index.php';
                }else if(response == 'admin'){
                     window.location.href = 'admin/admin_index.php';
                } else{
                    document.getElementById('login_status').innerHTML = response;    
                }
            }

            });


    }//else

    
}






 function check(caller){

    if (caller.value == '') {
        caller.style.borderColor = 'red';
        return false;
    }else{
        caller.style.borderColor = "";
        return true;
    }

}

    








// let sample = () => {
//     alert('sample is okay');
// }










