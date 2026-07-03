<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

echo '<div class = "book-container" id = "book-sect">'
.'<div class ="book-section">'
. '<span class = "stories-tag"> BEGIN </span>'
.'<h1>'
         . ' Begin Your <span class="book"> Healing <br> Journey </span>'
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
        
        

echo validation_errors('<div class="error">','</div>');

echo form_open('home/submit_form');

echo '<div class="form-box">'

.'<div class="form-row">'

        .'<div class="form-group">'
            .'<label>NAME</label>'
            .'<input type="text" name="name" placeholder="Your Full Name" value="'.set_value('name').'">'
        .'</div>'

        .'<div class="form-group">'
            .'<label>EMAIL</label>'
            .'<input type="email" name="email" placeholder="you@example.com" value="'.set_value('email').'">'
        .'</div>'

        .'<div class="form-group">'
            .'<label>PHONE</label>'
            .'<input type="text" name="phone" placeholder="+91" value="'.set_value('phone').'">'
        .'</div>'

        .'<div class="form-group">'
            .'<label>SERVICES INTERESTED IN</label>'
            .'<select name="service">'

                .'<option value="">Select Service</option>'

                .'<option value="Reiki Healing">Reiki Healing</option>'
                .'<option value="Crystal Healing Therapy">Crystal Healing Therapy</option>'
                .'<option value="Numerology Consultation">Numerology Consultation</option>'
                .'<option value="Name Correction">Name Correction</option>'
                .'<option value="Vastu Shastra">Vastu Shastra</option>'
                .'<option value="Energy Balancing">Energy Balancing</option>'
                .'<option value="Chakra Healing">Chakra Healing</option>'
                .'<option value="Holistic Wellness Guidance">Holistic Wellness Guidance</option>'

            .'</select>'
        .'</div>'

        .'<label class="mode-label">PREFERRED MODE</label>'

        .'<div class="radio-row">'

            .'<label class="radio-box">'
                .'<input type="radio" name="mode" value="Online" checked>'
                .'Online'
            .'</label>'

            .'<label class="radio-box">'
                .'<input type="radio" name="mode" value="In-person">'
                .'In-person'
            .'</label>'

        .'</div>'

        .'<div class="form-group">'
            .'<label>MESSAGE</label>'
            .'<textarea name="message" placeholder="Share what brings you here...">'.set_value('message').'</textarea>'
        .'</div>'

        .'<button type="submit" class="submit-btn">'
            .'Begin Your Healing Journey'
        .'</button>'

.'</div>'
.'</form>'        
.'</div>'
.'</div>';


