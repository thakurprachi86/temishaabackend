<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Dual Feedback Modals</title>
  <style>
  

    /* All your existing modal styles */
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(255, 255, 255, 0.95);
      display: none;
      justify-content: center;
      align-items: flex-start;
      z-index: 1000;
      padding-top: 40px;
    }

    .modal-overlay.active {
      display: flex;
    }

    .modal {
      background: white;
      border-radius: 10px;
      padding: 30px;
      max-width: 800px;
      width: 100%;
      height: auto;
      position: relative;
      animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: scale(0.95);
      }

      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .close-btn,
    .close-button {
      position: absolute;
      top: 15px;
      right: 20px;
      background: transparent;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: #333;
    }

    h2 {
      font-size: 22px;
      margin-bottom: 10px;
      color: #333;
    }

    .doctor-address {
      font-size: 14px;
      color: #888;
      margin-bottom: 20px;
    }

    .cardquestion {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 30px;
      border: 1px solid #e2e8f0;
    }

    .question {
      font-size: 18px;
      margin-bottom: 25px;
    }
    #btn{
     background-color:#1977cc; 
     color: white;
  text-align: center;

    }

    .button-group {
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
    }

    .option-btn {
      padding: 12px 25px;
      background-color: #3c77cc;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    .feedback-modal {
      background-color: white;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width:800px;
      overflow: hidden;
      position: relative;
    }

    .modal-header {
      padding: 20px;
      border-bottom: 1px solid #f0f0f0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .header-text h1 {
      color: #2d3748;
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 4px;
    }

    .header-text p {
      color: #718096;
      font-size: 16px;
    }

    .modal-content {
      padding: 30px 20px;
    }

    .review-section {
      display: flex;
      flex-direction: column;
      margin-left: 30px;
      margin-bottom: 30px;
    }

    .review-section p {
      color: #4a5568;
      font-size: 18px;
      line-height: 1.5;
      margin-bottom: 25px;
      max-width: 90%;
    }

    .star-icon {
      width: 80px;
      height: 80px;
      margin-bottom: 20px;
    }

    .star-icon svg {
      width: 100%;
      height: 100%;
    }

    .btn {
      display: inline-block;
      padding: 12px 24px;
      border-radius: 6px;
      font-weight: 500;
      font-size: 16px;
      text-align: left;
      cursor: pointer;
      transition: all 0.3s ease;
      border: none; 
      width: 100%;
      max-width: 220px;
    }

    .btn-primary {
      background-color: #ffb199;
      text-align: left;
      color: #333;
    }

    .btn-primary:hover {
      background-color: #ff9a7b;
    }

    .btn-secondary {
      background-color: white !important;

      color: #333;
    }

  
    .feedback-section {
      background-color: #f1f5f9;
      padding: 25px;
      border-radius: 6px;
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 30px;
    }

    .feedback-text p {
      color: #4a5568;
      font-size: 16px;
      margin-bottom: 15px;
    }

    .textarea-section {
      display: flex;
      flex-direction: column;
      width: 100%;
      text-align: center;
    }

    .textarea-section textarea {
      width: 100%;
      height: 150px;
      margin-bottom: 20px;
      border-radius: 5px;
      border: 1px solid #ddd;
    }

    @media (max-width: 600px) {
      .modal-header {
        padding: 15px;
      }

      .header-text h1 {
        font-size: 20px;
      }

      .header-text p {
        font-size: 14px;
      }

      .modal-content {
        padding: 20px 15px;
      }

      .star-icon {
        width: 60px;
        height: 60px;
      }

      .review-section p {
        font-size: 16px;
      }

      .btn {
        padding: 10px 20px;
        font-size: 14px;
      }

      .feedback-section {
        flex-direction: column;
        text-align: center;
        gap: 10px;
      }
    }

    /* UPDATED CARD LAYOUT STYLES */
    .container-fluid {
      display: flex;
      flex-wrap: wrap;
      /* Changed from nowrap to wrap for flowing to next line */
      justify-content: flex-start;
      /* Changed from center to flex-start for proper alignment */
      gap: 20px;
      padding: 30px;
      width: 100%;
      max-width: 1200px;
      /* Set max width for better readability on large screens */
      margin: 0 auto;
    }

    .card {
      width: calc(25% - 15px);
      /* Exactly 4 cards per row with gap considered */
      min-width: 250px;
      flex: 0 0 auto;
      border: 1px solid #ccc;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
      display: flex;
      height: auto;
      flex-direction: column;
      box-sizing: border-box;
      margin-bottom: 10px;
    }

    .card-body {
      display: flex;
      flex-direction: column;
      height: auto;
      width: 100%;
     
    }

    .card h5 {
      margin-top: 0;
      margin-bottom: 10px;
      font-size: 18px;
    }

    .card-text {
      flex-grow: 1;
      overflow: hidden;
      margin-bottom: 15px;
      
    }

    .card a.btn {
      display: inline-block;
      padding: 10px 16px;
      background-color: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      margin-top: auto;
      text-align: center;
      width: 100%;
    }

    .card a.btn:hover {
      background-color: #0056b3;
    }

    /* Responsive adjustments */
    @media (max-width: 1100px) {
      .card {
        width: calc(33.333% - 15px);
        /* 3 cards per row */
      }
    }

    @media (max-width: 900px) {
      .card {
        width: calc(50% - 15px);
        /* 2 cards per row */
      }
    }

    @media (max-width: 600px) {
      .card {
        width: 100%;
        /* 1 card per row */
      }
    }

    .star-rating {
      direction: ltr;
      font-size: 30px;
    }

    .stars {
      color: #f5c518;
      margin-bottom: 10px;
    }

    .star-rating label {
      color: #ccc;
      cursor: pointer;
      transition: color 0.2s ease;
    }

    .star-rating input {
      display: none;
    }
  </style>
</head>

<body>
  <!-- All your existing modals -->
  <!-- First Modal -->
  <div class="modal-overlay" id="feedbackModal">
    <div class="modal">
      <button class="close-btn" onclick="closeModal('feedbackModal')">&times;</button>
      <strong style="color:#99a1b8; font-weight: 200px;font-size:medium">SHARE FEEDBACK</strong>
      <h2>Dr. Venky - Physio Therapist</h2>
      <div class="doctor-address" style="color: #99a1b8;">Mainstreet PT -  Pain Management Clinic</div>
      <div class="cardquestion">
        <div class="question">Would you recommend our practice to others?</div>
        <div class="button-group">
          <button class="option-btn" onclick="openModalWithReviewFirst('reviewModalno')">No</button>
          <button class="option-btn" onclick="openModalAndScroll('reviewModal')">Yes</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Second Modal -->
  <div class="modal-overlay" id="reviewModalno">
    <div class="feedback-modal">
      <div class="modal-header">
        <div class="header-text">
        <strong style="color:#99a1b8; opacity:1; font-weight: 200px;font-size:medium">SHARE FEEDBACK</strong>
          <h1>Dr. Venky - Physio Therapist</h1>
          <p>Mainstreet PT -  Pain Management Clinic</p>
        </div>
        <button class="close-button" onclick="closeModal('reviewModalno')">&times;</button>
      </div>
      <div class="modal-content">
        <div class="review-section">
        <img src="mspt/patient-survey.png" alt="" width="50px" height="50px" style="margin-bottom: 10px;">
          <p>Review your experience online with Dr. Venky for future patients to see.</p>
          <a href="#" onclick="openModalAndScroll('googlereview')"><button class="btn btn-primary">Leave
              review</button></a>
        </div>
        <div class="feedback-section">

        
          <div class="feedback-text">
          
           <img src="mspt/insights.png" alt="" width="50px" height="50px" style="margin-bottom: 10px;">


            <p>If you have concerns you wish to address in private, please get in touch.</p>
            <button class="btn btn-secondary" onclick="openModalAndScroll('feedbackTextareaModal')">Leave feedback</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- google review -->
  <div class="modal-overlay" id="googlereview">
    <div class="feedback-modal">
      <div class="modal-header">
        <div class="header-text">
        <strong style="color:#99a1b8; opacity:1; font-weight: 200px;font-size:medium">SHARE FEEDBACK</strong>
          <h1>Dr. Venky - Physio Therapist</h1>
          <p>Mainstreet PT -  Pain Management Clinic</p>
        </div>
        <button class="close-button" onclick="closeModal('googlereview')">&times;</button>
      </div>
      <p style="padding: 20px;color: lightgray;">Please select the location from where you have taken the therapy.
      </p>
      <div class="modal-content">
  <div class="textarea-section container">
    <div class="row" style="display: flex;">
      <!-- Card 1 -->
      <div class="col-md-3 mb-4">
        <div class="card h-100 w-100">
          <div class="card-body">
            <p>248-22 Jericho Turnpike, Bellerose, Terrace NY 11001</p>
            <a href="https://g.page/r/CSKF-R01BUnXEBM/review" target="_blank">
              <button class="btn btn-primary mt-3">Leave review</button>
            </a>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-3 mb-4">
        <div class="card h-100 w-100">
          <div class="card-body">
            <p>2965 Long Beach Rd., Ste 200, Oceanside, NY 11572</p>
            <a href="https://g.page/r/CcUHSJSOEboZEBM/review" target="_blank">
              <button class="btn btn-primary mt-3">Leave review</button>
            </a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-3 mb-4" style="margin-left: 5px;">
        <div class="card h-100 w-100">
          <div class="card-body">
            <p>106-09 Liberty ave, Ozone Park, NY 11416.</p>
            <a href="https://g.page/r/CZMeSJl2WEyjEBM/review" target="_blank">
              <button class="btn btn-primary mt-3">Leave review</button>
            </a>
          </div>
        </div>
      </div>
      </div>
      <div class="row"  style="display: flex;">

      <!-- Card 4 -->
      <div class="col-md-3 mb-4">
        <div class="card h-100 w-100">
          <div class="card-body">
            <p>78-46 Parsons Blvd, Flushing, NY 11366.</p>
            <a href="https://g.page/r/CReAguVvFzxaEBM/review" target="_blank">
              <button class="btn btn-primary mt-3">Leave review</button>
            </a>
          </div>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-3 mb-4" style="margin-left: 5px;">
        <div class="card h-100 w-100">
          <div class="card-body">
            <p>1300 Union Turnpike, Ste 110, New Hyde Park, NY 11040</p>
            <a href="https://g.page/r/CXEOGjlvADtpEBM/review" target="_blank">
              <button class="btn btn-primary mt-3">Leave review</button>
            </a>
          </div>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-md-3 mb-4" style="margin-left: 5px;">
        <div class="card h-100 w-100">
          <div class="card-body">
            <p>1300 Union Turnpike, Ste 110, New Hyde Park, NY 11040</p>
            <a href="https://g.page/r/CXEOGjlvADtpEBM/review" target="_blank">
              <button class="btn btn-primary mt-3">Leave review</button>
            </a>
          </div>
        </div>
      </div>
      </div>
      </div>
    </div>
  </div>
</div>


  <!-- Third Modal -->
  <div class="modal-overlay" id="reviewModal">
    <div class="feedback-modal">
      <div class="modal-header">
        <div class="header-text">
        <strong style="color:#99a1b8; opacity:1; font-weight: 200px;font-size:medium">SHARE FEEDBACK</strong>
          <h1>Dr. Venky - Physio Therapist</h1>
          <p>Mainstreet PT -  Pain Management Clinic</p>
        </div>
        <button class="close-button" onclick="closeModal('reviewModal')">&times;</button>
      </div>
      <div class="modal-content">
        <div class="feedback-section">
          <div class="feedback-text">
          <img src="mspt/insights.png" alt="" width="50px" height="50px" style="margin-bottom: 10px;">
            <p>If you have concerns you wish to address in private, please get in touch.</p>
            <button class="btn btn-secondary" onclick="openModalAndScroll('feedbackTextareaModal')">Leave feedback
            </button>
          </div>
        </div>
        <div class="review-section">
        <img src="mspt/patient-survey.png" alt="" width="50px" height="50px" style="margin-bottom: 10px;">
          
          <p>Review your experience online with Dr. Venky Physical Therapy for future patients to see.</p>
          <a href="#" onclick="openModalAndScroll('Leavereviewform')"><button class="btn btn-primary">Leave
              review</button></a>
        </div>
      </div>
    </div>
  </div>

  <!-- New Modal with Textarea for feedback -->
  <div class="modal-overlay" id="feedbackTextareaModal">
    <div class="feedback-modal">
      <div class="modal-header">
        <div class="header-text">
        <strong style="color:#99a1b8; opacity:1; font-weight: 200px;font-size:medium">SHARE FEEDBACK</strong>
          <h1>Dr. Venky - Physio Therapist</h1>
          <p>Mainstreet PT -  Pain Management Clinic</p>
        </div>
        <button class="close-button" onclick="closeModal('feedbackTextareaModal')">&times;</button>
      </div>
      <p style="padding: 20px;color: lightgray;">Your feedback is important to our practice and will be kept private.
      </p>
      <div class="modal-content">
        <div class="textarea-section">
          <form action="dommyinsert.php" method="post"><textarea placeholder="Please write your feedback here..."
              name="feedback" style="width: 100%;"></textarea>
            <input type="hidden" name="rating" value="5">
            <button class="btn btn-primary" type="submit"id="btn">Submit Feedback</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="modal-overlay" id="Leavereviewform">
    <div class="feedback-modal">
      <div class="modal-header">
        <div class="header-text">
        <strong style="color:#99a1b8; opacity:1; font-weight: 200px;font-size:medium">SHARE FEEDBACK</strong>
          <h1>Dr. Venky - Physio Therapist</h1>
          <p>Mainstreet PT -  Pain Management Clinic</p>
        </div>
        <button class="close-button" onclick="closeModal('feedbackTextareaModal')">&times;</button>
      </div>
      <p style="padding: 20px;color: lightgray;">Your feedback is important to our practice and will be kept private.
      </p>
      <div class="modal-content">
        <div class="textarea-section">
          <form action="dommyinsert.php" method="post">
            <!-- Star Rating Section -->
            <div class="star-rating" style="font-size: 2rem; color: #ccc; cursor: pointer;">
              <span class="star" data-value="1">&#9733;</span>
              <span class="star" data-value="2">&#9733;</span>
              <span class="star" data-value="3">&#9733;</span>
              <span class="star" data-value="4">&#9733;</span>
              <span class="star" data-value="5">&#9733;</span>
            </div>

            <!-- Hidden field to hold rating value -->
            <input type="hidden" name="rating" id="rating-value">
            <textarea name="feedback" id="" rows="5" value=" " hidden></textarea>
            <button class="btn btn-primary" type="submit" style="margin-top: 20px;">Submit Feedback</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <?php
  // Database connection
  $conn = new mysqli("localhost", "root", "", "test");

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Fetch data from the database
  $sql = "SELECT reviewstar, feedback FROM testimonials WHERE status = 1 ORDER BY id DESC";
  $result = $conn->query($sql);
  ?>

  <!-- UPDATED Card Layout -->
  <div class="container-fluid">
    <!-- Card 1 -->
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <!-- Card for each testimonial -->
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Testimonial</h5>
            <div class="stars">
              <?php
              // Display stars based on rating (1 to 5 stars)
              $rating = (int) $row['reviewstar'];
              // Display filled stars
              echo str_repeat("★", $rating);
              // Display empty stars for remaining
              echo str_repeat("☆", 5 - $rating);
              ?>
            </div>
            <p class="card-text"><?php echo htmlspecialchars($row['feedback']); ?></p>
            <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No testimonials available.</p>
    <?php endif; ?>





    <script>
      const stars = document.querySelectorAll('.star-rating .star');
      const ratingInput = document.getElementById('rating-value');
      let selectedRating = 0;

      stars.forEach(star => {
        star.addEventListener('click', function () {
          const value = parseInt(this.getAttribute('data-value'));
          if (value === selectedRating) {
            // Unselect if same star clicked again
            selectedRating = 0;
            ratingInput.value = '';
            updateStars(0);
          } else {
            selectedRating = value;
            ratingInput.value = value;
            updateStars(value);
          }
        });
      });

      function updateStars(rating) {
        stars.forEach(star => {
          const starValue = parseInt(star.getAttribute('data-value'));
          if (starValue <= rating) {
            star.style.color = '#f39c12'; // yellow
          } else {
            star.style.color = '#ccc'; // grey
          }
        });
      }

      // Window onload function
      window.onload = function () {
        openModal('feedbackModal');
      };

      function openModal(id) {
        closeAllModals();
        document.getElementById(id).classList.add('active');
        document.body.style.overflow = 'hidden';
      }

      function openModalAndScroll(modalId) {
        openModal(modalId);
      }

      function openModalWithReviewFirst(modalId) {
        openModal(modalId);
      }

      function closeModal(id) {
        document.getElementById(id).classList.remove('active');
        document.body.style.overflow = 'auto';
      }

      function closeAllModals() {
        const modals = document.querySelectorAll('.modal-overlay');
        modals.forEach(modal => modal.classList.remove('active'));
      }
    </script>
    
</body>

</html>