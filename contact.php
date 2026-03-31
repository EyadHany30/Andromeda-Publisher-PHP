<?php
$pageTitle = "Contact Us — Andromeda Publisher";
$metaDesc  = "Get in touch with Andromeda Publishing for journal submissions, book proposals, conference enquiries and academic services.";
$pageCSS    = '<link rel="stylesheet" href="style/contact.css" />';
$extraHead  = '<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>';
require_once 'includes/header.php';
require_once 'includes/nav.php';
?>

<section class="contact-main-section">
      <div class="container">
        <div class="contact-main-grid">
          <div class="contact-info-column">
            <h2 class="contact-info-title">Get In Touch</h2>
            <p class="contact-info-subtitle">
              We're here to answer your questions and discuss your needs.
            </p>

            <div class="contact-info-list">
              <div class="contact-info-card">
                <div class="contact-info-icon">
                  <svg
                    width="32"
                    height="32"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path
                      d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                    ></path>
                    <circle cx="12" cy="10" r="3"></circle>
                  </svg>
                </div>
                <div class="contact-info-text">
                  <h4>Our Office</h4>
                  <p>
                    London, United Kingdom<br />178, Merton High Street, SW19
                    1AY
                  </p>
                </div>
              </div>

              <div class="contact-info-card">
                <div class="contact-info-icon">
                  <svg
                    width="32"
                    height="32"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path
                      d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                    ></path>
                    <circle cx="12" cy="10" r="3"></circle>
                  </svg>
                </div>
                <div class="contact-info-text">
                  <h4>Our Office</h4>
                  <p>Cairo, Egypt</p>
                </div>
              </div>

              <div class="contact-info-card">
                <div class="contact-info-icon">
                  <svg
                    width="32"
                    height="32"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path
                      d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"
                    ></path>
                  </svg>
                </div>
                <div class="contact-info-text">
                  <h4>Phone Numbers</h4>
                  <p>+44 756 3250 142 (UK)</p>
                </div>
              </div>

              <div class="contact-info-card">
                <div class="contact-info-icon">
                  <svg
                    width="32"
                    height="32"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path
                      d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"
                    ></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                  </svg>
                </div>
                <div class="contact-info-text">
                  <h4>Email Address</h4>
                  <p>executive_director<br />@andromedapublisher.org</p>
                </div>
              </div>

              <div class="contact-info-card">
                <div class="contact-info-icon">
                  <svg
                    width="32"
                    height="32"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                  </svg>
                </div>
                <div class="contact-info-text">
                  <h4>Working Hours</h4>
                  <p>Sunday - Thursday: 9:00 AM - 5:00 PM</p>
                </div>
              </div>
            </div>
          </div>

          <div class="contact-form-column">
            <div class="contact-form-wrapper">
              <h2 class="contact-form-title">Send Us A Message</h2>
              <p class="contact-form-subtitle">
                Fill out the form below and we'll get back to you as soon as
                possible
              </p>

              <form class="contact-form-large" id="contactFormMain">
                <div class="form-row">
                  <div class="form-group">
                    <label for="firstName">First Name *</label>
                    <input
                      type="text"
                      id="firstName"
                      name="firstname"
                      required
                    />
                  </div>
                  <div class="form-group">
                    <label for="lastName">Last Name *</label>
                    <input type="text" id="lastName" name="lastname" required />
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required />
                  </div>
                  <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" />
                  </div>
                </div>

                <div class="form-group">
                  <label for="subject">Subject *</label>
                  <select id="subject" name="subject" required>
                    <option value="">Select Subject</option>
                    <option value="journals">Journals</option>
                    <option value="books">Books</option>
                    <option value="academic-service">Academic Service</option>
                    <option value="conferences">Conferences & Events</option>
                    <option value="other">Other</option>
                  </select>
                </div>

                <div class="form-group" id="journalsGroup">
                  <label for="journals">Journals *</label>
                  <select id="journals" name="journals">
                    <option value="">Select Journal</option>
                    <option value="AWL">AWL</option>
                    <option value="SEAS">SEAS</option>
                    <option value="JAIS">JAIS</option>
                    <option value="PHEP">PHEP</option>
                    <option value="JMLFS">JMLFS</option>
                    <option value="TTP">TTP</option>
                  </select>
                </div>

                <div class="form-group" id="servicesGroup">
                  <label for="service">Academic Service</label>
                  <select id="service" name="service">
                    <option value="">Select Service</option>
                    <option value="language-editing">Language Editing</option>
                    <option value="formatting">Manuscript Formatting</option>
                    <option value="translation">Academic Translation</option>
                  </select>
                </div>

                <div class="form-group">
                  <label for="message">Message *</label>
                  <textarea
                    id="message"
                    name="message"
                    rows="6"
                    placeholder="Tell us about your message..."
                    required
                  ></textarea>
                </div>

                <button type="submit" class="btn-primary">Send Message</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php require_once 'includes/footer.php'; ?>

    <script src="js/contact.js"></script>
    <script src="js/nav.js"></script>
  </body>
</html>
