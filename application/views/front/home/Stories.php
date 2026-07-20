<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

echo '<div class = "stories-section" id="story-sect">'
 . '<span class = "stories-tag"> Stories </span>'
 .'<h1>'
         . 'Words from <span class="color">Healed Hearts </span>'
    .' </h1>'
.'<div class="stories-card">'
    .'<div id="storyContentMock">'
        .'<div class = "quote-icon"> " </div>'
        .'<p class="stories-text" id = "storyText"> “I experienced emotional peace and clarity after <br> Reiki sessions with Dr. Ankita <br> Truly transformative.”</p>'
        .'<div class = "stars"> * * * * * </div>'
        .'<div class = "name" id = "storyName"> Priya S.</div>'        
        .'<div class = "city" id = "storyCity"> Mumbai </div>'     
    .'</div>'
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

    const storyContentMock = document.getElementById("storyContentMock");
    const storyText = document.getElementById("storyText");
    const storyName = document.getElementById("storyName");
    const storyCity = document.getElementById("storyCity");

    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");
    
    const dots = document.querySelectorAll(".pagination .dot");

    function updateStory(direction) {
        const moveValue = direction === "next" ? "30px" : "-30px";

        dots.forEach((dot, index) => {
            if (index === current) {
                dot.classList.add("active");
            } else {
                dot.classList.remove("active");
            }
        });

        const fadeOut = storyContentMock.animate([
            { opacity: 1, transform: "translateX(0px)" },
            { opacity: 0, transform: `translateX(${-parseFloat(moveValue)}px)` }
        ], { duration: 120, easing: "ease-in" });

        fadeOut.onfinish = function() {
            storyText.innerHTML = testimonials[current].text;
            storyName.innerHTML = testimonials[current].name;
            storyCity.innerHTML = testimonials[current].city;
 
            storyContentMock.animate([
                { opacity: 0, transform: `translateX(${moveValue})` },
                { opacity: 1, transform: "translateX(0px)" }
            ], { duration: 200, easing: "ease-out" });
        };
    }

    nextBtn.addEventListener("click", function () {
        current++;

        if (current >= testimonials.length) {
            current = 0;
        }

        updateStory("next");
    });

    prevBtn.addEventListener("click", function () {
        current--;

        if (current < 0) {
            current = testimonials.length - 1;
        }

        updateStory("prev");
    });

});
</script>