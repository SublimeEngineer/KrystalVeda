<div class="profile-wrapper">
    <div class="profile-title">

Edit Profile
    </div>
    <div class="profile-box"> 

        

        <form class="profile-form"
              action="<?php echo base_url('index.php/home/update_profile'); ?>"
              method="post">

            <input type="text"
                   name="name"
                   value="<?php echo isset($profile->name) ? htmlspecialchars($profile->name) : ''; ?>"
                   placeholder="Full Name"
                   required>

            <input type="text"
                   name="mobile"
                   value="<?php echo isset($profile->mobile) ? htmlspecialchars($profile->mobile) : ''; ?>"
                   placeholder="Mobile Number"
                   required>

            <input type="text"
                   name="gender"
                   value="<?php echo isset($profile->gender) ? htmlspecialchars($profile->gender) : ''; ?>"
                   placeholder="Gender">

            <input type="text"
                   name="address"
                   value="<?php echo isset($profile->address) ? htmlspecialchars($profile->address) : ''; ?>"
                   placeholder="Address">

            <input type="text"
                   name="city"
                   value="<?php echo isset($profile->city) ? htmlspecialchars($profile->city) : ''; ?>"
                   placeholder="City">

            <input type="text"
                   name="pincode"
                   value="<?php echo isset($profile->pincode) ? htmlspecialchars($profile->pincode) : ''; ?>"
                   placeholder="Pincode">

            <button type="submit">
                Update Profile
            </button>

        </form>

    </div>

</div>