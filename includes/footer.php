<!-- End Of Testimonials  -->
<footer class="bg-dark text-white py-4">
    <div class="container" style="padding-top:20px;">
        <div class="row text-start justify-content-between">
            <!-- About Section -->
            <div class="col-md-4 mb-4 px-4">
                <h5>About Us</h5>
                <p>
                    Tribal Kite School is your premier destination for kitesurfing adventures on the East African coast.
                    With certified instructors, top-quality equipment, and stunning beachside locations, we provide
                    safe,
                    fun, and unforgettable kitesurfing experiences for all skill levels.
                </p>
            </div>

            <!-- Quick Links Section - Centered -->
            <div class="col-md-3 mb-4 px-4 mx-auto text-center">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-white">Home</a></li>
                    <li><a href="index.php#aboutus" class="text-white">About</a></li>
                    <li><a href="index.php#ourcourses" class="text-white">Courses</a></li>
                    <li><a href="contact.php" class="text-white">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info Section -->
            <div class="col-md-4 mb-4 px-4">
                <h5>Contact Us</h5>
                <ul class="list-unstyled">
                    <li>Email: <a href="mailto:info@example.com" class="text-white">kite@tribalsand.com</a></li>
                    <li>Phone: <a href="" class="text-white">+254 (0) 11 6005008</a></li>
                    <li>Whatsapp: <a href="https://wa.me/254116005008?text=Hi%20I%20am%20interested%20in%20learning%20more%20about%20your%20courses.%20Can%20you%20share%20the%20details%3F" target="_blank"  class="text-white">+254 (0) 11 6005008</a></li>
                    <li>FB: <a href="https://www.facebook.com/profile.php?id=61579901023765" target="_blank"   class="text-white">www.facebook.com/Tribalkiteschool </a></li>
                </ul>     
            </div>    

            <!-- <div class="col-md-6 mb-4 px-4">
                <h5>Contact Us</h5>
                <ul class="list-unstyled">
                    <li>Email: <a href="mailto:info@example.com" class="text-white">kite@tribalsand.com</a></li>
                    <li>Phone: <a href="" class="text-white">+254 (0) 11 6005008</a></li>
                    <li>Whatsapp: <a href="" class="text-white">+254 (0) 11 6005008</a></li>
                    <li>FB: <a href="https://www.facebook.com/profile.php?id=61579901023765" class="text-white">
                        https://www.facebook.com/Tribalkiteschool
                    </a></li>
                </ul>
            </div> -->
        </div>

        <!-- Social Media and Copyright -->
        <div class="row mt-4">   
            <div class="col text-center">
                <p class="mb-2">© 2026 TribalKiteSchool. All Rights Reserved.</p>
                <!-- <div class="social-icons">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                </div> -->
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

<script>
window.addEventListener("scroll", function() {
    let navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

//old code
let currentIndex = 0;

function moveSlide(direction) {
    const blogCards = document.getElementById("blogCards");
    const totalCards = blogCards.children.length;
    const cardWidth = blogCards.children[0].offsetWidth + 20; // Adjust for spacing
    currentIndex += direction;
    if (currentIndex < 0) currentIndex = totalCards - 2; // Show two at a time
    if (currentIndex >= totalCards - 1) currentIndex = 0;
    blogCards.style.transform = `translateX(${-currentIndex * cardWidth
        }px)`;
}

let currentSlide = 0;

function moveTestimonial(direction) {
    const blogCards = document.getElementById("testimonialSlider");
    const totalCards = blogCards.children.length;
    const cardWidth = blogCards.children[0].offsetWidth + 20; // Adjust for spacing
    currentSlide += direction;
    if (currentSlide < 0) currentSlide = totalCards - 2; // Show two at a time
    if (currentSlide >= totalCards - 1) currentSlide = 0;
    blogCards.style.transform = `translateX(${-currentSlide * cardWidth
        }px)`;
}

// Show the loader when the page is loading
window.addEventListener("load", () => {
    document.getElementById("loader").classList.add("show");
});

// Hide the loader when the page is fully loaded
window.addEventListener("load", () => {
    setTimeout(() => {
        document.getElementById("loader").style.display = "none";
    }, 1000); // Delay to keep loader visible for a while after loading
});
</script>


</body>

</html>