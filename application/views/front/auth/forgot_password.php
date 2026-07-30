<link rel="stylesheet" href="<?php echo base_url('resources/front/css/auth.css'); ?>">

<div class="forgot-container">

    <!-- LEFT SIDE -->
    <div class="forgot-form">

        <h1>Forgot Password</h1>

        <?php
        if($this->session->flashdata('error'))
        {
            echo '<div class="forgot-message forgot-error">'
                .$this->session->flashdata('error').
                '</div>';
        }

        if($this->session->flashdata('message'))
        {
            echo '<div class="forgot-message forgot-success">'
                .$this->session->flashdata('message').
                '</div>';
        }
        ?>

        <form action="<?php echo base_url('index.php/home/send_new_password'); ?>" method="post">

            <input type="email"
                   name="email"
                   placeholder="Enter your Email"
                   required>

            <button type="submit">
                Send Password
            </button>

        </form>

    </div>


    <!-- RIGHT SIDE -->
    <div class="forgot-panel">

        <h2>Welcome<br>Back!</h2>

        <h3>Need help accessing<br>your account?</h3>

        <p>
            Enter the email address<br>
            associated with your account<br>
            and we will send you a<br>
            new password securely.
        </p>

        
    </div>

</div>