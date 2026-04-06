<?php include('includes/header.php'); ?>
<style>
   /* Back image styling */
.back-image {
    width: 75%;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

/* Front image styling - overlapping */
.front-image {
    width: 55%;
    position: absolute;
    right: 0;
    bottom: -40px;
    border-radius: 20px;
    border: 4px solid white;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

/* Glow effect behind images */
.position-relative::after {
    content: "";
    position: absolute;
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, #e8f5ff 0%, transparent 70%);
    top: -40px;
    left: -40px;
    z-index: -1;
    opacity: 0.7;
}

</style>

<!-- HERO SECTION -->
<section class="vh-100 position-relative d-flex align-items-center justify-content-center"
         style="background: url('assets/hero-float.jpg') center center/cover no-repeat;">

    <!-- Gradient Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100"
         style="background: linear-gradient(to bottom, rgba(0,0,0,0.45), rgba(255,255,255,0.5));">
    </div>

    <!-- Content -->
    <div class="container position-relative text-center text-white">
        
        <!-- Small Top Text -->
        <p class="text-uppercase" style="letter-spacing:2px; font-size:14px;">
            DISCOVER INNER PEACE
        </p>

        <!-- Main Title -->
        <h1 class="display-2 fw-bold" style="font-family: 'Playfair Display', serif;">
            The Art of
        </h1>

        <h1 class="display-2 fw-bold mb-4" style="font-family: 'Playfair Display', serif;">
            Floating
        </h1>

        <!-- Sub Text -->
        <p class="mb-4" style="max-width: 650px; margin: auto; font-size: 1.1rem;">
            Immerse yourself in the transformative practice of sensory deprivation.
            Experience weightlessness, silence, and profound relaxation.
        </p>

        <!-- Buttons -->
        <div class="mt-4">
            <a href="contact.php" class="btn btn-primary btn-lg px-5 shadow"
               style="border-radius: 50px; background: #004e92; border-color:#003b6f;">
                Start Your Journey
            </a>

            <a href="#floatingbenefits" class="btn btn-outline-light btn-lg px-4 ms-3"
               style="border-radius: 50px;">
                <i class="bi bi-play-circle me-2"></i> Watch Experience
            </a>
        </div>

    </div>
</section>

<section class="py-5" style="background:#f7faf9;">
    <div class="container py-5">

        <div class="row align-items-center">

            <!-- LEFT SIDE CONTENT -->
            <div class="col-lg-6 mb-5">

                <p class="text-uppercase fw-semibold" style="color:#4aa3a2; letter-spacing:1px;">
                    WHAT IS FLOATING?
                </p>

                <h2 class="display-5 fw-bold mb-3" style="color:#0c2d48; font-family:'Playfair Display', serif;">
                    A Return to <span style="color:#066b8d;">Stillness</span>
                </h2>

                <p class="text-muted mb-4" style="line-height:1.7;">
                    Floating, also known as sensory deprivation or REST (Restricted Environmental 
                    Stimulation Therapy), involves lying in a specially designed tank filled with 
                    skin-temperature water saturated with Epsom salt. This creates an environment 
                    where you float effortlessly, free from gravity, light, and sound.
                </p>
                <p class="text-muted mb-4" style="line-height:1.7;">
                    Unwind on a gentle, drifting platform set on the calm waters of Mida Creek, where nature sets the rhythm. This experience is guided by the pull of the full and new moon, when the creek’s currents soften and create the perfect natural flow for a slow, effortless drift. Feel the sun on your skin, listen to the quiet ripple of water, and sink into a deep sense of peace. Simple, serene, and shaped by the moon itself, an unforgettable way to connect with Watamu’s magic.
                </p>

                <p class="text-muted mb-5" style="line-height:1.7;">
                    Developed in the 1950s by neuroscientist John C. Lilly, floating has evolved 
                    into a powerful tool for stress relief, meditation, and physical recovery. 
                    Each session offers a unique journey into deep relaxation and self-discovery.
                </p>

                <!-- FEATURES GRID -->
                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="p-3 bg-white shadow-sm rounded-4 d-flex">
                            <div class="me-3 text-primary fs-4">💧</div>
                            <div>
                                <h6 class="fw-bold mb-1">Epsom Salt Buoyancy</h6>
                                <p class="small text-muted mb-0">1,000 pounds of Epsom salt creates effortless floating</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-white shadow-sm rounded-4 d-flex">
                            <div class="me-3 text-primary fs-4">🧠</div>
                            <div>
                                <h6 class="fw-bold mb-1">Mental Clarity</h6>
                                <p class="small text-muted mb-0">Deep theta state promotes creativity and problem-solving</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-white shadow-sm rounded-4 d-flex">
                            <div class="me-3 text-primary fs-4">❤️</div>
                            <div>
                                <h6 class="fw-bold mb-1">Physical Recovery</h6>
                                <p class="small text-muted mb-0">Relieves muscle tension, pain, and inflammation</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-white shadow-sm rounded-4 d-flex">
                            <div class="me-3 text-primary fs-4">😴</div>
                            <div>
                                <h6 class="fw-bold mb-1">Better Sleep</h6>
                                <p class="small text-muted mb-0">Resets circadian rhythm for improved rest quality</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE BLUE CARD -->
           <div class="col-lg-6 position-relative">

            <!-- IMAGE GALLERY BOX -->
            <div class="rounded-4 shadow-lg overflow-hidden"
                 style="min-height: 100px;">

                <img src="assets/floating-session1.jpg"
                     class="img-fluid w-80 h-80"
                     style="object-fit: cover;">
            </div>

            <!-- FLOATING BADGE -->
            <div class="position-absolute shadow-lg bg-white rounded-4 px-4 py-3"
                 style="bottom:-30px; left:85%; transform:translateX(-50%);">

                <h5 class="mb-0 fw-bold" style="color:#0c2d48;">10,000+</h5>
                <p class="small text-muted mb-0">Happy Floaters</p>
            </div>
        </div>
        </div>

    </div>
</section>

<section class="py-5" style="background:#f7faf9;">
    <div id="floatingbenefits" class="container py-4">

        <!-- Heading -->
        <div class="text-center mb-5">
            <p class="text-uppercase fw-semibold mb-2" style="color:#4aa3a2; letter-spacing:1px;">
                WHY FLOAT?
            </p>

            <h2 class="fw-bold display-5" style="color:#0c2d48; font-family:'Playfair Display', serif;">
                Benefits of <span style="color:#066b8d;">Floating</span>
            </h2>

            <p class="text-muted mt-3" style="max-width:700px; margin:0 auto; line-height:1.7;">
                Regular floating practice offers a wide range of physical and mental benefits 
                that compound over time, creating lasting positive changes in your life.
            </p>
        </div>

        <!-- Cards -->
        <div class="row g-4">

            <!-- Card 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                    <div class="icon-box mb-3 d-inline-flex justify-content-center align-items-center rounded-3"
                         style="background:#dff5f2; width:55px; height:55px;">
                        🌿
                    </div>
                    <h5 class="fw-bold mb-2">Deep Relaxation</h5>
                    <p class="text-muted mb-0" style="line-height:1.6;">
                        Experience profound relaxation as your body releases tension and stress 
                        in the weightless environment.
                    </p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                    <div class="icon-box mb-3 d-inline-flex justify-content-center align-items-center rounded-3"
                         style="background:#e3f1f7; width:55px; height:55px;">
                        ⚡
                    </div>
                    <h5 class="fw-bold mb-2">Enhanced Creativity</h5>
                    <p class="text-muted mb-0" style="line-height:1.6;">
                        Access deep theta brainwave states that boost creative thinking, problem-solving, 
                        and innovative ideas.
                    </p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                    <div class="icon-box mb-3 d-inline-flex justify-content-center align-items-center rounded-3"
                         style="background:#e2f4f7; width:55px; height:55px;">
                        🛡️
                    </div>
                    <h5 class="fw-bold mb-2">Pain Relief</h5>
                    <p class="text-muted mb-0" style="line-height:1.6;">
                        Natural relief from chronic pain, fibromyalgia, arthritis, and post-workout 
                        muscle soreness.
                    </p>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                    <div class="icon-box mb-3 d-inline-flex justify-content-center align-items-center rounded-3"
                         style="background:#e8f6f0; width:55px; height:55px;">
                        🍃
                    </div>
                    <h5 class="fw-bold mb-2">Stress Reduction</h5>
                    <p class="text-muted mb-0" style="line-height:1.6;">
                        Lower cortisol levels and activate your parasympathetic nervous system 
                        for lasting calm.
                    </p>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                    <div class="icon-box mb-3 d-inline-flex justify-content-center align-items-center rounded-3"
                         style="background:#e3eef7; width:55px; height:55px;">
                        🎯
                    </div>
                    <h5 class="fw-bold mb-2">Mental Focus</h5>
                    <p class="text-muted mb-0" style="line-height:1.6;">
                        Improve concentration, clarity, and mindfulness through regular 
                        floating practice.
                    </p>
                </div>
            </div>

            <!-- Card 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 bg-white shadow-sm rounded-4 h-100">
                    <div class="icon-box mb-3 d-inline-flex justify-content-center align-items-center rounded-3"
                         style="background:#e8f4f7; width:55px; height:55px;">
                        ⏱️
                    </div>
                    <h5 class="fw-bold mb-2">Better Sleep</h5>
                    <p class="text-muted mb-0" style="line-height:1.6;">
                        Reset your sleep patterns and enjoy deeper, more restorative rest 
                        after floating sessions.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<section class="container py-5 my-5">
    <div class="row align-items-center">

        <!-- LEFT IMAGES -->
        <div class="col-lg-6 position-relative">

            <!-- BACK IMAGE -->
            <img src="assets/stillness-hero.jpg" 
                 class="img-fluid rounded-4 shadow-lg back-image">

            <!-- FRONT IMAGE -->
            <img src="assets/gallery-4.jpg" 
                 class="img-fluid rounded-4 shadow-lg front-image">
        </div>

        <!-- RIGHT CONTENT -->
        <div class="col-lg-6 ps-lg-5 mt-5 mt-lg-0">

            <p class="text-uppercase small fw-bold mb-2" style="color:#0b6b6f;">
                Return to Stillness
            </p>

            <h1 class="fw-bold display-5 mb-3">
                Find Your <span style="color:#0a4f72;">Inner Peace</span>
            </h1>

            <p class="text-muted mb-4" style="max-width:550px;">
                In our sanctuary of stillness, the world fades away. Suspended in warm, 
                mineral-rich waters, you'll discover a profound sense of calm that 
                reconnects you with your truest self. Every session is a journey inward —
                a return to the stillness that lives within us all.
            </p>

            <ul class="list-unstyled mb-4">
                <li class="mb-2">• Reduce cortisol levels by up to 25%</li>
                <li class="mb-2">• Enhance creativity and mental clarity</li>
                <li class="mb-2">• Deep muscle relaxation and pain relief</li>
                <li class="mb-2">• Improved sleep quality and duration</li>
            </ul>

            <!-- BUTTONS -->
            <div class="d-flex gap-3">
                <a href="contact.php" class="btn btn-primary px-4 py-3 rounded-3 fw-semibold">
                    Begin Your Journey →
                </a>
            </div>

        </div>
    </div>
</section>




<?php include('includes/footer.php'); ?>