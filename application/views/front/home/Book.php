<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */


echo '<div class = "book-container" id="book-sect">'
.'<div class ="book-section">'
. '<span class = "stories-tag"> BEGIN </span>'
.'<h1>'
         . ' Begin Your <span class="pur"> Healing <br> Journey </span>'
.' </h1>'
.'<p> Reach out for a personal consultation. Every journey begins with a single <br> intention — yours starts here.'
.'</p>'
.'<div class = "contact-info">'
.'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"'
. ' fill="none" stroke="gold" stroke-width="2" stroke-linecap="round" '
. 'stroke-linejoin="round" class="lucide lucide-mail text-[var(--gold)]" '
. 'aria-hidden="true"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>'
. '<rect x="2" y="4" width="20" height="16" rx="2"></rect></svg>'
. '<span> connect@krystalveda.com </span>'
.'</div>'        
        
.'<div class = "phone-no">'
.'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"'
. ' fill="none" stroke="gold" stroke-width="2" stroke-linecap="round" '
. 'stroke-linejoin="round" class="lucide lucide-phone text-[var(--gold)]"'
. ' aria-hidden="true"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 '
. '15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 ;0 1 2-2h3a2 '
. '2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"></path></svg>'
.'<span> +91 98XXX XXXXX </span>'         
.'</div>'
        
.'<div class = "location">'
.'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" '
. 'fill="none" stroke="gold" stroke-width="2" stroke-linecap="round" stroke-line'
. 'join="round" class="lucide lucide-map-pin text-[var(--gold)]" aria-hidden="true">'
. '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 '
. '10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>'        
. '<span> Online & In-person Sessions </span>'
.'</div>'
    .'</div>';

      
echo '<div class="form-box">'
.'<form id="bookingForm" action="'.base_url().'home/update_booking_enquiry" method="post">'
.'<div class = "form-row">'
        .'<div class = "form-group">'
        .'<label> NAME </label>'
        .'<input type="text" name="name" id="name" placeholder="Your Full Name">'
        .'<div>'
        . form_error('name', '<div class = "error">','</div>')
        .'</div>'
        .'</div>'
        
        .'<div class = "form-group">'
        .'<label> EMAIL </label>'
        .'<input type="email" name="email" id="email" placeholder="you@example.com">'
        .'<div>'
        . form_error('email', '<div class = "error">','</div>')
        .'</div>'
        .'</div>'
        
        .'<div class = "form-group">'
        .'<label> PHONE </label>'   
        .'<input type="text" name="phone" id="phone" placeholder="+91">'
        .'<div>'
        . form_error('phone', '<div class = "error">','</div>')
        .'</div>'
        .'</div>'
        
        .'<div class = "form-group">'
        .'<label> SERVICES INTERESTED IN </label>'
        .'<select name="service" id="service">'
            .'<option value=""> -- Select a Service -- </option>'
            .'<option> Reiki Healing </option>'
            .'<option> Crystal Healing Therapy </option>'
            .'<option> Numerology Consultation </option>'
            .'<option> Name Correction </option>'
            .'<option> Vastu Shastra </option>'
            .'<option> Energy Balancing </option>'
            .'<option> Chakra Healing </option>'
            .'<option> Holistic Wellness Guidance </option>'
        .'</select>'
        .'<div>'
        . form_error('service', '<div class = "error">','</div>')
        .'</div>'
        .'</div>'
        .'</div>'
        .'<label class="mode-label">PREFERRED MODE</label>'

        .'<div class="radio-row">'
           .' <label class="radio-box">'
                .'<input type="radio" name="mode" value="Online" checked>'
                .'Online'
            .'</label>'

            .'<label class="radio-box">'
                .'<input type="radio" name="mode" value="In-person">'
                .'In-person'
           .' </label>'
        .'<div>'
        . form_error('mode', '<div class = "error">','</div>')
        .'</div>'
        .'</div>'
        
        .'<div class = "form-group">'
        .'<label> MESSAGE </label>'
        .'<textarea name="message" id="message" placeholder="Share what brings you here..."></textarea>'
        .'</div>'
        .(isset($formStatus) && $formStatus == 'success'
    ? '<div id="formMessage" class="success-message">' . $formMessage . '</div>'
    : '<div id="formMessage"></div>')
                
        .'<div>'
        . form_error('message', '<div class = "error">','</div>')
        .'</div>'
        
        
        
        .'<button type="submit" class="submit-btn" id="submitBtn">
    Begin Your Healing Journey
</button>'
.'</form>'
.'</div>'
.'</div>'
        
. '</div>';


 