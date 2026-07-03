<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

echo '<div class = "stories-section">'
 . '<span class = "stories-tag"> Stories </span>'
 .'<h1>'
         . 'Words from <span class="color">Healed Hearts </span>'
    .' </h1>'
.'<div class="stories-card" >'
.'<div class = "quote-icon"> " </div>'
        
.'<p class="stories-text" id = "storyText"> “I experienced emotional peace and clarity after <br> Reiki sessions with Dr. Ankita <br> Truly transformative.”'
.'</p>'
.'<div class = "stars"> * * * * * </div>'
.'<div class = "name" id = "storyName"> Priya S.</div>'       
.'<div class = "city" id = "storyCity"> Mumbai </div>'     

  .'</div>'

     
       
  .'<div class="pagination">'
 .'<button class="nav-btn" id="prevBtn">&#8249;</button>'
 .'<span class="dot active"></span>'
 .'<span class="dot"></span>'
 .'<span class="dot"></span>'
  .'<span class="dot"></span>'
 .'<button class="nav-btn" id="nextBtn">&#8250;</button>'
. '</div>'
        
        
        .'</div>';
?>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const testimonials = [
        {
            text: "I experienced emotional peace and clarity after Reiki sessions with Dr. Ankita. Truly transformative.",
            name: "Priya S.",
            city: "MUMBAI"
        },
        {
            text: "The Vastu consultation transformed the energy of our home — relationships and prosperity have flourished since.",
            name: "Rohit M.",
            city: "PUNE"
        },
        {
            text: "Numerology guidance helped me align with my life purpose. I finally feel I'm walking my own path.",
            name: "Ananya K.",
            city: "BENGALURU"
        },
        {
            text: "Crystal healing brought me a sense of grounding I hadn't felt in years. Krystal Veda is pure light.",
            name: "Meera D.",
            city: "DELHI"
        }
    ];

    let current = 0;

    const storyText = document.getElementById("storyText");
    const storyName = document.getElementById("storyName");
    const storyCity = document.getElementById("storyCity");

    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");

    function updateStory() {
        storyText.innerHTML = testimonials[current].text;
        storyName.innerHTML = testimonials[current].name;
        storyCity.innerHTML = testimonials[current].city;
    }

    nextBtn.addEventListener("click", function () {
        current++;

        if (current >= testimonials.length) {
            current = 0;
        }

        updateStory();
    });

    prevBtn.addEventListener("click", function () {
        current--;

        if (current < 0) {
            current = testimonials.length - 1;
        }

        updateStory();
    });

});
</script>