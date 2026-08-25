
<style>
  .sub-header {
    position: relative;
    z-index: 1111;
    padding: 9px 0;
    background-color: #055296;
  }

  .sub-header ul {
    margin: 0;
    padding: 0;
    list-style: none;
  }

  /* Left-side contact details */

  .sub-header .contact-info {
    display: flex;
    align-items: center;
    gap: 25px;
  }

  .sub-header .contact-info a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #ffffff;
    font-family: "Poppins", sans-serif;
    font-size: 13px;
    font-weight: 400;
    text-decoration: none;
    transition: color 0.3s ease;
  }

  .sub-header .contact-info a:hover {
    color: #82B295;
  }

  .sub-header .contact-info i {
    color: #ffffff;
    font-size: 14px;
  }

  /* Right-side links */

  .sub-header .right-links {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 25px;
  }

  .sub-header .right-links a {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 7px;

    color: #ffffff;
    font-family: "Poppins", sans-serif;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;

    transition: color 0.3s ease;
  }

  /* LMS & Library Icons */

  .sub-header .right-links a i {
    color: #ffffff;
    font-size: 14px;
    transition: color 0.3s ease;
  }

  .sub-header .right-links a:hover i {
    color: #82B295;
  }

  /* Underline Hover Effect */

  .sub-header .right-links a::after {
    position: absolute;
    right: 0;
    bottom: -3px;
    left: 0;

    height: 2px;

    background-color: #82B295;

    content: "";

    transform: scaleX(0);
    transform-origin: right;

    transition: transform 0.3s ease;
  }

  .sub-header .right-links a:hover {
    color: #82B295;
  }

  .sub-header .right-links a:hover::after {
    transform: scaleX(1);
    transform-origin: left;
  }

  /* Adjust spacing on medium screens */

  @media (min-width: 768px) and (max-width: 991px) {

    .sub-header .contact-info {
      gap: 15px;
    }

    .sub-header .contact-info a,
    .sub-header .right-links a {
      font-size: 12px;
    }

    .sub-header .contact-info i,
    .sub-header .right-links a i {
      font-size: 13px;
    }

    .sub-header .right-links {
      gap: 18px;
    }
  }
</style>


<!--
  d-none: Hide by default on mobile
  d-md-block: Display from 768px and above
-->

<div class="sub-header d-none d-md-block">

  <div class="container">

    <div class="row align-items-center">

      <!-- =====================================================
           Left Side: Phone and Email
      ====================================================== -->

      <div class="col-md-8 col-lg-8">

        <ul class="contact-info">

          <!-- Phone -->

          <li>
            <a href="tel:+13172238973">

              <i
                class="fa fa-phone"
                aria-hidden="true"
              ></i>

              <span>+1 (317) 223-8973</span>

            </a>
          </li>


          <!-- Email -->

          <li>
            <a href="mailto:info@zfiinstitute.com">

              <i
                class="fa fa-envelope"
                aria-hidden="true"
              ></i>

              <span>info@zfiinstitute.com</span>

            </a>
          </li>

        </ul>

      </div>


      <!-- =====================================================
           Right Side: LMS and Library
      ====================================================== -->

      <div class="col-md-4 col-lg-4">

        <ul class="right-links">

          <!-- LMS -->

          <li>

            <a
              href="#"
              target="_blank"
              rel="noopener noreferrer"
            >

              <i
                class="fa fa-graduation-cap"
                aria-hidden="true"
              ></i>

              <span>LMS</span>

            </a>

          </li>


          <!-- Library -->

          <li>

            <a
              href="#"
              target="_blank"
              rel="noopener noreferrer"
            >

              <i
                class="fa fa-book"
                aria-hidden="true"
              ></i>

              <span>Library</span>

            </a>

          </li>

        </ul>

      </div>

    </div>

  </div>

</div>

<!-- =========================================================
     RESPONSIVE TOP BAR END
========================================================== -->
```
