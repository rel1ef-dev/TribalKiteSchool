 <?php include('includes/header.php'); ?>

<style>
 .info-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 30px;
        }

        .info-card h2 {   
            color: #007bff;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .info-card p {
            font-size: 1rem;
            color: #333;
            line-height: 1.6;
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: bold;
            color: #007bff;
            margin-top: 20px;
        }

        .list-group-item {
            background-color: transparent;
            border: none;
            font-size: 1rem;
            color: #333;
        }

        .list-group-item i {
            color: #28a745;
            margin-right: 10px;
        }

        .info-card img {
            border-radius: 10px;
            max-width: 100%;
            margin-top: 20px;
        }

        .btn-cta {
            background-color: #007bff;
            color: white;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 16px;
            margin-top: 20px;
        }

        .btn-cta:hover {
            background-color: #0056b3;
        }

@media (max-width: 768px) {
    .info-card {
        padding: 15px;
    }
}

.response-box {
    padding: 20px;
    border-radius: 12px;
    background-color: #e6f7e6;
    color: #2e7d32;
    font-size: 16px;
    font-weight: 500;
    margin-top: 20px;
    border: 1px solid #c8e6c9;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

</style>

<div class="container-fluid d-flex align-items-center position-relative"
    style="background: url('assets/photo-1737069457970-0d45fc87ef01.avif') no-repeat center center / cover; height: 70vh;">

    <!-- Overlay -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;
                background-color: rgba(0, 0, 0, 0.5); z-index: 0;"></div>

    <!-- Overlay Content -->
    <div class="container h-100 position-relative z-1 d-flex justify-content-center align-items-center">
        <div class="text-center text-white">
            <h1 class="display-3">CONTACT US</h1>
            <h4 class="mb-4"> </h4>
        </div>
    </div>
</div>


<!-- Contact Form & Map -->
<div class="container my-5" style="border-radius:50px;">
    <div class="card p-4 shadow border-0">
        <h2 class="mb-4">Contact Us</h2>
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-md-6">
                <!-- <form action="contact.php" method="POST" name="sendmail"> -->
                <form id="contactForm">

                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" class="form-control rounded-pill" name="name" placeholder="Enter Your Name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Email</label>
                        <input type="email" class="form-control rounded-pill" name="email" placeholder="Enter Your Email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Your Phone </label>
                        <input type="number" class="form-control rounded-pill" name="phone" placeholder="Enter Your Number" required>
                    </div>
 
                    <!-- Styled Phone Input -->
                    <!-- <div class="mb-3">
                        <label for="phone" class="form-label">Contact Number</label>

                    </div> -->

                    <!-- <div class="mb-3">

                        <input type="tel" class="form-control rounded-pill custom-width" id="phone" name="phone"
                            placeholder="Enter your contact number" required>
                    </div> -->


                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="5" name="message" placeholder="Write your message..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary rounded-pill">Send Message</button>
                </form>
                <!-- <div id="formResponse"></div> -->
                <div id="formResponse" class="response-box" style="display: none;"></div>

            </div>

            <!-- Google Map -->
            <div class="col-md-6">
                <iframe
                    src="https://www.google.com/maps?q=-3.374694,39.993667&hl=en&z=14&output=embed"
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                    </iframe> 
            </div>

        </div>
    </div>
</div>




<div class="container my-5">
        <div class="info-card">
            <h2 class="text-center">Please Meet Us 20 Minutes Before Your Scheduled Lesson</h2>
            <p class="text-center">At TribalKiteSchool to check in and get geared up with your Instructor.</p>
            <p class="text-center">We want you to have the best experience possible, so please arrive on time and be ready for an exciting adventure!</p>

            <!-- Included Section -->
            <div class="section-title">Included:</div>
            <ul class="list-group">
                <li class="list-group-item"><i class="fas fa-check-circle"></i> Private one on one instruction with an IKO certified instructor</li>
                <li class="list-group-item"><i class="fas fa-check-circle"></i> Kite equipment and safety gear</li>
                <li class="list-group-item"><i class="fas fa-check-circle"></i> Radio helmet for communications while in water</li>
                <li class="list-group-item"><i class="fas fa-check-circle"></i> Gear insurance</li>
                <li class="list-group-item"><i class="fas fa-check-circle"></i> IKO certification</li>
                <li class="list-group-item"><i class="fas fa-check-circle"></i> Parking</li>
            </ul>

            <!-- Not Included Section -->
            <div class="section-title">Not Included:</div>
            <ul class="list-group">
                <li class="list-group-item"><i class="fas fa-times-circle"></i> Tips</li>
            </ul>

            <!-- What to Bring Section -->
            <div class="section-title">What to Bring:</div>
            <ul class="list-group">
                <li class="list-group-item"><i class="fas fa-umbrella-beach"></i> Bathing suit</li>
                <li class="list-group-item"><i class="fas fa-towel"></i> Towel</li>
                <li class="list-group-item"><i class="fas fa-clothes-hanger"></i> Change of dry clothes</li>
                <li class="list-group-item"><i class="fas fa-water"></i> Water</li>
            </ul>
            <p class="text-center">We have UPF shirts, towels, and sunscreen available at our Shop on site.</p>

            <!-- About Tribal Kite School -->
            <div class="section-title">About Tribal Kite School :</div>
            <p>Tribal Kite School was born out of a dream that any kiter would have. Our aim is to show you that kiteboarding is not only a ton of fun but also a lifestyle.</p>
            <p>This sport inspires many of us to keep connecting with each other, with nature, and to enjoy life to the fullest. If you turn to the right school, Kiteboarding is a safe and relatively easy sport to learn.</p>
            <p>We have been teaching kiteboarding since 2010 prior to that all over the world. Our safety standards and internationally approved teaching method (IKO) will give you a great experience and bring a tremendous amount of fun into your active Caribbean holiday.</p>

             
        </div>
    </div>














<!-- intl-tel-input JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.17/js/utils.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.17/js/intlTelInput.min.js"></script>




<script> 




    document.getElementById('contactForm').addEventListener('submit', function (e) {
 

    e.preventDefault(); 

    const form = e.target;
    const formData = new FormData(form);

    fetch('sendmail.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(result => { 

        document.getElementById('formResponse').innerHTML = '<strong>Thank you!</strong> Your message has been sent successfully.';
        document.getElementById('formResponse').style.display = 'block';

        form.reset(); // clear the form
    })
    .catch(error => {
        document.getElementById('formResponse').innerHTML = 'Something went wrong.';
        console.error('Error:', error);
    });
});
</script>




<script>
const input = document.querySelector("#phone");
const iti = window.intlTelInput(input, {
    initialCountry: "auto",
    geoIpLookup: function(callback) {
        fetch("https://ipinfo.io/json?token=<your_token_here>")
            .then((resp) => resp.json())
            .then((resp) => {
                const countryCode = (resp && resp.country) ? resp.country : "us";
                callback(countryCode);
            })
            .catch(() => {
                callback("us");
            });
    },
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.17/js/utils.js"
});
</script>


<?php include('includes/footer.php'); ?>