<div class="container">
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="card animated fadeIn w-100 p-3">
                <div class="card-body">
                    <h4>User Profile</h4>
                    <hr/>
                    <div class="container-fluid m-0 p-0">
                        <div class="row m-0 p-0">
                            <div class="col-md-4 p-2">
                                <label>Email Address</label>
                                <input readonly id="email" placeholder="User Email" class="form-control" type="email"/>
                            </div>
                            <div class="col-md-4 p-2">
                                <label>First Name</label>
                                <input id="firstName" placeholder="First Name" class="form-control" type="text"/>
                            </div>
                            <div class="col-md-4 p-2">
                                <label>Last Name</label>
                                <input id="lastName" placeholder="Last Name" class="form-control" type="text"/>
                            </div>
                            <div class="col-md-4 p-2">
                                <label>Mobile Number</label>
                                <input id="mobile" placeholder="Mobile" class="form-control" type="mobile"/>
                            </div>
                            <div class="col-md-4 p-2">
                                <label>Password</label>
                                <input id="password" placeholder="User Password" class="form-control" type="password"/>
                            </div>
                        </div>
                        <div class="row m-0 p-0">
                            <div class="col-md-4 p-2">
                                <button onclick="onUpdate()" class="btn mt-3 w-100  bg-gradient-primary">Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    getProfile();
    async function getProfile() {
        showLoader();
        let res = await axios.get('/user-profile');
        hideLoader();
        if (res.data['status'] === 'success' && res.status === 200) {
            let user = res.data['data'];
            document.getElementById('email').value = user.email;
            document.getElementById('firstName').value = user.firstName;
            document.getElementById('lastName').value = user.lastName;
            document.getElementById('mobile').value = user.mobile;
            document.getElementById('password').value = '';
        } else {
            successToast(res.data['message']);
        }
    }

    async function onUpdate() {
        let firstName = document.getElementById('firstName').value;
        let lastName = document.getElementById('lastName').value;
        let mobile = document.getElementById('mobile').value;
        let password = document.getElementById('password').value;

        if (firstName.length === 0) {
            errorToast("First Name is required");
        } else if (lastName.length === 0) {
            errorToast("Last Name is required");
        } else if (mobile.length === 0) {
            errorToast("Mobile is required");
        } else if (password.length === 0) {
            errorToast("Password is required to update profile");
        } else {
            try{
                showLoader();
                let res = await axios.post('/user-update', {
                    first_name: firstName,
                    last_name: lastName,
                    mobile: mobile,
                    password: password
                });
                hideLoader();

                if (res.data['status'] === 'success' && res.status === 200) {
                    successToast(res.data['message']);
                    await getProfile();
                }
            }catch(error){
                if(error.response.status === 500 && error.response.data['status'] === 'failed'){
                    hideLoader();
                    errorToast(error.response.data['message']);
                }
            }
        }
    }

</script>

