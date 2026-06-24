<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Metro Mechanics</title>
  <link rel="stylesheet" href="css/styles.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body id="home">
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
      <div><img src="images/logo.png" height="30px" width="30px"></div>
      <a class="navbar-brand me-auto font-weight-bold font-monospace"" href=" #">METRO MECHANICS</a>
      <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header">
          <h3 class="offcanvas-title " id="offcanvasNavbarLabel"><b>METRO MECHANICS</b></h3>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
          <li class="nav-item">
              <img src="images/chatbot.png" height="30px" width="30px" style="border-radius:50%; margin-right:20px; margin-top: 3px;"><a class="nav-link mx-lg-2 active" aria-current="page" href="http://127.0.0.1:5000/"></a>
            </li>
            <li class="nav-item">
              <a class="nav-link mx-lg-2 active" aria-current="page" href="#home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link mx-lg-2 active" href="#about">About Us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link mx-lg-2 active" href="#service">Service</a>
            </li>
            <li class="nav-item">
              <a class="nav-link mx-lg-2 active" href="#contact">Contact Us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link mx-lg-2 active" href="#customer">Our Customer</a>
            </li>
          </ul>
        </div>
      </div>
      <a href="signin.php" class="btn btn-primary bsb-btn-2xl">
        SIGN IN
      </a>
    </div>
  </nav>
  <h1>
    <br>
    <br>
  </h1>
  <div class="container-xxl py-5">
    <div class="container">
      <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
        <h6 class="section-title text-center text-primary text-uppercase">Welcome To</h6>
        <h1><span class="text-dark text-uppercase"> Metro Mechanics</span></h1>
      </div>
    </div>
  </div>
  <hr>
  <div class="container-fluid p-0 mb-5">
    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img class="w-100 h-50" src="images/img1 (1).jpg" alt="Image">
          <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
            <div class="p-3" style="max-width: 700px;">
              <div id="containe">
                <div id="controls">
                  <h1 class="display-3 text-white mb-4 animated slideInDown">A Best Mechanics Centre </h1>
                  <a href="#contact" class="btn btn-dark py-md-3 px-md-5 me-3 animated slideInLeft">Contact Us</a>
                  <a href="http://127.0.0.1:5000/" class="btn btn-dark py-md-3 px-md-5 animated slideInRight">Try Chatbot</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <hr>

  <section class="section bg-custom-gray" id="about">
    <div class="container-xxl py-5">
      <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
          <h6 class="section-title text-center text-primary text-uppercase">About Us</h6>
          <h1 class="mb-5">Explore <span class="text">Us</span></h1>
        </div>
      </div>
    </div>
    <p class="text-secondary mb-5 text-center lead fs-4">We provide fast, reliable vehicle breakdown assistance,
      ensuring you're back on the road safely and quickly.</p>

    <section class="py-3 py-md-5 py-xl-8">


      <div class="container">
        <div class="row gy-4 gy-lg-0 align-items-lg-center">
          <div class="col-12 col-lg-6">
            <img class="img-fluid rounded border border-dark" loading="lazy" src="images/img2.jpg" alt="About Us">
          </div>
          <div class="col-12 col-lg-6 col-xxl-6">
            <div class="row justify-content-lg-end justify-content-xxl-around">
              <div class="col-12 col-lg-11 col-xxl-10">
                <div class="card border-0 mb-4">
                  <div class="card-body p-0">
                    <h4 class="card-title mb-3">Our Services</h4>
                    <div class="container" style="padding: 15px; margin: 0 auto;">
                      <p class="list-unstyled m-0 p-0 d-sm-flex flex-sm-wrap text-justify" style="text-align: justify;">
                                At our company, we understand that vehicle breakdowns can be stressful and inconvenient. That’s why we’re dedicated to providing reliable and efficient breakdown assistance to get you back on the road as quickly as possible. Our team of experienced professionals is available 24/7, ready to tackle any situation with expertise and care. Whether you’re facing a flat tire, dead battery, or mechanical issue, you can count on us to deliver prompt service and peace of mind. With a commitment to customer satisfaction and a passion for helping others, we strive to be your trusted partner in every roadside emergency.
                      </p>
                    </div>
                  </div>
                </div>
                <a href="signin.php" class="btn btn-primary bsb-btn-2xl">
                  Explore
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                    class="bi bi-arrow-right-short" viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                      d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8" />
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </section>
  <hr>
  <section class="section bg-custom-gray" id="service">
    <div class="container-xxl py-5">
      <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
          <h6 class="section-title text-center text-primary text-uppercase">Services</h6>
          <h1 class="mb-5">Services We <span class="text">Provide</span></h1>
        </div>
      </div>
    </div>
    <p class="text-secondary mb-5 text-center lead fs-4">We pride ourselves on delivering top-notch repair and
      maintenance solutions to cyclists of all levels.</p>
    <section class="py-3 py-md-5 py-xl-8">
      <div class="container">
        <div class="row gy-4 gy-lg-0 align-items-lg-center">
          <div class="col-12 col-lg-6">
            <img class="img-fluid rounded border border-dark" loading="lazy" src="images/img3.jpg" alt="About Us">
          </div>
          <div class="col-12 col-lg-6 col-xxl-6">
      <div class="row justify-content-lg-end justify-content-xxl-around">
        <div class="col-12 col-lg-11 col-xxl-10">
          <div class="card border-0 mb-4">
            <div class="card-body p-0">
              <h4 class="card-title mb-3">Our Services For Customer</h4>
              <ul class="list-unstyled m-0 p-0 d-sm-flex flex-sm-wrap">
                <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                  <span>Quick Repair Services</span>
                </li>
                <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                  <span>Online Services</span>
                </li>
                <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                  <span>Mobile roadside support</span>
                </li>
                <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                  <span>Customer Services</span>
                </li>
                <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                  <span>Rs.50 for Inital Amount</span>
                </li>
                <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                  <span>Full Amount After Service</span>
                </li>
              </ul>
            </div>
          </div>
                <div class="card border-0 mb-4 mb-xxl-5"">
            <div class=" row justify-content-lg-end justify-content-xxl-around">
                  <div class="card border-0 mb-3">
                    <div class="card-body p-0">
                      <h4 class="card-title mb-3">Our Services For Business</h4>
                      <ul class="list-unstyled m-0 p-0 d-sm-flex flex-sm-wrap">
                        <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                          <span>Business Attachment</span>
                        </li>
                        <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                          <span>Financial Management</span>
                        </li>
                        <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                          <span>Job Services</span>
                        </li>
                        <li class="py-1 d-flex align-items-center gap-2 col-sm-6">
                          <span>Drivetrain Services</span>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <a href="signin.php" class="btn btn-primary bsb-btn-1xl">Explore</a>
                </div>
              </div>
            </div>
    </section>
  </section>
  <hr>
  <section class="section bg-custom-gray" id="contact">

    <div class="container-xxl py-5">
      <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
          <h6 class="section-title text-center text-primary text-uppercase">Contact Us</h6>
          <h1 class="mb-5">Feel Free To <span class="text">Ask</span></h1>
        </div>
      </div>
    </div>

    <section class="bg-light py-3 py-md-5">
      <div class="container">
        <div class="row justify-content-md-center">
          <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6">

            <p class="text-secondary mb-5 text-center">The best way to contact us is to use our contact form below.
              Please fill out all of the required fields and we will get back to you as soon as possible.</p>
            <hr class="w-50 mx-auto mb-5 mb-xl-9 border-dark-subtle">
          </div>
        </div>
      </div>

      <div class="container">
        <div class="row justify-content-lg-center">
          <div class="col-lg-8">
            <div class="bg-white border rounded shadow-sm overflow-hidden">
              <form action="contactus.php" method="post">
                <div class="row gy-4 gy-xl-5 p-4 p-xl-5">
                  <div class="col-12">
                    <label for="fullname" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter Your Name"
                      required>
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                          class="bi bi-envelope" viewBox="0 0 16 16">
                          <path
                            d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z" />
                        </svg>
                      </span>
                      <input type="email" class="form-control" id="email" name="email" placeholder="Enter Your Email"
                        required>
                    </div>
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="phone" class="form-label">Phone Number</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                          class="bi bi-telephone" viewBox="0 0 16 16">
                          <path
                            d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                        </svg>
                      </span>
                      <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter Your Phone No"
                        required>
                    </div>
                  </div>
                  <div class="col-12">
                    <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="text" name="text" rows="3" placeholder="Type Your Query"
                      required></textarea>
                  </div>
                  <div class="col-12">
                    <div class="d-grid">
                      <button class="btn btn-primary btn-lg" name="submit" type="submit">Submit</button>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="contact-info-card">
              <h4 class="contact-title">Get in touch</h4>
              <div class="row mb-2">
                <div class="col-1 pt-1 mr-1">
                  <i class="ti-mobile icon-md"></i>
                </div>
                <div class="col-10 ">
                  <h6 class="d-inline">Phone : <br> <span class="text-muted">+91 8248969617</span></h6>
                </div>
              </div>
              <div class="row mb-2">
                <div class="col-1 pt-1 mr-1">
                  <i class="ti-map-alt icon-md"></i>
                </div>
                <div class="col-10">
                  <h6 class="d-inline">Address :<br> <span class="text-muted">14, Ram Nagar, Kamarajapuram West,
                      Karur.</span></h6>
                </div>
              </div>
              <div class="row mb-2">
                <div class="col-1 pt-1 mr-1">
                  <i class="ti-envelope icon-md"></i>
                </div>
                <div class="col-10">
                  <h6 class="d-inline">Email :<br> <span class="text-muted">abishekcs170604@gmail.com</span></h6>
                </div>
              </div>
              <ul class="social-icons pt-4">
                <a class="me-3" href="#home"><i class="fab fa-facebook-f"></i></a>
                <a class="me-3" href="https://github.com/Abishek-S-Wizard"><i class="fab fa-github"></i></a>
                <a class="me-3" href="https://www.instagram.com/steller_editz/?igsh=YzljYTk1ODg3Zg%3D%3D"><i
                    class="fab fa-instagram"></i></a>
                <a class="" href="https://www.youtube.com/@StellerEditz"><i class="fab fa-youtube"></i></a>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
  </section>
  <hr>
  <section class="section bg-custom-gray" id="customer">
    <div class="container-xxl py-5">
      <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
          <h6 class="section-title text-center text-primary text-uppercase">Our Customers</h6>
          <h1 class="mb-5">What Our Customers<span class="text"> Say</span></h1>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <div class="testimonial text-center">
            <img src="images/johnnydepp.jpg" alt="Customer 1">
            <h5>Johnny Depp</h5>
            <p>"I was stranded on the highway, and their response time was incredible! They had me back on the road in
              no time!"</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial text-center">
            <img src="images/cillianmurphy.jpg" alt="Customer 2">
            <h5>Cillian Murphy</h5>
            <p>"Fantastic service! The team was professional and friendly, making a stressful situation much easier to
              handle."</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial text-center">
            <img src="images/tomcruise.jpg" alt="Customer 3">
            <h5>Tom Cruise</h5>
            <p>"I can't thank them enough for their quick help during my breakdown. Highly recommend their services!"
            </p>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4">
          <div class="testimonial text-center">
            <img src="images/rdj.jpg" alt="Customer 4">
            <h5>Robert Dowrney Jr</h5>
            <p>"Great experience! They arrived quickly and were very knowledgeable. I felt safe the whole time!"</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial text-center">
            <img src="images/henrycavil.jpg" alt="Customer 5">
            <h5>Henry Cavill</h5>
            <p>"Exceptional service! The staff was courteous and really went above and beyond to help me out!"</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial text-center">
            <img src="images/leonardo.jpg" alt="Customer 6">
            <h5>Leonardo Dicaprio</h5>
            <p>"Their assistance during my car trouble was invaluable. I highly recommend their services!"</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <hr>
  <footer style="background-color: rgba(0, 0, 255, 0.155);">
    <div style="padding-top: 3%; padding-bottom: 2%;">
    <div class="font-color-dark">
      <div class="row">
        <div class="col-md-4">
        <div style="display:flex; gap:0%;"><img src="images/logo.png" height="30px" width="30px">
          <h5 style="padding-left: 1%; font-weight: bold;">Metro Mechanics</h5></div>
          <p style="padding-left: 6%;">Get help when you need it most. Our team is dedicated to providing fast and reliable breakdown assistance.
          </p>
        </div>
        <div class="col-md-4">
          <h5 style="font-weight: bold;">Quick Links</h5>
          <div class="row">
            <a href="#home" style="text-decoration: none;">Home</a>
            <a href="#service" style="text-decoration: none;">Services</a>
            <a href="#contact" style="text-decoration: none;">Contact Us</a>
          </div>
        </div>
        <div class="col-md-4">
          <h5 style="font-weight: bold;">Follow Us</h5>
            <a href="https://www.youtube.com/@StellerEditz" class="btn btn-danger">
              <i class="fab fa-youtube"></i>
            </a>
            <a href="https://github.com/Abishek-S-Wizard" class="btn btn-dark">
              <i class="fab fa-github"></i>
            </a>
            <a href="https://www.linkedin.com/in/abishek-s-8443ba2a2/?trk=contact-info" class="btn btn-primary">
              <i class="fab fa-linkedin"></i>
            </a>
            <a href="https://my-portfolio-seven-topaz-32.vercel.app/" class="btn btn-info" target="_blank">
              <i class="fas fa-globe"></i>
            </a>
        </div>
      </div>
    </div>
    </div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>

</html>