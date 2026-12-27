<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Google Tag Manager -->
  <script>
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      'gtm.start': new Date().getTime(),
      event: 'gtm.js'
    });

    function loadGoogleTagManager() {
      var script = document.createElement('script');
      script.async = true;
      script.src = 'https://www.googletagmanager.com/gtm.js?id=GTM-PWVX37VL';
      document.head.appendChild(script);
    }

    window.addEventListener('load', function() {
      window.setTimeout(function() {
        if ('requestIdleCallback' in window) {
          window.requestIdleCallback(loadGoogleTagManager, { timeout: 2000 });
        } else {
          loadGoogleTagManager();
        }
      }, 5000);
    }, { once: true });
  </script>
  <!-- End Google Tag Manager -->
  @yield('priority')
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    @yield('title', '360 PropGuide | Trusted Real Estate Services in
    Delhi/NCR')
  </title>
  <meta name="description"
    content="@yield('description', '360 PropGuide Real Estate Services was established in 2018 to bring world-class & trusted property solutions to the Delhi/NCR market.')">
  <meta name="keywords"
    content="@yield('keywords', '360 PropGuide,Real Estate Services,Delhi NCR Properties,Property Consultants Delhi NCR,Buy Sell Rent Properties,Real Estate Experts NCR,Delhi NCR Real Estate Guide')">

  <!-- Include additional CSS files here -->
  <link rel="canonical" href="@yield('canonical','https://360propguide.com/')">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="max-image-preview:large">
  <link rel="stylesheet" href="{{ versioned_asset('frontend/libraries/bootstrap.min.css') }}">

  @if(is_file(public_path('frontend/libraries/fontawesome/css/frontend-subset.min.css')))
  <link rel="stylesheet"
    href="{{ versioned_asset('frontend/libraries/fontawesome/css/frontend-subset.min.css') }}" media="print"
    onload="this.media='all'">
  @else
  <link rel="stylesheet" href="{{ versioned_asset('frontend/libraries/fontawesome/css/all.min.css') }}" media="print"
  onload="this.media='all'">
  @endif

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet"
  href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap"
  media="print" onload="this.media='all'">
  @if(View::hasSection('usesSwiper') && !View::hasSection('lazySwiper'))
  <link rel="stylesheet" href="{{ versioned_asset('frontend/libraries/swiper.css') }}">
  @endif

  <link rel="stylesheet"
    href="{{ versioned_asset('frontend/css/header1.css') }}">

  @unless(View::hasSection('skipPropertiesCss'))
  <link rel="stylesheet"
    href="{{ versioned_asset('frontend/css/properties.css') }}">
  @endunless
  <link rel="stylesheet"
    href="{{ versioned_asset('frontend/main.css') }}">

  <link rel="stylesheet"
    href="{{ versioned_asset('frontend/style.css') }}">
  <!-- Favicon for all browsers -->
  <link rel="icon" href="{{ versioned_asset('favicon.ico') }}" type="image/x-icon">
  <link rel="shortcut icon" href="{{ versioned_asset('favicon.ico') }}" type="image/x-icon">

  <!-- PNG versions -->
  <link rel="icon" type="image/png" sizes="16x16" href="{{ versioned_asset('favicon-16x16.png') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ versioned_asset('favicon-32x32.png') }}">

  <link rel="icon" type="image/png" sizes="192x192" href="{{ versioned_asset('favicon-192x192.png') }}">


  <!-- custom page css -->
  @yield('customCSS')
  @stack('schema')

  @if (!View::hasSection('schema') && empty($faqSchema))
  {{-- Default fallback FAQ schema --}}

  <script defer type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "360 PropGuide",
      "image": "https://www.360propguide.com/frontend/360%20logo-01.png",
      "@id": "",
      "url": "https://www.360propguide.com/",
      "telephone": "+91 96430 20020",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Plot No. 694M, Sector 107",
        "addressLocality": "Noida, Uttar Pradesh",
        "postalCode": "201301",
        "addressCountry": "IN"
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday"
        ],
        "opens": "09:00",
        "closes": "06:00"
      }
    }
  </script>
  @endif
  <meta property="og:title" content="@yield('title', '360 PropGuide')">
  <meta property="og:site_name" content="360 PropGuide">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:description"
    content="@yield('description', '360 PropGuide is one of the popular real estate companies in Noida. It has earned a name for delivering authentic and comprehensive property solutions. The company takes care to satisfy its customers. It offers numerous services like buying, selling, and leasing properties to facilitate a hassle-free experience for the clients. Their skilled team focuses on helping clients at every stage of the real estate process, making them a reliable partner in the busy Noida property market.')">
  <meta property="og:type" content="website">
  <meta property="og:image" content="@yield('og_image', versioned_asset('frontend/favicon.jpg'))">

</head>

<body class="{{ request()->routeIs('frontend.project-details1') ? 'hide-floating-buttons' : '' }}">
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PWVX37VL" height="0" width="0"
      style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  @include('frontend.layouts.header1')
  @yield('content')

  @php
    $deferListingFooter = isset($properties) && is_object($properties)
      && method_exists($properties, 'hasMorePages') && $properties->hasMorePages();
    if (isset($pageData['blogs']) && is_object($pageData['blogs'])
      && method_exists($pageData['blogs'], 'hasMorePages')) {
      $deferListingFooter = $deferListingFooter || $pageData['blogs']->hasMorePages();
    }
  @endphp

  @if (!isset($hideCustomLinks))
  @include('frontend.partials.custom-links')
  @endif

  <footer @if($deferListingFooter) hidden @endif>@include('frontend.layouts.footer')</footer>


  <div id="cookieConsentPopup" class="cookie-consent-popup shadow-lg">
    <p class="mb-3">We use cookies to ensure you get the best experience on our website.
      <a href="{{url('privacy')}}">Privacy Policy</a>.
    </p>
    <button id="acceptCookies" class="customBtn btn me-2">I Agree</button>
    <button id="declineCookies" class="customBtn btn">Decline</button>
  </div>
  @php
  // Default message
  $whatsappMessage = 'I want to know more about your projects';

  // If $projects exists, use its name
  if(isset($projects) && !empty($projects->project_name)) {
  $whatsappMessage = 'I want to know more about ' . $projects->project_name;
  }
  @endphp
  <!--Popup form -->
@include('frontend.partials.contact-mail-modal')
  <div class="modal fade" id="contactModalPopup" tabindex="-1" aria-hidden="true" aria-labelledby="contactModalTitle">
    <div class="modal-dialog popupFormHome">
       <div class="modal-content">

            <div class="modal-header border-0">
                            <img src="{{ versioned_asset('frontend/360logo.webp') }}" alt="360propguide"
                                class="w-50 mx-auto" width="240" height="96" loading="lazy" decoding="async">

                            <button type="button" class="btn-close align-self-start ms-0 shadow-none"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <h3 class="h6 text-center mb-3 fw-bold">
                            Contact Us
                        </h3>

            <div class="modal-body">

                @include('frontend.partials.contact-mail-form')

            </div>

        </div>
    </div>
  </div>

  <!--End Popup form -->

  <!-- <div id="contact-icon"
    class="position-fixed d-flex justify-content-evenly shadow-lg w-fit p-3 rounded-pill bg-white custom"> -->
  <!--Phone link -->
  <!-- <a aria-label="phone link" class="d-flex justify-content-center align-items-center px-2" href="tel:+919643020020"
      target="_blank">
      <svg class="text-success" width="50" height="30" viewBox="17.052 7.009 15.938 16.944"
        xmlns="http://www.w3.org/2000/svg" fill="currentColor">
        <g>
          <path
            d="M21.886 7.46c-.265-.483-.827-.599-1.271-.247l-1.74 1.38c-2.164 1.718-2.44 4.79-.618 6.86l5.96 6.772c1.822 2.07 5.011 2.316 7.13.542l1.313-1.1c.428-.357.444-.946.028-1.322l-2.904-2.63c-.412-.373-1.105-.404-1.54-.076l-1.714 1.296-4.843-5.353 1.743-1.259c.446-.321.595-.97.327-1.457l-1.87-3.406z"
            fill-rule="evenodd"></path>
        </g>
      </svg>
    </a> -->

  <!--WhatsApp link -->
  <!-- <a aria-label="whatsapp link" class="d-flex justify-content-center align-items-center border-start border-gray px-2 whatsappgtm"
      href="https://wa.me/+919643020020?text={{ urlencode($whatsappMessage) }}" target="_blank" id="whatsapp-btn-1">
      <svg class="text-success" width="50" height="30" viewBox="15 5 19.904 20" xmlns="http://www.w3.org/2000/svg"
        fill="currentColor">
        <g>
          <path
            d="M29.512 16.985c-.248-.124-1.465-.723-1.692-.806-.227-.082-.392-.123-.557.124-.165.248-.64.806-.784.971-.145.166-.29.186-.537.062-.247-.124-1.045-.385-1.991-1.229-.736-.656-1.233-1.467-1.378-1.715-.144-.248-.015-.382.109-.506.111-.11.248-.289.371-.433.124-.145.165-.248.248-.414.082-.165.041-.31-.02-.433-.063-.124-.558-1.343-.764-1.84-.201-.482-.405-.416-.557-.424a9.932 9.932 0 0 0-.475-.009.91.91 0 0 0-.66.31c-.227.248-.867.847-.867 2.066 0 1.219.887 2.396 1.011 2.561.124.166 1.746 2.667 4.23 3.74.591.255 1.053.407 1.412.521.593.189 1.133.162 1.56.098.476-.07 1.465-.599 1.671-1.177.207-.579.207-1.074.145-1.178-.062-.103-.227-.165-.475-.289m-4.518 6.17h-.004a8.225 8.225 0 0 1-4.192-1.149l-.3-.178-3.118.817.832-3.04-.196-.31a8.218 8.218 0 0 1-1.26-4.385c.002-4.541 3.697-8.236 8.241-8.236 2.2 0 4.268.859 5.824 2.416a8.188 8.188 0 0 1 2.41 5.827c-.002 4.542-3.697 8.237-8.237 8.237m7.01-15.248A9.846 9.846 0 0 0 24.994 5c-5.463 0-9.909 4.446-9.91 9.91a9.879 9.879 0 0 0 1.322 4.954L15 25l5.254-1.378a9.902 9.902 0 0 0 4.736 1.206h.004c5.462 0 9.908-4.446 9.91-9.91a9.851 9.851 0 0 0-2.9-7.012"
            fill-rule="evenodd"></path>
        </g>
      </svg>
    </a>
  </div> -->

  <i class="fa fa-arrow-up" id="scrollToTopBtn" role="button" tabindex="0" aria-label="Scroll to top"></i>
  <script src="{{ versioned_asset('frontend/libraries/bootstrap.bundle.min.js') }}"></script>
  @if(View::hasSection('usesSwiper') && !View::hasSection('lazySwiper'))
  <script src="{{ versioned_asset('frontend/libraries/swiper.js') }}"></script>
  @endif
  <script src="{{ versioned_asset('frontend/libraries/jquery.min.js') }}"></script>
  @if(View::hasSection('usesSweetAlert'))
  <script defer src="{{ versioned_asset('frontend/libraries/sweetalert.js') }}"></script>
  @endif
  @include('frontend.layouts.sidebar')
  <script type="module">
    window.enablePushNotifications = async function() {
      if (!('Notification' in window) || !('serviceWorker' in navigator)) return;
      if (Notification.permission !== 'granted') return;

      const [{
        initializeApp
      }, {
        getMessaging,
        getToken
      }] = await Promise.all([
        import('https://www.gstatic.com/firebasejs/11.9.1/firebase-app.js'),
        import('https://www.gstatic.com/firebasejs/11.9.1/firebase-messaging.js')
      ]);
      const app = initializeApp({
        apiKey: 'AIzaSyA9m5_wyKiGP24zAWCBAqBlbB1oQegRL1I',
        authDomain: 'propguide-2512a.firebaseapp.com',
        projectId: 'propguide-2512a',
        storageBucket: 'propguide-2512a.firebasestorage.app',
        messagingSenderId: '450958899567',
        appId: '1:450958899567:web:dfc995802095ff861c509a'
      });
      const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js?v=4');
      const token = await getToken(getMessaging(app), {
        vapidKey: 'BLl22qeAh6ZP6JBwROpX3GPJtC1-XWhvKxlfSc8jytwKWGKNb98_1R_Z3YBFCyRfqLX6h4clgdx-zfAJ5McUa1I',
        serviceWorkerRegistration: registration
      });
      if (!token) return;

      await fetch('/save-fcm-token', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
          token
        })
      });
    };

    if ('Notification' in window && Notification.permission === 'granted') {
      window.addEventListener('pointerdown', function() {
        window.enablePushNotifications().catch(() => {});
      }, {
        once: true,
        passive: true
      });
    }
  </script>
 <script>
    function loadRecaptcha() {
        // Agar script already loaded hai to dobara load mat karo
        if (document.getElementById("recaptchaScript")) {
            return;
        }

        let script = document.createElement("script");

        script.src = "https://www.google.com/recaptcha/api.js";
        script.id = "recaptchaScript";
        script.async = true;
        script.defer = true;

        document.body.appendChild(script);
    }

    document.addEventListener("DOMContentLoaded", function () {

        const captchaWidgets = document.querySelectorAll('.g-recaptcha');
        const contactModal = document.getElementById('contactModalPopup');

        if (contactModal) {
            contactModal.addEventListener('shown.bs.modal', loadRecaptcha, { once: true });
        }

        if (captchaWidgets.length && 'IntersectionObserver' in window) {
            const captchaObserver = new IntersectionObserver(function (entries, observer) {
                if (entries.some(function (entry) { return entry.isIntersecting; })) {
                    observer.disconnect();
                    loadRecaptcha();
                }
            }, { rootMargin: '100px' });

            captchaWidgets.forEach(function (widget) {
                captchaObserver.observe(widget);
            });
        } else if (captchaWidgets.length) {
            loadRecaptcha();
        }


        /*
         * ================================
         * COOKIE CONSENT
         * ================================
         */

        // Check if the consent cookie is already stored
        if (!localStorage.getItem('cookieConsent')) {

            const cookiePopup =
                document.getElementById('cookieConsentPopup');

            if (cookiePopup) {
                cookiePopup.style.display = 'block';
            }
        }


        /*
         * ================================
         * ACCEPT COOKIES
         * ================================
         */

        const acceptCookies =
            document.getElementById('acceptCookies');

        if (acceptCookies) {

            acceptCookies.addEventListener('click', function () {

                localStorage.setItem(
                    'cookieConsent',
                    'true'
                );

                const cookiePopup =
                    document.getElementById('cookieConsentPopup');

                if (cookiePopup) {
                    cookiePopup.style.display = 'none';
                }
            });
        }


        /*
         * ================================
         * DECLINE COOKIES
         * ================================
         */

        const declineCookies =
            document.getElementById('declineCookies');

        if (declineCookies) {

            declineCookies.addEventListener('click', function () {

                localStorage.setItem(
                    'cookieConsent',
                    'false'
                );

                const cookiePopup =
                    document.getElementById('cookieConsentPopup');

                if (cookiePopup) {
                    cookiePopup.style.display = 'none';
                }
            });
        }

    });
</script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('.load-more-btn').forEach(function(button) {
        button.addEventListener('click', function() {
          const type = button.getAttribute('data-target');
          const container = document.getElementById(`${type}-container`);
          const currentPage = parseInt(container.getAttribute('data-page'), 10) || 1;
          const nextPage = currentPage + 1;
          const path = window.location.pathname;

          button.disabled = true;
          button.textContent = 'Loading...';

          fetch(
              `/api/load-more-links?type=${type}&page=${nextPage}&path=${encodeURIComponent(path)}`
            )
            .then(res => res.json())
            .then(data => {
              (data.links || []).forEach(link => {
                const div = document.createElement('div');
                div.className =
                  `col-12 col-sm-6 col-md-4 col-lg-3 ${type}-item`;
                const a = document.createElement('a');
                a.href = link.url;
                a.className = 'custom-link-item';
                a.innerHTML =
                  '<i class="fa-solid fa-location-arrow link-icon"></i>';
                const span = document.createElement('span');
                span.className = 'link-text';
                span.textContent = link.text || '';
                a.appendChild(span);
                div.appendChild(a);
                container.appendChild(div);
              });

              container.setAttribute('data-page', data.currentPage);
              button.disabled = false;
              button.innerHTML =
                '<i class="fa-solid fa-plus me-1"></i> View More Links';

              if (!data.hasMore) {
                const footer = button.closest('.custom-links-footer');
                if (footer) footer.style.display = 'none';
                else button.style.display = 'none';
              }
            })
            .catch(() => {
              button.disabled = false;
              button.innerHTML =
                '<i class="fa-solid fa-plus me-1"></i> View More Links';
            });
        });
      });
    });
  </script>
  <script defer>
    function setCookie(name, value, days) {
      var expires = "";
      if (days) {
        var date = new Date();
        date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
        expires = "; expires=" + date.toUTCString();
      }
      document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }

    function getCookie(name) {
      var nameEQ = name + "=";
      var ca = document.cookie.split(";");
      for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == " ") c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
      }
      return null;
    }

    document.addEventListener('DOMContentLoaded', function() {
      if (!getCookie("cookieForm")) {
        setTimeout(function() {
          var contactModalPopup = new bootstrap.Modal(document.getElementById(
            'contactModalPopup'), {});
          contactModalPopup.show();

          // When user closes the modal, set cookie for 1 day
          var modalEl = document.getElementById('contactModalPopup');
          modalEl.addEventListener('hidden.bs.modal', function() {
            setCookie('cookieForm', 'true', 1);
          });
        }, 10000);
      }
    });

    const closeBtn = document.getElementById('closeBtn');
    const formPopup = document.getElementById('formPopup');

    if (closeBtn && formPopup) {
      closeBtn.addEventListener('click', function() {
        formPopup.style.display = 'none';
      });
    }
  </script>


  
  
  
<script>
    $(document).ready(function () {

        $(".popupForm").submit(function (e) {

            e.preventDefault();

            let form = $(this);

            // Clear old errors
            form.find(
                ".error-name, .error-email, .error-mobile, .error-recaptcha"
            ).text("");

            $('.success-message')
                .addClass('d-none')
                .text('');

            let name = (form.find('[name="name"]').val() || "").trim();
            let email = (form.find('[name="email"]').val() || "").trim();
            let mobile = (form.find('[name="mobile"]').val() || "").trim();

            let recaptcha = (
                form.find('[name="g-recaptcha-response"]').val() || ""
            ).trim();

            let isValid = true;


            // =========================
            // NAME
            // =========================

            if (name === "") {

                form.find(".error-name")
                    .text("Name is required.");

                isValid = false;
            }


            // =========================
            // EMAIL
            // =========================

            if (email === "") {

                form.find(".error-email")
                    .text("Email is required.");

                isValid = false;

            } else if (!/^\S+@\S+\.\S+$/.test(email)) {

                form.find(".error-email")
                    .text("Invalid email format.");

                isValid = false;
            }


            // =========================
            // MOBILE
            // =========================

            if (mobile === "") {

                form.find(".error-mobile")
                    .text("Mobile number is required.");

                isValid = false;

            } else if (!/^\d{10}$/.test(mobile)) {

                form.find(".error-mobile")
                    .text(
                        "Enter a valid 10-digit mobile number."
                    );

                isValid = false;
            }


            // =========================
            // RECAPTCHA
            // =========================

            if (
                form.find(
                    '[name="g-recaptcha-response"]'
                ).length > 0 &&
                recaptcha === ""
            ) {

                form.find(".error-recaptcha")
                    .text("Please validate Recaptcha");

                isValid = false;
            }


            // Stop if invalid
            if (!isValid) {
                return;
            }


            // =========================
            // FORM DATA
            // =========================

            let formData = new FormData(this);

            let submitButton = form.find('.submitButton');

            submitButton
                .prop('disabled', true)
                .html('<div class="loader"></div>');


            // =========================
            // AJAX
            // =========================

            $.ajax({

                url: "{{ route('contact-mail') }}",

                type: "POST",

                data: formData,

                processData: false,

                contentType: false,


                // =========================
                // SUCCESS
                // =========================

                success: function (response) {

                    if (response.success) {

                        form[0].reset();

                        if (
                            typeof grecaptcha !== "undefined"
                        ) {
                            grecaptcha.reset();
                        }

                        submitButton
                            .prop('disabled', false)
                            .html('Submit');

                        window.location.href =
                            response.redirect_url;
                    }
                },


                // =========================
                // SERVER ERRORS
                // =========================

                error: function (xhr) {

                    submitButton
                        .prop('disabled', false)
                        .html('Submit');

                    let errors =
                        xhr.responseJSON &&
                        xhr.responseJSON.errors;

                    if (errors) {

                        if (errors.name) {

                            form.find(".error-name")
                                .text(errors.name[0]);
                        }

                        if (errors.email) {

                            form.find(".error-email")
                                .text(errors.email[0]);
                        }

                        if (errors.mobile) {

                            form.find(".error-mobile")
                                .text(errors.mobile[0]);
                        }

                        if (
                            errors['g-recaptcha-response']
                        ) {

                            form.find(".error-recaptcha")
                                .text(
                                    errors[
                                        'g-recaptcha-response'
                                    ][0]
                                );
                        }
                    }
                }

            });

        });


        // ==================================================
        // ALL INPUT / TEXTAREA ERROR AUTO CLEAR
        // ==================================================

        $(".popupForm").on(
            "input",
            "input, textarea, select",
            function () {

                let input = $(this);

                /*
                 * Example:
                 *
                 * name    -> error-name
                 * email   -> error-email
                 * mobile  -> error-mobile
                 *
                 * Automatically field name se error class
                 * find karega.
                 */

                let fieldName = input.attr("name");

                if (!fieldName) {
                    return;
                }


                // Special case for recaptcha
                if (
                    fieldName === "g-recaptcha-response"
                ) {

                    if (input.val().trim() !== "") {

                        input
                            .closest(".mb-3")
                            .find(".error-recaptcha")
                            .text("");
                    }

                    return;
                }


                // Generic error class
                let errorClass =
                    ".error-" + fieldName;


                // Field mein kuch type hua hai
                if (input.val().trim() !== "") {

                    input
                        .closest(".mb-3")
                        .find(errorClass)
                        .text("");
                }

            }
        );


        // ==================================================
        // RECAPTCHA ERROR CLEAR
        // ==================================================

        $(document).on(
            "change",
            '[name="g-recaptcha-response"]',
            function () {

                if ($(this).val().trim() !== "") {

                    $(".popupForm")
                        .find(".error-recaptcha")
                        .text("");
                }
            }
        );

    });
</script>

  <script defer>
    document.addEventListener('DOMContentLoaded', function() {
      // Use event delegation to support dynamically loaded images
      document.body.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-existing')) {
          const imagePath = e.target.dataset.path;
          const propertyId = e.target.dataset.propertyId;

          if (confirm('Are you sure you want to delete this image?')) {
            fetch("{{ route('postproperty.image.json.delete') }}", {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                  image: imagePath,
                  property_id: propertyId
                })
              })
              .then(response => response.json())
              .then(data => {
                if (data.success) {
                  // Remove the parent .position-relative container
                  e.target.closest('.position-relative').remove();
                } else {
                  alert('Failed to delete image.');
                }
              });
          }
        }
      });
    });
  </script>
  <script defer>
    // Gallery upload: delegated handlers, because the step content is loaded over AJAX
    (function() {
      const filesByInput = new WeakMap(); // selected files for each rendered file input

      const getInput = () => document.getElementById('galleries');
      const getDropArea = (e) => e.target.closest ? e.target.closest('#drop-area') : null;

      function addFiles(input, fileList) {
        const images = Array.from(fileList).filter(file => file.type.startsWith('image/'));
        setFiles(input, (filesByInput.get(input) || []).concat(images));
      }

      // Keep the file input and the previews in step with the selected files
      function setFiles(input, files) {
        filesByInput.set(input, files);
        const dataTransfer = new DataTransfer();
        files.forEach(file => dataTransfer.items.add(file));
        input.files = dataTransfer.files;
        renderPreviews(input, files);
      }

      function renderPreviews(input, files) {
        const previewContainer = document.getElementById('preview');
        if (!previewContainer) return;
        previewContainer.innerHTML = '';

        files.forEach((file) => {
          const div = document.createElement('div');
          div.className = 'position-relative mb-3 me-2';
          div.style.width = '120px';
          div.style.height = '120px';

          const img = document.createElement('img');
          const objectUrl = URL.createObjectURL(file);
          img.onload = img.onerror = () => URL.revokeObjectURL(objectUrl);
          img.src = objectUrl;
          img.className = 'w-100 h-100 object-fit-contain border rounded';

          const closeBtn = document.createElement('span');
          closeBtn.innerHTML = '&times;';
          closeBtn.className =
            'position-absolute top-0 end-0 bg-danger text-white rounded-circle small imageX';
          closeBtn.addEventListener('click', () => {
            setFiles(input, filesByInput.get(input).filter(item => item !== file));
          });

          div.append(img, closeBtn);
          previewContainer.appendChild(div);
        });
      }

      ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        document.addEventListener(eventName, (e) => {
          const dropArea = getDropArea(e);
          if (!dropArea) return;
          e.preventDefault();
          dropArea.classList.toggle('bg-light', eventName === 'dragenter' || eventName === 'dragover');
          if (eventName === 'drop' && getInput()) addFiles(getInput(), e.dataTransfer.files);
        });
      });

      document.addEventListener('change', (e) => {
        if (e.target.id === 'galleries') addFiles(e.target, e.target.files);
      });
    })();
  </script>
  <script>
    //add overlay on scroll up
    $(window).scroll(function() {
      let position = $(this).scrollTop();
      if (position >= 100) {
        $("#navbar").addClass("scrolled");
      } else {
        $("#navbar").removeClass("scrolled");
      }
    });

    const sections = document.querySelectorAll("section");
    const navItems = document.querySelectorAll(".scrollNavigation ul li");

    window.addEventListener("scroll", () => {
      let current = "";

      sections.forEach((section) => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;

        if (pageYOffset >= sectionTop - sectionHeight / 3) {
          current = section.getAttribute("id");
        }
      });

      navItems.forEach((item) => {
        item.classList.remove("active");
        if (item.getAttribute("data-target") === current) {
          item.classList.add("active");
        }
      });
    });

    // Scroll to the section on click
    navItems.forEach((item) => {
      item.addEventListener("click", () => {
        const targetId = item.getAttribute("data-target");
        const targetSection = document.getElementById(targetId);

        if (targetSection) {
          targetSection.scrollIntoView({
            behavior: "smooth",
          });
        }
      });
    });

    // Get the button
    const scrollToTopBtn = document.getElementById("scrollToTopBtn");

    // Show the button when scrolling down
    window.onscroll = function() {
      if (
        document.body.scrollTop > 20 ||
        document.documentElement.scrollTop > 20
      ) {
        scrollToTopBtn.style.display = "block";
      } else {
        scrollToTopBtn.style.display = "none";
      }
    };

    // Scroll to the top when the button is clicked
    scrollToTopBtn.addEventListener("click", function() {
      window.scrollTo({
        top: 0,
        behavior: "smooth", // Smooth scroll animation
      });
    });
    scrollToTopBtn.addEventListener("keydown", function(event) {
      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();
        scrollToTopBtn.click();
      }
    });
    if (typeof window.formatPrice !== 'function') {
      function formatPrice(amount) {
        let formattedPrice;

        if (amount >= 10000000) {
          formattedPrice = (amount / 10000000).toFixed(2) + " Cr";
        } else if (amount >= 100000) {
          formattedPrice = (amount / 100000).toFixed(2) + " Lakh";
        } else {
          formattedPrice = new Intl.NumberFormat('en-IN', {
            style: 'currency',
            currency: 'INR',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
          }).format(amount);
        }

        return formattedPrice;
      }
    }
  </script>
  <script>
    function formatPriceIndian(value) {
      const number = parseInt(value);
      if (isNaN(number)) return "";

      if (number >= 10000000) {
        return (number / 10000000).toFixed(2).replace(/\.00$/, '') + ' Cr';
      } else if (number >= 100000) {
        return (number / 100000).toFixed(2).replace(/\.00$/, '') + ' Lakh';
      } else if (number >= 1000) {
        return (number / 1000).toFixed(2).replace(/\.00$/, '') + ' K';
      }

      return number.toString();
    }

    document.addEventListener("DOMContentLoaded", function() {
      const priceInput = document.getElementById("PropertyPrice");
      const formattedLabel = document.getElementById("formattedPrice");

      // Exit early if the input doesn't exist
      if (!priceInput || !formattedLabel) return;

      function updateFormattedPrice() {
        const formatted = formatPriceIndian(priceInput.value);
        formattedLabel.textContent = formatted ? ` ₹ ${formatted}` : '';
      }

      priceInput.addEventListener("input", updateFormattedPrice);
      updateFormattedPrice(); // initialize on page load if value exists
    });
  </script>

  <script>
    $(document).ready(function() {
      let debounceTimer;
      let lastRequest = 0;

      // Delegated handlers, because the step content is replaced over AJAX
      $(document).on('input', '#project_search', function() {
        clearTimeout(debounceTimer);
        const query = $(this).val().trim();

        // The text changed, so any earlier selection no longer applies
        setProject('', {});

        debounceTimer = setTimeout(function() {
          fetchProjects(query.length < 2 ? '' : query);
        }, 300);
      });

      // Show the city's projects on focus/click
      $(document).on('focus click', '#project_search', function() {
        if ($(this).val().trim().length < 2) {
          fetchProjects('');
        }
      });

      // Store either a listed project id or custom project details
      function setProject(id, custom) {
        $('#project_id').val(id).prop('required', !custom.name);
        $('#custom_project_name').val(custom.name || '');
        $('#custom_project_location').val(custom.location || '');
        $('#custom_project_developer').val(custom.developer || '');
      }

      function clearProjectError() {
        $('#project_search, #project_id').removeClass('is-invalid')
          .closest('.mb-4').find('.invalid-feedback').text('');
      }

      function fetchProjects(keyword) {
        const requestId = ++lastRequest;
        $.ajax({
          url: '/projects/search',
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          data: {
            keyword: keyword,
            location: "{{ $property->city ?? '' }}",
            projectType: "{{ $property->property_type ?? '' }}"
          },
          success: function(response) {
            if (requestId === lastRequest) renderSuggestions(response.data || [], keyword);
          },
          error: function() {
            if (requestId === lastRequest) renderSuggestions([], keyword);
          }
        });
      }

      function renderSuggestions(items, keyword) {
        const $list = $('#project_suggestions').empty();

        // Search also returns cities, areas and listings; only projects can be selected here
        const projects = items.filter(item => item.type === 'project' && item.id);

        projects.forEach(function(project) {
          $('<a href="#" class="list-group-item list-group-item-action project-option"></a>')
            .text(project.name)
            .data({ id: project.id, name: project.name })
            .appendTo($list);
        });

        if (!projects.length) {
          $('<div class="list-group-item disabled"></div>').text('No matching project found').appendTo($list);
        }

        $('<a href="#" class="list-group-item list-group-item-action fw-semibold text-primary add-custom-project"></a>')
          .text(keyword ? `+ Add "${keyword}" as new` : '+ Not in the list? Add new')
          .appendTo($list);

        $list.show();
      }

      // Select project from dropdown
      $(document).on('click', '#project_suggestions .project-option', function(e) {
        e.preventDefault();
        $('#project_search').val($(this).data('name'));
        setProject($(this).data('id'), {});
        clearProjectError();
        $('#project_suggestions').hide();
      });

      // Open the "add new" popup with the typed name filled in
      $(document).on('click', '#project_suggestions .add-custom-project', function(e) {
        e.preventDefault();
        $('#project_suggestions').hide();
        $('#customProjectForm .is-invalid').removeClass('is-invalid');
        $('#modal_project_name').val($('#project_search').val().trim());
        $('#modal_project_location').val($('#custom_project_location').val());
        $('#modal_project_developer').val($('#custom_project_developer').val());
        bootstrap.Modal.getOrCreateInstance(document.getElementById('customProjectModal')).show();
      });

      $(document).on('shown.bs.modal', '#customProjectModal', function() {
        $('#modal_project_name').trigger('focus');
      });

      $(document).on('submit', '#customProjectForm', function(e) {
        e.preventDefault();
        const custom = {};
        let valid = true;

        ['name', 'location', 'developer'].forEach(function(field) {
          const $input = $('#modal_project_' + field);
          const value = $input.val().trim();
          let message = '';

          if (field === 'name' && value.length < 2) message = 'Please enter the name';
          else if (/[<>]/.test(value)) message = 'The characters < and > are not allowed';

          $input.toggleClass('is-invalid', message !== '').siblings('.invalid-feedback').text(message);
          if (message) valid = false;
          custom[field] = value;
        });

        if (!valid) return;

        clearTimeout(debounceTimer);
        lastRequest++; // ignore searches still in flight
        $('#project_search').val(custom.name);
        setProject('', custom);
        clearProjectError();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('customProjectModal')).hide();
      });

      // Hide dropdown when clicking outside
      $(document).click(function(e) {
        if (!$(e.target).closest('#project_search, #project_suggestions').length) {
          $('#project_suggestions').hide();
        }
      });
    });
  </script>
  <script>
    const numberInputs = document.querySelectorAll('.only-numeric');

    numberInputs.forEach(input => {
      input.addEventListener('input', function() {
        // Remove anything that's not a digit
        let cleaned = this.value.replace(/\D/g, '');

        const maxLength = parseInt(this.getAttribute('maxlength'));
        const maxValue = parseInt(this.getAttribute('max'));

        // Enforce maxlength if defined
        if (!isNaN(maxLength)) {
          cleaned = cleaned.slice(0, maxLength);
        }

        // Enforce max value if defined
        if (!isNaN(maxValue) && parseInt(cleaned) > maxValue) {
          cleaned = maxValue.toString();
        }

        this.value = cleaned;
      });

      // Prevent typing of "-" or "e"
      input.addEventListener('keydown', function(e) {
        if (['-', 'e', '+'].includes(e.key)) {
          e.preventDefault();
        }
      });
    });
  </script>
  <script>
    $(document).on('submit', '#stepForm', function(e) {
      console.log('Form submitted');

      e.preventDefault();

      const $form = $(this);
      const url = $form.attr('action');
      const formData = new FormData(this);
      let isValid = true;

      // Clear previous error states
      $('#formErrors').html('');
      $form.find('.form-control, .form-select, input[type="radio"]').removeClass('is-invalid is-valid');
      $form.find('.invalid-feedback').text('');

      //FRONTEND VALIDATION START
      $form.find('[name]').each(function() {
        const $input = $(this);
        const name = $input.attr('name');
        const value = $input.val();
        const type = $input.attr('type');
        const isRequired = $input.prop('required');
        const label = $input.attr('data-label') || 'This field';
        console.log(label);

        // Handle radio group validation
        if (type === 'radio' || type === 'checkbox') {
          if ($form.find(`input[name="${name}"]:checked`).length === 0) {
            const $group = $form.find(`input[name="${name}"]`);
            const $errorEl = $group.closest('.mb-3, .mb-4').find('.invalid-feedback').first();
            $group.addClass('is-invalid');
            $errorEl.text(`Please select ${label} `);
            isValid = false;
          }
        }

        // Validate text/number/url/etc.
        else if (isRequired && (value === '' || value === null)) {
          $input.addClass('is-invalid');
          $input.closest('.mb-3, .mb-4').find('.invalid-feedback').text(`${label} is required`);
          isValid = false;
        } else {
          $input.addClass('is-valid');
        }
      });

      // If frontend validation fails, stop here
      if (!isValid) return;

      //  AJAX SUBMISSION START 
      $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(res) {
          if (res.html && res.redirect_url) {
            window.history.pushState({}, '', res.redirect_url); // Push step URL
            $('#stepContent').html(res.html); // Replace form content
            window.scrollTo({
              top: 0,
              behavior: 'smooth'
            }); // Scroll to top after loading new content
          }
        },
        error: function(xhr) {
          if (xhr.status === 422) {
            const errors = xhr.responseJSON.errors;

            // Show server-side validation errors
            $.each(errors, function(field, messages) {
              const $input = $form.find(`[name="${field}"]`);
              const $errorContainer = $input.closest('.mb-3, .mb-4').find(
                '.invalid-feedback');

              if ($input.length && $errorContainer.length) {
                $input.addClass('is-invalid');
                $errorContainer.text(messages[0]);
              }
            });
          } else {
            $('#formErrors').html('Something went wrong. Please try again.');
          }
        }
      });
    });

    window.addEventListener('popstate', function(event) {
      const stepContent = document.getElementById('stepContent');

      // Only run on multi-step form pages
      if (!stepContent) return;

      const url = window.location.href;

      $.ajax({
        url: url,
        type: 'GET',
        success: function(res) {
          stepContent.innerHTML = res;

          window.scrollTo({
            top: 0,
            behavior: 'smooth'
          });
        },
        error: function() {
          stepContent.innerHTML =
            '<p class="text-danger">Failed to load previous step. Please refresh.</p>';
        }
      });
    });
  </script>
  <script>
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    let searchDebounceTimer = null;

    function escapeHtml(value) {
      return String(value || '').replace(/[&<>"']/g, function(character) {
        return ({
          '&': '&amp;',
          '<': '&lt;',
          '>': '&gt;',
          '"': '&quot;',
          "'": '&#39;'
        })[character];
      });
    }


function makeSlug(value) {
    return String(value || '')
        .toLowerCase()
        .trim()
        .replace(/&/g, 'and')
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '');
}

function suggestionMarkup(item, bhkType) {

    const label = item.label || (item.type === 'project' ? 'Project' : '');
    const city = item.subtitle || item.city || '';
    const name = (item.name || '').trim();
    const type = (item.type || '').trim().toLowerCase();

    let url = '';

    // =========================
    // CITY / LOCATION
    // =========================
    // Noida
    // /flats-in-noida
    //
    // 3 BHK + Noida
    // /3-bhk-flats-in-noida
    //
if (type === 'city') {

    const bhkSlug = makeSlug(bhkType);
    const citySlug = makeSlug(name);

    if (bhkSlug && bhkSlug !== 'flats-in') {
        url = '/' + bhkSlug + '-flats-in-' + citySlug;
    } else {
        url = '/flats-in-' + citySlug;
    }
}
    // =========================
    // LOCALITY / SECTOR
    // =========================
    // Sector 100 Noida
    // /sector-100-noida
    //
    else if (
        type === 'locality' ||
        type === 'location' ||
        type === 'custom'
    ) {

        url = '/' + makeSlug(name);

    }

    // =========================
    // PROJECT
    // =========================
    // ATS Pristine
    // /projects/ats-pristine
    //
    else if (type === 'project') {

        url = '/projects/' + makeSlug(name);

    }

    // =========================
    // FALLBACK
    // =========================
    else {

        url = '/' + makeSlug(name);

    }

    url = item.url || url;

    return `
        <li>
            <a href="${url}"
               class="suggestion-item"
               data-name="${escapeHtml(name)}"
               data-type="${escapeHtml(type)}"
               data-city="${escapeHtml(city)}">

                <span class="project-name">
                    ${escapeHtml(name)}
                </span>

                ${label ? `
                    <span class="project-meta">
                        ${escapeHtml(label)}
                    </span>
                ` : ''}
            </a>
        </li>
    `;
}


$(document).on('click', '.project-results .suggestion-item', function (e) {

    const $item = $(this);

    const $parent = $item.closest('.searchboxs');
    if ($parent.closest('#searchDiv').length) {
        e.stopPropagation();
        return;
    }

    e.preventDefault();
    e.stopPropagation();

    const name = ($item.attr('data-name') || '').trim();
    const type = ($item.attr('data-type') || '').trim().toLowerCase();

    const $keyword = $parent.find('.keyword');
    const $location = $parent.find('select[name="location"]');

    console.log('SUGGESTION:', {
        name: name,
        type: type
    });


    // =========================
    // CITY
    // =========================

    if (type === 'city') {

        let matched = false;

        $location.find('option').each(function () {

            const optionText = $(this).text().trim().toLowerCase();
            const optionValue = ($(this).val() || '').trim().toLowerCase();

            if (
                optionText === name.toLowerCase() ||
                optionValue === name.toLowerCase()
            ) {

                $location.val($(this).val()).trigger('change');

                matched = true;

                return false;
            }
        });

        if (!matched) {
            console.log('City option not found:', name);
            $location.val('');
        }

        $keyword.val('');

        $parent.find('.project-results').hide();

        // Location search
        $parent.find('.searchBtn').trigger('click');

        return;
    }


    // =========================
    // LOCALITY / SECTOR
    // =========================

    if (
        type === 'locality' ||
        type === 'location' ||
        type === 'custom'
    ) {

        $keyword.val(name);

        // Locality ko city dropdown mein mat daalo
        $location.val('');

        $parent.find('.project-results').hide();

        // Location search
        $parent.find('.searchBtn').trigger('click');

        return;
    }


    // =========================
    // PROJECT
    // =========================

    if (type === 'project') {

        const projectSlug = makeSlug(name);

        // Direct project URL
        window.location.href = '/projects/' + projectSlug;

        return;
    }

});

    
    let projectSearchDebounceTimer;
    $(document).on('input', '.keyword', function() {
      const $input = $(this);
      const $parent = $input.closest('.searchboxs');
      const $results = $parent.find('.project-results');
      const keyword = $.trim($input.val());

      clearTimeout(projectSearchDebounceTimer);

      if (keyword.length < 2) {
        $results.empty().hide();
        return;
      }

      const location = $parent.find('select[name="location"]').val();
      const bhkType = $parent.find('select[name="bhkType"]').val();
      $results.show().html('<li><a>Searching Projects...</a></li>');

      projectSearchDebounceTimer = setTimeout(function() {
        $.ajax({
          url: "{{ route('projects.search', [], false) }}",
          method: "GET",
          dataType: "json",
          data: { keyword, location, bhkType },
          success: function(data) {
            const items = (data && data.data) ? data.data : [];

            if (items.length > 0) {
              let results = '';
              $.each(items, function(index, item) {
                results += suggestionMarkup(item, bhkType);
              });
              $results.html(results).show();
            } else {
              $results.html('<li><a>No results found</a></li>').show();
            }
          },
          error: function() {
            $results.html(
              '<li><a>There was an error with the search request. Please try again.</a></li>'
            );
          }
        });
      }, 400);
    });

    // Hide results on blur (if not clicking result)
  $(document).on('blur', '.keyword', function () {
    const $parent = $(this).closest('.searchboxs');

    setTimeout(function () {
        if (!$parent.find('.project-results:hover').length) {
            $parent.find('.project-results').hide();
        }
    }, 200);
});
  </script>
  @yield('customJS')
  <!-- Floating Contact Buttons -->

  <div class="floating-contact-buttons">

    <!-- WhatsApp -->
    <a href="https://wa.me/+919643020020" target="_blank" rel="noopener noreferrer"
      class="floating-contact whatsapp-contact-btn" aria-label="WhatsApp">

      <span class="floating-icon">

        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512"
          xmlns="http://www.w3.org/2000/svg">

          <path
            d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z">
          </path>

        </svg>

      </span>

      <span class="floating-label">WhatsApp</span>

    </a>


    <!-- Call -->
    @if (!request()->routeIs('projects.details'))

    <a href="tel:+919643020020"   class="floating-contact call-contact-btn call-contact-btns d-block d-md-none" aria-label="Call Now">

      <span class="floating-label">Call Now</span>

      <span class="floating-icon">

        <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">

          <path fill="currentColor"
            d="M164.9 24.6c-7.7-18.6-28.2-28.5-47.4-23.2L24.9 24.9C10.7 28.8 0 41.7 0 56.3C0 304.1 207.9 512 455.7 512c14.6 0 27.5-10.7 31.4-24.9l23.5-92.6c5.3-19.2-4.6-39.7-23.2-47.4l-101.5-43.5c-16.3-7-35.2-2.2-46.2 11.6l-45.5 55.5c-73.6-34.4-132.8-93.6-167.2-167.2l55.5-45.5c13.8-11 18.6-29.9 11.6-46.2L164.9 24.6z">
          </path>

        </svg>

      </span>

    </a>
   <a 
   class="floating-contact call-contact-btn call-contact-btns d-none d-md-block"
   aria-label="Email Now"
   data-bs-toggle="modal"
   data-bs-target="#contactMailModal">

    <span class="floating-label">
        Contact Us
    </span>

    <span class="floating-icon floating-email-icon">
        <i class="fa-solid fa-envelope"></i>
    </span>

</a>
    @endif

  </div>
  <style>
    /* ==========================
   FLOATING CONTACT BUTTONS
========================== */

.floating-email-icon{
font-size: 24px;
}
    .floating-contact-buttons {
      position: fixed;
      left: 0;
      right: 0;
      bottom: 30px;

      width: 100%;
      padding: 0 25px;

      display: flex;
      justify-content: space-between;
      align-items: center;

      box-sizing: border-box;

      z-index: 99999;

      pointer-events: none;
    }


    /* Main Button */

    .floating-contact {
      position: relative;

      width: 62px;
      height: 62px;

      border-radius: 50%;

      display: flex;
      align-items: center;
      justify-content: center;

      text-decoration: none !important;

      pointer-events: auto;

      transition: all 0.3s ease;
    }


    /* Outer Circle */

    .floating-contact::before {
      content: "";

      position: absolute;

      width: 96px;
      height: 96px;

      border-radius: 50%;

      z-index: -1;

      animation: floatingPulse 2s infinite;
    }


    /* WhatsApp Outer */

    .whatsapp-contact-btn::before {
      background: rgba(37, 211, 102, 0.15);
    }


    /* Call Outer */

    .call-contact-btn::before {
      background: rgba(30, 136, 229, 0.15);
      margin-left: -23px;
    margin-top: -23px;
    }


    /* Icon Circle */

    .floating-icon {
      width: 50px;
      height: 50px;

      border-radius: 50%;

      display: flex;
      align-items: center;
      justify-content: center;

      color: #fff;

      box-shadow:
        0 5px 15px rgba(0, 0, 0, 0.20);

      position: relative;

      z-index: 2;

      transition: all 0.3s ease;
    }


    /* WhatsApp */

    .whatsapp-contact-btn .floating-icon {
      background: #25D366;
    }


    /* Call */

    .call-contact-btn .floating-icon {
      background: #1976D2;
    }


    /* SVG */

    .floating-icon svg {
      width: 30px;
      height: 30px;

      display: block;
    }


    /* Call icon */

    .call-contact-btn .floating-icon svg {
      width: 25px;
      height: 25px;
    }


    /* Label */

    .floating-label {
      position: absolute;

      bottom: -30px;

      background: #222;
      color: #fff;

      padding: 4px 10px;

      border-radius: 15px;

      font-size: 11px;
      font-weight: 600;

      white-space: nowrap;

      opacity: 0;

      transform: translateY(5px);

      transition: all 0.3s ease;

      pointer-events: none;
    }


    /* Label position */

    .whatsapp-contact-btn .floating-label {
      left: 50%;
      transform: translate(-50%, 5px);
    }

    .call-contact-btn .floating-label {
      right: 50%;
      transform: translate(50%, 5px);
    }


    /* Hover */

    .floating-contact:hover {
      transform: scale(1.10);
    }

    .floating-contact:hover .floating-icon {
      box-shadow:
        0 8px 25px rgba(0, 0, 0, 0.30);
    }

    .floating-contact:hover .floating-label {
      opacity: 1;
      transform: translate(-50%, 0);
    }

    .call-contact-btn:hover .floating-label {
      transform: translate(50%, 0);
    }


    /* Pulse */

    @keyframes floatingPulse {

      0% {
        transform: scale(0.80);
        opacity: 0.8;
      }

      50% {
        transform: scale(1.08);
        opacity: 0.35;
      }

      100% {
        transform: scale(0.80);
        opacity: 0.8;
      }
    }


    /* Icon Animation */

    .floating-icon {
      animation: iconBlink 2s infinite;
    }

    @keyframes iconBlink {

      0% {
        transform: scale(1);
      }

      50% {
        transform: scale(1.06);
      }

      100% {
        transform: scale(1);
      }
    }


    /* ==========================
   MOBILE
========================== */

    @media (max-width: 576px) {

      .floating-contact-buttons {
        bottom: 48px;
        padding: 0 15px;
      }

      .floating-contact {
        width: 54px;
        height: 54px;
      }

      .floating-icon {
        width: 45px;
        height: 45px;
      }

      .floating-icon svg {
        width: 22px;
        height: 22px;
      }

      .call-contact-btn .floating-icon svg {
        width: 20px;
        height: 20px;
      }

      .floating-contact::before {
        width: 82px;
        height: 82px;
      }

      .floating-label {
        display: none;
      }
    }
  </style>


</body>

</html>
